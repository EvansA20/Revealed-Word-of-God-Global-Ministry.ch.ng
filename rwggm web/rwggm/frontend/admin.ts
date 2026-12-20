type Row = Record<string, unknown>;
type Field = { key: string; label: string; type?: string; options?: string[]; readonly?: boolean };

const resources: Record<string, Field[]> = {
  events: [
    { key: 'title', label: 'Title' }, { key: 'event_date', label: 'Date', type: 'date' },
    { key: 'event_time', label: 'Time', type: 'time' }, { key: 'description', label: 'Description', type: 'textarea' },
    { key: 'event_type', label: 'Type', options: ['weekly', 'monthly', 'special'] },
    { key: 'status', label: 'Status', options: ['upcoming', 'ongoing', 'completed'] }, { key: 'live_stream_url', label: 'Live stream URL', type: 'url' },
  ],
  gallery: [{ key: 'title', label: 'Title' }, { key: 'image_url', label: 'Image URL', type: 'url' }, { key: 'description', label: 'Description', type: 'textarea' }, { key: 'category', label: 'Category' }],
  schedules: [{ key: 'day_of_week', label: 'Day' }, { key: 'program_name', label: 'Program' }, { key: 'start_time', label: 'Start time', type: 'time' }, { key: 'end_time', label: 'End time', type: 'time' }, { key: 'location', label: 'Location' }, { key: 'schedule_type', label: 'Schedule type', options: ['regular', 'monthly', 'broadcast'] }],
  branches: [{ key: 'name', label: 'Name' }, { key: 'location', label: 'Location', type: 'textarea' }, { key: 'description', label: 'Description', type: 'textarea' }, { key: 'service_times', label: 'Service times' }, { key: 'contact_phone', label: 'Contact phone', type: 'tel' }],
  messages: [{ key: 'name', label: 'Name', readonly: true }, { key: 'email', label: 'Email', readonly: true }, { key: 'subject', label: 'Subject', readonly: true }, { key: 'message', label: 'Message', type: 'textarea', readonly: true }, { key: 'is_read', label: 'Read', type: 'checkbox' }],
  prayer_requests: [{ key: 'name', label: 'Name', readonly: true }, { key: 'email', label: 'Email', readonly: true }, { key: 'phone', label: 'Phone', readonly: true }, { key: 'request', label: 'Request', type: 'textarea', readonly: true }, { key: 'is_confidential', label: 'Confidential', type: 'checkbox' }, { key: 'status', label: 'Status', options: ['received', 'praying', 'answered'] }],
  subscribers: [{ key: 'email', label: 'Email' }, { key: 'name', label: 'Name' }, { key: 'is_active', label: 'Active', type: 'checkbox' }],
};
const labels: Record<string, string> = { events: 'Events', gallery: 'Gallery', schedules: 'Schedules', branches: 'Branches', messages: 'Messages', prayer_requests: 'Prayer Requests', subscribers: 'Subscribers' };
const app = document.querySelector<HTMLElement>('#app')!;
let activeResource = '';
let rows: Row[] = [];
let busy = false;

