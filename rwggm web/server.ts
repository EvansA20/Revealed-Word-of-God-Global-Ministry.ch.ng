import express, { type Request, type Response, type NextFunction } from 'express';
import session from 'express-session';
import mysql, { type ResultSetHeader, type RowDataPacket } from 'mysql2/promise';
import bcrypt from 'bcryptjs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

declare module 'express-session' {
  interface SessionData {
    adminId?: number;
  }
}

const app = express();
const root = path.dirname(fileURLToPath(import.meta.url));
const port = Number(process.env.PORT ?? 8080);
const sessionSecret = process.env.SESSION_SECRET;
if (process.env.NODE_ENV === 'production' && !sessionSecret) throw new Error('SESSION_SECRET must be set in production.');
const pool = mysql.createPool({
  host: process.env.DB_HOST ?? 'localhost',
  port: Number(process.env.DB_PORT ?? 3306),
  database: process.env.DB_NAME ?? 'revealed_word_ministry',
  user: process.env.DB_USER ?? 'root',
  password: process.env.DB_PASS ?? '',
  waitForConnections: true,
  connectionLimit: 10,
  dateStrings: true,
});

app.disable('x-powered-by');
app.use(express.json({ limit: '1mb' }));
app.use(session({
  name: 'rwggm.sid',
  secret: sessionSecret ?? 'development-only-secret-change-before-production',
  resave: false,
  saveUninitialized: false,
  cookie: { httpOnly: true, sameSite: 'lax', secure: process.env.NODE_ENV === 'production', maxAge: 8 * 60 * 60 * 1000 },
}));

const asyncRoute = (fn: (req: Request, res: Response) => Promise<unknown>) =>
  (req: Request, res: Response, next: NextFunction) => { void fn(req, res).catch(next); };
const safe = (value: unknown) => typeof value === 'string' ? value.trim() : '';
const result = (data: unknown, count?: number) => ({ status: 'success', data, ...(count === undefined ? {} : { count }) });
const requireAdmin = (req: Request, res: Response, next: NextFunction) => {
  if (!req.session.adminId) return res.status(401).json({ status: 'error', message: 'Authentication required.' });
  next();
};

app.post(['/api/contact', '/backend/contact.php'], asyncRoute(async (req, res) => {
  const { name, email, subject, message } = req.body ?? {};
  if (![name, email, subject, message].every((v) => typeof v === 'string' && v.trim())) return res.status(400).json({ message: 'All fields are required.' });
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) return res.status(400).json({ message: 'Invalid email format.' });
  await pool.execute('INSERT INTO messages (name,email,subject,message) VALUES (?,?,?,?)', [name.trim(), email.trim(), subject.trim(), message.trim()]);
  res.status(201).json({ status: 'success', message: 'Message sent successfully.' });
}));
app.post(['/api/prayer-requests', '/backend/prayer request handler.php'], asyncRoute(async (req, res) => {
  const { name, email, phone, request, is_confidential } = req.body ?? {};
  if (!safe(name) || !safe(request)) return res.status(400).json({ status: 'error', message: 'Name and prayer request are required.' });
  await pool.execute('INSERT INTO prayer_requests (name,email,phone,request,is_confidential) VALUES (?,?,?,?,?)', [safe(name), safe(email) || null, safe(phone) || null, safe(request), Boolean(is_confidential)]);
  res.status(201).json({ status: 'success', message: 'Prayer request submitted. We are praying with you.' });
}));
app.get(['/api/branches', '/backend/braches api.php'], asyncRoute(async (_req, res) => {
  const [rows] = await pool.query('SELECT * FROM branches ORDER BY name ASC');
  res.json(result(rows, (rows as unknown[]).length));
}));
app.get(['/api/events', '/backend/event api.php'], asyncRoute(async (req, res) => {
  let sql = 'SELECT * FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC LIMIT 10';
  let params: Array<string | number> = [];
  if (safe(req.query.type)) { sql = 'SELECT * FROM events WHERE event_type = ? AND event_date >= CURDATE() ORDER BY event_date ASC'; params = [safe(req.query.type)]; }
  else if (safe(req.query.month)) { sql = 'SELECT * FROM events WHERE MONTH(event_date) = ? AND YEAR(event_date) = ? ORDER BY event_date ASC'; params = [Number(req.query.month), Number(req.query.year ?? new Date().getFullYear())]; }
  const [rows] = await pool.execute(sql, params);
  res.json(result(rows, (rows as unknown[]).length));
}));
app.get(['/api/gallery', '/backend/gallery api.php'], asyncRoute(async (req, res) => {
  const limit = Math.min(100, Math.max(1, Number(req.query.limit) || 12));
  const category = safe(req.query.category);
  const [rows] = category
    ? await pool.execute('SELECT * FROM gallery WHERE category = ? ORDER BY created_at DESC LIMIT ?', [category, limit])
    : await pool.execute('SELECT * FROM gallery ORDER BY created_at DESC LIMIT ?', [limit]);
  res.json(result(rows));
}));
app.get(['/api/schedules', '/backend/schedules api.php'], asyncRoute(async (req, res) => {
  const order = "FIELD(day_of_week,'Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'), start_time";
  const [rows] = safe(req.query.type)
    ? await pool.execute(`SELECT * FROM schedules WHERE schedule_type = ? ORDER BY ${order}`, [safe(req.query.type)])
    : await pool.query(`SELECT * FROM schedules ORDER BY ${order}`);
  res.json(result(rows));
}));

