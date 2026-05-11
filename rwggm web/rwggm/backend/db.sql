-- Messages table
CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Events table
CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    event_date DATE NOT NULL,
    event_time TIME,
    description TEXT,
    event_type ENUM('weekly', 'monthly', 'special') DEFAULT 'weekly',
    status ENUM('upcoming', 'ongoing', 'completed') DEFAULT 'upcoming',
    live_stream_url VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Gallery table
CREATE TABLE gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    image_url VARCHAR(500) NOT NULL,
    description TEXT,
    category VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Weekly schedule table
CREATE TABLE schedules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    day_of_week VARCHAR(20) NOT NULL,
    program_name VARCHAR(200) NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME,
    location VARCHAR(200),
    schedule_type ENUM('regular', 'monthly', 'broadcast') DEFAULT 'regular',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Branches table
CREATE TABLE branches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    location TEXT NOT NULL,
    description TEXT,
    service_times VARCHAR(200),
    contact_phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Prayer requests table
CREATE TABLE prayer_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    request TEXT NOT NULL,
    is_confidential BOOLEAN DEFAULT FALSE,
    status ENUM('received', 'praying', 'answered') DEFAULT 'received',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Newsletter subscribers
CREATE TABLE subscribers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) UNIQUE NOT NULL,
    name VARCHAR(100),
    is_active BOOLEAN DEFAULT TRUE,
    subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Admin users
CREATE TABLE admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    full_name VARCHAR(100),
    role ENUM('admin', 'editor', 'viewer') DEFAULT 'editor',
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample admin user (password: admin123)
INSERT INTO admin_users (username, password, email, full_name, role) 
VALUES ('admin', '$2y$10$YPnsM76ze2c0rljDTMECpuw46ID1wePa2v0nTka6PjlA4MidlKVbm', 'admin@revealedwordministries.net', 'Administrator', 'admin');

-- Insert sample events
INSERT INTO events (title, event_date, event_time, description, event_type) VALUES
('Hour of Perfection', '2026-02-01', '06:00:00', 'Monthly program to dedicate the new month to God', 'monthly'),
('Power Night', '2026-02-06', '22:00:00', 'Night of intense prayer and spiritual warfare', 'special'),
('Virtuous Women Meeting', '2026-02-07', '16:00:00', 'Monthly gathering of women for fellowship and empowerment', 'monthly');

-- Insert sample schedules
INSERT INTO schedules (day_of_week, program_name, start_time, end_time, schedule_type) VALUES
('Sunday', 'Sunday Service', '08:00:00', '11:00:00', 'regular'),
('Tuesday', 'Interdenominational School of the Word', '16:30:00', '18:30:00', 'regular'),
('Thursday', 'Power Encounter', '16:30:00', '18:30:00', 'regular'),
('1st Day', 'Hour of Perfection', '06:00:00', '08:00:00', 'monthly'),
('Last Saturday', 'Hours of Wonders', '10:00:00', '14:00:00', 'monthly');