function element<K extends keyof HTMLElementTagNameMap>(tag: K, text?: string, className?: string): HTMLElementTagNameMap[K] {
  const node = document.createElement(tag);
  if (text !== undefined) node.textContent = text;
  if (className) node.className = className;
  return node;
}
async function api(url: string, init: RequestInit = {}) {
  const response = await fetch(url, { ...init, credentials: 'same-origin', headers: { 'Content-Type': 'application/json', ...init.headers } });
  const payload = await response.json().catch(() => ({}));
  if (!response.ok) throw new Error(payload.message ?? 'Request failed.');
  return payload;
}
function showLogin(error = '') {
  app.replaceChildren();
  const card = element('section', undefined, 'card login');
  card.append(element('h1', 'Admin Panel'), element('p', 'Revealed Word of God Global Ministry', 'muted'));
  if (error) card.append(element('div', error, 'status error'));
  const form = element('form');
  for (const [name, label, type] of [['username', 'Username', 'text'], ['password', 'Password', 'password']]) {
    const wrap = element('div', undefined, 'field');
    const id = `login-${name}`;
    const lab = element('label', label); lab.htmlFor = id;
    const input = element('input'); input.id = id; input.name = name; input.type = type; input.required = true; input.autocomplete = name === 'password' ? 'current-password' : 'username';
    wrap.append(lab, input); form.append(wrap);
  }
  const submit = element('button', 'Sign in', 'btn'); submit.type = 'submit'; form.append(submit);
  form.addEventListener('submit', async (event) => {
    event.preventDefault(); submit.disabled = true;
    const data = Object.fromEntries(new FormData(form).entries());
    try { await api('/api/admin/login', { method: 'POST', body: JSON.stringify(data) }); renderShell(); }
    catch (err) { showLogin(err instanceof Error ? err.message : 'Login failed.'); }
  });
  card.append(form); app.append(card);
}
function renderShell() {
  app.replaceChildren();
  const layout = element('div', undefined, 'layout');
  const aside = element('aside', undefined, 'side');
  aside.append(element('div', 'Revealed Word Ministry · Admin', 'brand'));
  const main = element('main', undefined, 'main');
  const top = element('header', undefined, 'top');
  const title = element('h1', 'Dashboard');
  const logout = element('button', 'Log out', 'nav logout');
  logout.addEventListener('click', async () => { await api('/api/admin/logout', { method: 'POST' }); showLogin(); });
  top.append(title, logout);
  const content = element('div');
  const nav: Array<[string, string]> = [['', 'Dashboard'], ...Object.entries(labels)];
  for (const [key, label] of nav) {
    const button = element('button', label, 'nav');
    button.dataset.resource = key;
    button.addEventListener('click', () => { activeResource = key; title.textContent = label; updateNav(aside); key ? loadResource(key, content) : loadDashboard(content); });
    aside.append(button);
  }
  layout.append(aside); main.append(top, content); layout.append(main); app.append(layout);
  activeResource = ''; updateNav(aside); loadDashboard(content);
}
function updateNav(aside: HTMLElement) {
  aside.querySelectorAll<HTMLButtonElement>('.nav[data-resource]').forEach((button) => button.classList.toggle('active', button.dataset.resource === activeResource));
}
async function loadDashboard(target: HTMLElement) {
  target.replaceChildren(element('div', 'Loading overview…', 'status'));
  try {
    const entries = await Promise.all(Object.keys(resources).map(async (resource) => [resource, (await api(`/api/admin/${resource}`)).data as Row[]] as const));
    if (activeResource) return;
    target.replaceChildren();
    const stats = element('section', undefined, 'card');
    const grid = element('div'); grid.style.cssText = 'display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:12px';
    for (const [resource, items] of entries) {
      const box = element('div', undefined, 'card'); box.style.margin = '0';
      box.append(element('div', labels[resource], 'muted'), element('strong', String(items.length)));
      grid.append(box);
    }
    stats.append(grid); target.append(stats, element('p', 'Choose a section from the navigation to manage ministry content.', 'muted'));
  } catch (error) { target.replaceChildren(element('div', error instanceof Error ? error.message : 'Unable to load overview.', 'status error')); }
}
async function loadResource(resource: string, target: HTMLElement) {
  target.replaceChildren(element('div', 'Loading…', 'status'));
  try {
    const response = await api(`/api/admin/${resource}`);
    rows = response.data as Row[];
    renderTable(resource, target);
  } catch (error) { target.replaceChildren(element('div', error instanceof Error ? error.message : 'Unable to load records.', 'status error')); }
}
function renderTable(resource: string, target: HTMLElement) {
  target.replaceChildren();
  const card = element('section', undefined, 'card');
  const toolbar = element('div', undefined, 'toolbar');
  toolbar.append(element('h2', labels[resource]));
  if (!['messages', 'prayer_requests'].includes(resource)) {
    const add = element('button', `Add ${labels[resource].replace(/s$/, '')}`, 'btn');
    add.addEventListener('click', () => openEditor(resource, null)); toolbar.append(add);
  }
  card.append(toolbar);
  if (!rows.length) { card.append(element('p', 'No records found.', 'muted')); target.append(card); return; }
  const table = element('table'); const head = element('thead'); const header = element('tr');
  const columns = ['id', ...resources[resource].map((field) => field.key).filter((key) => !['message', 'request', 'description'].includes(key)), 'actions'];
  columns.forEach((column) => header.append(element('th', column === 'actions' ? 'Actions' : column.replaceAll('_', ' ')))); head.append(header); table.append(head);
  const body = element('tbody');
  for (const row of rows) {
    const tr = element('tr');
    for (const column of columns) {
      const td = element('td');
      if (column === 'actions') {
        const actions = element('div', undefined, 'actions');
        const edit = element('button', 'Edit', 'btn secondary'); edit.addEventListener('click', () => openEditor(resource, row)); actions.append(edit);
        const del = element('button', 'Delete', 'btn danger');
        del.addEventListener('click', async () => { if (!confirm('Delete this record?')) return; try { await api(`/api/admin/${resource}/${row.id}`, { method: 'DELETE' }); await loadResource(resource, target); } catch (err) { alert(err instanceof Error ? err.message : 'Delete failed.'); } });
        actions.append(del); td.append(actions);
      } else td.textContent = String(row[column] ?? '—');
      tr.append(td);
    }
    body.append(tr);
  }
  table.append(body); const wrap = element('div', undefined, 'table-wrap'); wrap.append(table); card.append(wrap); target.append(card);
}
function openEditor(resource: string, row: Row | null) {
  const overlay = element('div', undefined, 'dialog');
  const panel = element('section', undefined, 'dialog-box');
  panel.append(element('h2', `${row ? 'Edit' : 'Add'} ${labels[resource].replace(/s$/, '')}`));
  const form = element('form');
  for (const field of resources[resource]) {
    if (field.readonly) continue;
    const wrap = element('div', undefined, 'field'); const id = `field-${field.key}`;
    const label = element('label', field.label); label.htmlFor = id; wrap.append(label);
    let input: HTMLInputElement | HTMLTextAreaElement | HTMLSelectElement;
    if (field.type === 'textarea') input = element('textarea');
    else if (field.options) {
      const select = element('select');
      for (const option of field.options) { const item = element('option', option); item.value = option; select.append(item); }
      input = select;
    } else { const control = element('input'); control.type = field.type ?? 'text'; input = control; }
    input.id = id; input.name = field.key;
    if (input instanceof HTMLInputElement && field.type === 'checkbox') input.checked = Boolean(row?.[field.key]);
    else if (row?.[field.key] !== undefined && !(input instanceof HTMLInputElement && input.type === 'checkbox')) input.value = String(row[field.key] ?? '');
    if (!row && field.key === 'event_type') input.value = 'special';
    if (!row && field.key === 'status') input.value = 'upcoming';
    if (!row && field.key === 'schedule_type') input.value = 'regular';
    wrap.append(input); form.append(wrap);
  }
  const controls = element('div', undefined, 'dialog-actions');
  const cancel = element('button', 'Cancel', 'btn secondary'); cancel.type = 'button'; cancel.addEventListener('click', () => overlay.remove());
  const save = element('button', 'Save', 'btn'); save.type = 'submit'; controls.append(cancel, save); form.append(controls);
  form.addEventListener('submit', async (event) => {
    event.preventDefault(); if (busy) return; busy = true; save.disabled = true;
    const data: Row = {};
    for (const field of resources[resource]) {
      if (field.readonly) continue;
      const input = form.elements.namedItem(field.key);
      if (input instanceof HTMLInputElement && input.type === 'checkbox') data[field.key] = input.checked;
      else if (input instanceof HTMLInputElement || input instanceof HTMLTextAreaElement || input instanceof HTMLSelectElement) data[field.key] = input.value;
    }
    try {
      await api(row ? `/api/admin/${resource}/${row.id}` : `/api/admin/${resource}`, { method: row ? 'PUT' : 'POST', body: JSON.stringify(data) });
      overlay.remove(); const target = app.querySelector<HTMLElement>('.main > div:last-child'); if (target) await loadResource(resource, target);
    } catch (error) { alert(error instanceof Error ? error.message : 'Save failed.'); }
    finally { busy = false; save.disabled = false; }
  });
  panel.append(form); overlay.append(panel); overlay.addEventListener('click', (event) => { if (event.target === overlay) overlay.remove(); }); document.body.append(overlay);
}

api('/api/admin/session').then(() => renderShell()).catch(() => showLogin());