app.post('/api/admin/login', asyncRoute(async (req, res) => {
  const username = safe(req.body?.username);
  const password = typeof req.body?.password === 'string' ? req.body.password : '';
  const [rows] = await pool.execute<RowDataPacket[]>('SELECT id, password, role FROM admin_users WHERE username = ? LIMIT 1', [username]);
  const user = rows[0];
  if (!user || !await bcrypt.compare(password, user.password)) return res.status(401).json({ status: 'error', message: 'Invalid username or password.' });
  req.session.adminId = user.id;
  await pool.execute('UPDATE admin_users SET last_login = NOW() WHERE id = ?', [user.id]);
  res.json({ status: 'success', user: { id: user.id, username, role: user.role } });
}));
app.post('/api/admin/logout', (req, res) => req.session.destroy(() => res.json({ status: 'success' })));
app.get('/api/admin/session', requireAdmin, (req, res) => res.json({ status: 'success', authenticated: true, userId: req.session.adminId }));

const resources = {
  events: ['id', 'title', 'event_date', 'event_time', 'description', 'event_type', 'status', 'live_stream_url'],
  gallery: ['id', 'title', 'image_url', 'description', 'category'],
  schedules: ['id', 'day_of_week', 'program_name', 'start_time', 'end_time', 'location', 'schedule_type'],
  branches: ['id', 'name', 'location', 'description', 'service_times', 'contact_phone'],
  messages: ['id', 'name', 'email', 'subject', 'message', 'is_read', 'created_at'],
  prayer_requests: ['id', 'name', 'email', 'phone', 'request', 'is_confidential', 'status', 'created_at'],
  subscribers: ['id', 'email', 'name', 'is_active', 'subscribed_at'],
} as const;
type Resource = keyof typeof resources;
for (const resource of Object.keys(resources) as Resource[]) {
  app.get(`/api/admin/${resource}`, requireAdmin, asyncRoute(async (_req, res) => {
    const [rows] = await pool.query(`SELECT * FROM ${resource} ORDER BY id DESC`);
    res.json(result(rows));
  }));
  app.post(`/api/admin/${resource}`, requireAdmin, asyncRoute(async (req, res) => {
    const columns = resources[resource].filter((key) => key !== 'id' && key in (req.body ?? {}));
    if (!columns.length) return res.status(400).json({ status: 'error', message: 'No fields supplied.' });
    const values = columns.map((key) => req.body[key]);
    const [insert] = await pool.execute(`INSERT INTO ${resource} (${columns.join(',')}) VALUES (${columns.map(() => '?').join(',')})`, values);
    res.status(201).json({ status: 'success', id: (insert as ResultSetHeader).insertId });
  }));
  app.put(`/api/admin/${resource}/:id`, requireAdmin, asyncRoute(async (req, res) => {
    const columns = resources[resource].filter((key) => key !== 'id' && key in (req.body ?? {}));
    if (!columns.length) return res.status(400).json({ status: 'error', message: 'No fields supplied.' });
    const [update] = await pool.execute(`UPDATE ${resource} SET ${columns.map((key) => `${key} = ?`).join(', ')} WHERE id = ?`, [...columns.map((key) => req.body[key]), Number(req.params.id)]);
    res.json({ status: 'success', affectedRows: (update as ResultSetHeader).affectedRows });
  }));
  app.delete(`/api/admin/${resource}/:id`, requireAdmin, asyncRoute(async (req, res) => {
    const [deleteResult] = await pool.execute(`DELETE FROM ${resource} WHERE id = ?`, [Number(req.params.id)]);
    res.json({ status: 'success', affectedRows: (deleteResult as ResultSetHeader).affectedRows });
  }));
}

app.get(['/admin', '/admin/'], (_req, res) => res.sendFile(path.join(root, 'rwggm/frontend/admin.html')));
app.get('/admin.js', (_req, res) => res.sendFile(path.join(root, 'dist/rwggm/frontend/admin.js')));
app.get(['/backend/admin', '/backend/admin/'], (_req, res) => res.redirect('/admin'));
app.use('/backend/admin', (_req, res) => res.redirect('/admin'));
app.use('/backend', (_req, res) => res.status(404).json({ status: 'error', message: 'This endpoint has been migrated. Use /api.' }));
app.use(express.static(path.join(root, 'rwggm/frontend')));
app.get('/', (_req, res) => res.sendFile(path.join(root, 'rwggm/frontend/index.html')));
app.use((error: unknown, _req: Request, res: Response, _next: NextFunction) => {
  console.error(error);
  res.status(500).json({ status: 'error', message: 'Server error.' });
});

app.listen(port, () => console.log(`RWGGM server listening on ${port}`));
