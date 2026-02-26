-- Biblioteka - Database Schema
-- Kreiranje baze podataka

CREATE DATABASE IF NOT EXISTS library_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE library_db;

-- ============================================================
-- Tabela korisnika
-- ============================================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    phone VARCHAR(30) DEFAULT NULL,
    address VARCHAR(255) DEFAULT NULL,
    role ENUM('user', 'librarian', 'admin') NOT NULL DEFAULT 'user',
    is_active TINYINT(1) NOT NULL DEFAULT 0,
    is_blocked TINYINT(1) NOT NULL DEFAULT 0,
    block_reason VARCHAR(255) DEFAULT NULL,
    activation_token VARCHAR(255) DEFAULT NULL,
    reset_token VARCHAR(255) DEFAULT NULL,
    reset_token_expires DATETIME DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB;

-- ============================================================
-- Tabela kategorija
-- ============================================================
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- Tabela knjiga
-- ============================================================
CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    isbn VARCHAR(20) DEFAULT NULL,
    description TEXT DEFAULT NULL,
    category_id INT DEFAULT NULL,
    publisher VARCHAR(255) DEFAULT NULL,
    publish_year INT DEFAULT NULL,
    page_count INT DEFAULT NULL,
    language VARCHAR(50) DEFAULT 'Srpski',
    cover_image VARCHAR(500) DEFAULT NULL,
    total_copies INT NOT NULL DEFAULT 1,
    available_copies INT NOT NULL DEFAULT 1,
    google_books_id VARCHAR(50) DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    INDEX idx_title (title),
    INDEX idx_author (author),
    INDEX idx_isbn (isbn),
    INDEX idx_category (category_id),
    FULLTEXT idx_fulltext (title, author, description)
) ENGINE=InnoDB;

-- ============================================================
-- Tabela zaduživanja (loans)
-- ============================================================
CREATE TABLE loans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    issued_by INT DEFAULT NULL,
    loan_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    due_date DATETIME NOT NULL,
    return_date DATETIME DEFAULT NULL,
    status ENUM('active', 'returned', 'overdue', 'lost') NOT NULL DEFAULT 'active',
    penalty_amount DECIMAL(10,2) DEFAULT 0.00,
    notes TEXT DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    FOREIGN KEY (issued_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user (user_id),
    INDEX idx_book (book_id),
    INDEX idx_status (status),
    INDEX idx_due_date (due_date)
) ENGINE=InnoDB;

-- ============================================================
-- Tabela rezervacija
-- ============================================================
CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    status ENUM('pending', 'confirmed', 'cancelled', 'expired', 'completed') NOT NULL DEFAULT 'pending',
    reserved_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    expires_at DATETIME DEFAULT NULL,
    confirmed_by INT DEFAULT NULL,
    notes TEXT DEFAULT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    FOREIGN KEY (confirmed_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user (user_id),
    INDEX idx_book (book_id),
    INDEX idx_status (status)
) ENGINE=InnoDB;

-- ============================================================
-- Tabela recenzija
-- ============================================================
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    rating TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment TEXT DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    UNIQUE KEY unique_review (user_id, book_id),
    INDEX idx_book (book_id)
) ENGINE=InnoDB;

-- ============================================================
-- Tabela notifikacija
-- ============================================================
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('reminder', 'reservation', 'general', 'penalty', 'new_book') NOT NULL DEFAULT 'general',
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_read (is_read)
) ENGINE=InnoDB;

-- ============================================================
-- Tabela podešavanja sistema
-- ============================================================
CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT NOT NULL,
    description VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB;

-- ============================================================
-- Tabela lokacija (za interaktivnu SVG mapu)
-- ============================================================
CREATE TABLE locations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    floor INT NOT NULL DEFAULT 0,
    sector VARCHAR(10) NOT NULL,
    shelf VARCHAR(20) NOT NULL,
    svg_x DECIMAL(6,2) DEFAULT NULL,
    svg_y DECIMAL(6,2) DEFAULT NULL,
    description VARCHAR(255) DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Dodaj location_id u books tabelu
ALTER TABLE books ADD COLUMN location_id INT DEFAULT NULL AFTER google_books_id;
ALTER TABLE books ADD FOREIGN KEY (location_id) REFERENCES locations(id) ON DELETE SET NULL;

-- Dodaj qr_code u books tabelu
ALTER TABLE books ADD COLUMN qr_code VARCHAR(255) DEFAULT NULL AFTER location_id;

-- ============================================================
-- Tabela praćenja napretka čitanja
-- ============================================================
CREATE TABLE reading_progress (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    current_page INT NOT NULL DEFAULT 0,
    total_pages INT NOT NULL DEFAULT 0,
    status ENUM('reading', 'completed', 'paused', 'want_to_read') NOT NULL DEFAULT 'reading',
    started_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    completed_at DATETIME DEFAULT NULL,
    notes TEXT DEFAULT NULL,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    UNIQUE KEY unique_progress (user_id, book_id),
    INDEX idx_user (user_id),
    INDEX idx_status (status)
) ENGINE=InnoDB;

-- ============================================================
-- Tabela poruka (In-app chat sa bibliotekarom)
-- ============================================================
CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    receiver_id INT DEFAULT NULL,
    subject VARCHAR(255) DEFAULT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    parent_id INT DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (parent_id) REFERENCES messages(id) ON DELETE SET NULL,
    INDEX idx_sender (sender_id),
    INDEX idx_receiver (receiver_id),
    INDEX idx_read (is_read)
) ENGINE=InnoDB;

-- ============================================================
-- SQL Views za statistiku
-- ============================================================
CREATE OR REPLACE VIEW v_book_statistics AS
SELECT
    b.id,
    b.title,
    b.author,
    b.total_copies,
    b.available_copies,
    COUNT(DISTINCT l.id) AS total_loans,
    COUNT(DISTINCT CASE WHEN l.status IN ('active', 'overdue') THEN l.id END) AS active_loans,
    COUNT(DISTINCT r.id) AS total_reservations,
    COALESCE(AVG(rv.rating), 0) AS avg_rating,
    COUNT(DISTINCT rv.id) AS review_count
FROM books b
LEFT JOIN loans l ON b.id = l.book_id
LEFT JOIN reservations r ON b.id = r.book_id AND r.status IN ('pending', 'confirmed')
LEFT JOIN reviews rv ON b.id = rv.book_id
GROUP BY b.id;

CREATE OR REPLACE VIEW v_user_statistics AS
SELECT
    u.id,
    u.first_name,
    u.last_name,
    u.email,
    u.role,
    u.is_active,
    u.is_blocked,
    COUNT(DISTINCT l.id) AS total_loans,
    COUNT(DISTINCT CASE WHEN l.status IN ('active', 'overdue') THEN l.id END) AS active_loans,
    COUNT(DISTINCT CASE WHEN l.status = 'overdue' THEN l.id END) AS overdue_loans,
    COALESCE(SUM(l.penalty_amount), 0) AS total_penalties,
    COUNT(DISTINCT rv.id) AS total_reviews
FROM users u
LEFT JOIN loans l ON u.id = l.user_id
LEFT JOIN reviews rv ON u.id = rv.user_id
WHERE u.role = 'user'
GROUP BY u.id;

-- ============================================================
-- Početni podaci
-- ============================================================

-- Lokacije (police u biblioteci za SVG mapu)
INSERT INTO locations (name, floor, sector, shelf, svg_x, svg_y, description) VALUES
('Romani - Sektor A', 0, 'A', 'A1', 120.00, 80.00, 'Prizemlje, levo krilo - romani i beletristika'),
('Romani - Sektor A', 0, 'A', 'A2', 120.00, 150.00, 'Prizemlje, levo krilo - romani i beletristika'),
('Naučna fantastika', 0, 'A', 'A3', 120.00, 220.00, 'Prizemlje, levo krilo - naučna fantastika'),
('Istorija i nauka', 0, 'B', 'B1', 300.00, 80.00, 'Prizemlje, desno krilo - istorija i nauka'),
('Filozofija i psihologija', 0, 'B', 'B2', 300.00, 150.00, 'Prizemlje, desno krilo - filozofija i psihologija'),
('Biografije', 0, 'B', 'B3', 300.00, 220.00, 'Prizemlje, desno krilo - biografije'),
('Dečija literatura', 1, 'C', 'C1', 120.00, 80.00, 'Sprat 1, levo - dečija literatura'),
('Poezija i umetnost', 1, 'C', 'C2', 120.00, 150.00, 'Sprat 1, levo - poezija i umetnost'),
('Informatika i tehnika', 1, 'D', 'D1', 300.00, 80.00, 'Sprat 1, desno - informatika i tehnika'),
('Pravo, ekonomija, medicina', 1, 'D', 'D2', 300.00, 150.00, 'Sprat 1, desno - stručna literatura'),
('Sport', 1, 'D', 'D3', 300.00, 220.00, 'Sprat 1, desno - sport');

-- Kategorije
INSERT INTO categories (name, description) VALUES
('Romani', 'Beletristika i romaneskna književnost'),
('Naučna fantastika', 'Naučno-fantastična književnost'),
('Istorija', 'Istorijske knjige i monografije'),
('Nauka', 'Naučne i popularnoznaučne knjige'),
('Filozofija', 'Filozofska dela'),
('Biografija', 'Biografije i autobiografije'),
('Poezija', 'Poetska dela'),
('Dečija literatura', 'Knjige za decu i mlade'),
('Psihologija', 'Knjige iz oblasti psihologije'),
('Informatika', 'Knjige o računarima i programiranju'),
('Umetnost', 'Knjige o umetnosti i dizajnu'),
('Pravo', 'Pravna literatura'),
('Ekonomija', 'Ekonomija i poslovanje'),
('Medicina', 'Medicinska literatura'),
('Sport', 'Sportska literatura');

-- Podrazumevana podešavanja
INSERT INTO settings (setting_key, setting_value, description) VALUES
('library_name', 'Gradska biblioteka', 'Naziv biblioteke'),
('working_hours', 'Pon-Pet: 08:00-20:00, Sub: 09:00-14:00', 'Radno vreme'),
('address', 'Trg slobode 1, 11000 Beograd', 'Adresa biblioteke'),
('phone', '+381 11 123 4567', 'Kontakt telefon'),
('email', 'info@biblioteka.rs', 'Kontakt email'),
('max_loans_per_user', '5', 'Maksimalan broj istovremenih zaduženja po korisniku'),
('loan_period_days', '14', 'Period zaduživanja knjiga u danima'),
('reservation_expiry_days', '3', 'Rok za preuzimanje rezervisane knjige u danima'),
('penalty_per_day', '50', 'Kazna za kašnjenje po danu (RSD)'),
('membership_rules', 'Za učlanjenje je potrebna lična karta ili pasoš. Članarina je besplatna. Članovi mogu zadužiti do 5 knjiga istovremeno na period od 14 dana.', 'Pravila za učlanjenje');

-- Admin korisnik (lozinka: password)
INSERT INTO users (email, password, first_name, last_name, role, is_active) VALUES
('admin@biblioteka.rs', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin', 'Sistem', 'admin', 1);

-- Bibliotekari (lozinka za sve: password)
INSERT INTO users (email, password, first_name, last_name, phone, role, is_active) VALUES
('marija.petrovic@biblioteka.rs', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Marija', 'Petrović', '+381 63 111 2233', 'librarian', 1),
('nikola.jovanovic@biblioteka.rs', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Nikola', 'Jovanović', '+381 64 222 3344', 'librarian', 1),
('jelena.popovic@biblioteka.rs', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Jelena', 'Popović', '+381 65 333 4455', 'librarian', 1);

-- Članovi biblioteke - 10 članova (lozinka za sve: password)
INSERT INTO users (email, password, first_name, last_name, phone, address, role, is_active, created_at) VALUES
('petar.markovic@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Petar', 'Marković', '+381 60 123 4567', 'Knez Mihailova 15, Beograd', 'user', 1, '2025-09-15 10:30:00'),
('ana.nikolic@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Ana', 'Nikolić', '+381 61 234 5678', 'Bulevar Oslobođenja 42, Novi Sad', 'user', 1, '2025-10-01 14:20:00'),
('stefan.djordjevic@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Stefan', 'Đorđević', '+381 62 345 6789', 'Cara Dušana 8, Niš', 'user', 1, '2025-10-10 09:15:00'),
('milica.stojanovic@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Milica', 'Stojanović', '+381 63 456 7890', 'Kralja Petra 23, Kragujevac', 'user', 1, '2025-10-20 11:00:00'),
('luka.ilic@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Luka', 'Ilić', '+381 64 567 8901', 'Jovana Cvijića 5, Beograd', 'user', 1, '2025-11-01 16:45:00'),
('maja.pavlovic@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Maja', 'Pavlović', '+381 65 678 9012', 'Vojvode Stepe 77, Beograd', 'user', 1, '2025-11-10 08:30:00'),
('dusan.milosevic@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Dušan', 'Milošević', '+381 66 789 0123', 'Maksima Gorkog 12, Novi Sad', 'user', 1, '2025-11-20 13:10:00'),
('ivana.savic@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Ivana', 'Savić', '+381 60 890 1234', 'Nemanjina 3, Čačak', 'user', 1, '2025-12-01 10:00:00'),
('marko.tanaskovic@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Marko', 'Tanasković', '+381 63 112 3456', 'Studentski trg 3, Beograd', 'user', 1, '2025-12-15 15:20:00'),
('jovana.ristic@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Jovana', 'Ristić', '+381 64 223 4567', 'Svetozara Markovića 10, Beograd', 'user', 1, '2026-01-05 09:00:00');

-- ============================================================
-- Početne knjige
-- ============================================================
INSERT INTO books (title, author, isbn, description, category_id, publisher, publish_year, page_count, language, cover_image, total_copies, available_copies) VALUES
('Ana Karenjina', 'Lav Tolstoj', '9788610006513', 'Jedan od najpoznatijih romana svetske književnosti. Priča o ljubavi, strasti i tragediji u ruskom visokom društvu 19. veka.', 1, 'Vulkan izdavaštvo', 1877, 864, 'Srpski', 'https://books.google.com/books/content?id=1LNzDwAAQBAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 5, 5),

('Zločin i kazna', 'Fjodor Dostojevski', '9788610006520', 'Psihološki roman o mladom studentu Raskolnikovu koji počini ubistvo i suočava se sa moralnim posledicama svog čina.', 1, 'Vulkan izdavaštvo', 1866, 672, 'Srpski', 'https://books.google.com/books/content?id=kLReDwAAQBAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 4, 4),

('Mali princ', 'Antoan de Sent-Egziperi', '9788610003987', 'Jedna od najčitanijih i najprevođenijih knjiga na svetu. Filozofska priča o malom princu koji putuje sa planete na planetu.', 8, 'Vulkan izdavaštvo', 1943, 96, 'Srpski', 'https://books.google.com/books/content?id=wMgz_mKzAYEC&printsec=frontcover&img=1&zoom=1&source=gbs_api', 6, 6),

('Starac i more', 'Ernest Hemingvej', '9788610002546', 'Priča o starom ribaru Santijagu i njegovoj borbi sa ogromnom ribom na otvorenom moru. Nobelova nagrada za književnost.', 1, 'Laguna', 1952, 128, 'Srpski', 'https://books.google.com/books/content?id=bDDIAgAAQBAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 3, 3),

('1984', 'Džordž Orvel', '9788610004215', 'Distopijski roman o totalitarnom društvu u kojem Veliki Brat nadgleda svaki aspekt života građana.', 2, 'Laguna', 1949, 352, 'Srpski', 'https://books.google.com/books/content?id=kotPYEqx7kMC&printsec=frontcover&img=1&zoom=1&source=gbs_api', 5, 5),

('Majstor i Margarita', 'Mihail Bulgakov', '9788610005328', 'Fantastični roman koji se odvija u Moskvi 1930-ih, sa pojavom đavola koji donosi haos u živote stanovnika.', 1, 'Laguna', 1967, 480, 'Srpski', 'https://books.google.com/books/content?id=7pXxAAAAMAAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 3, 3),

('Sapijens: Kratka istorija čovečanstva', 'Juval Noa Harari', '9788610013856', 'Fascinantno putovanje kroz istoriju ljudske vrste od kamenog doba do danas.', 3, 'Laguna', 2011, 480, 'Srpski', 'https://books.google.com/books/content?id=FmyBAwAAQBAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 4, 4),

('Kratka istorija vremena', 'Stiven Hoking', '9788610009231', 'Popularnoznaučna knjiga o kosmologiji, crnim rupama, velikom prasku i prirodi vremena.', 4, 'Alnari', 1988, 256, 'Srpski', 'https://books.google.com/books/content?id=oZhagX6UWOMC&printsec=frontcover&img=1&zoom=1&source=gbs_api', 3, 3),

('Ilijada', 'Homer', '9788610003512', 'Ep o poslednjih pedeset dana Trojanskog rata, jedan od najstarijih sačuvanih književnih dela zapadne civilizacije.', 7, 'Dereta', -800, 512, 'Srpski', 'https://books.google.com/books/content?id=LwVaPwAACAAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 3, 3),

('Proces', 'Franc Kafka', '9788610005731', 'Roman o čoveku koji je optužen i procesuiran od strane nedostupnog autoriteta, bez saznanja o prirodi svog zločina.', 1, 'LOM', 1925, 272, 'Srpski', 'https://books.google.com/books/content?id=pSIWAAAAQBAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 2, 2),

('Hari Poter i Kamen mudrosti', 'Dž.K. Rouling', '9788610007824', 'Prvi deo čuvene serije o mladom čarobnjaku Hariju Poteru i njegovim avanturama u školi magije Hogvorts.', 8, 'Evro Book', 1997, 336, 'Srpski', 'https://books.google.com/books/content?id=wrOQLV6xB-wC&printsec=frontcover&img=1&zoom=1&source=gbs_api', 5, 5),

('Derviš i smrt', 'Meša Selimović', '9788650517659', 'Jedno od najznačajnijih dela južnoslovenske književnosti. Priča o dervišu Ahmed Nurudinu i njegovoj borbi za pravdu.', 1, 'Laguna', 1966, 432, 'Srpski', 'https://books.google.com/books/content?id=wM_iswEACAAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 4, 4),

('Na Drini ćuprija', 'Ivo Andrić', '9788610016154', 'Roman-hronika o mostu na Drini u Višegradu kroz četiri veka. Nobelova nagrada za književnost 1961.', 1, 'Laguna', 1945, 368, 'Srpski', 'https://books.google.com/books/content?id=PMUSAAAAYAAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 6, 6),

('Mobi Dik', 'Herman Melvil', '9788610003048', 'Avanturistički roman o kapetanu Ahabu i njegovoj opsesivnoj poteri za belim kitom.', 1, 'Vulkan izdavaštvo', 1851, 640, 'Srpski', 'https://books.google.com/books/content?id=QPVhDQAAQBAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 3, 3),

('Uvod u programiranje sa Python-om', 'John Zelle', '9781590282410', 'Odličan uvod u programiranje koristeći Python programski jezik.', 10, 'Franklin Beedle', 2010, 552, 'Engleski', 'https://books.google.com/books/content?id=dAIhAQAAIAAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 3, 3),

('Čovek u potrazi za smislom', 'Viktor Frankl', '9788610013283', 'Autobiografsko delo o preživljavanju holokausta i logoterapiji - pronalaženju smisla i u najgorim okolnostima.', 9, 'Laguna', 1946, 176, 'Srpski', 'https://books.google.com/books/content?id=K2AvVMCFhHkC&printsec=frontcover&img=1&zoom=1&source=gbs_api', 4, 4),

('Gospođica', 'Ivo Andrić', '9788610011883', 'Roman o škrtoj i usamljenoj ženi Rajki Radaković, prikazan kroz duboku psihološku analizu.', 1, 'Laguna', 1945, 256, 'Srpski', 'https://books.google.com/books/content?id=Jt9jAAAAMAAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 3, 3),

('Seobe', 'Miloš Crnjanski', '9788610005113', 'Ep o seobama srpskog naroda u 18. veku, jedno od najvažnijih dela srpske književnosti.', 1, 'Laguna', 1929, 400, 'Srpski', 'https://books.google.com/books/content?id=ePNjAAAAMAAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 4, 4),

('Prokleta avlija', 'Ivo Andrić', '9788610011890', 'Priča u priči o zatvoru u Carigradu gde se susreću različite sudbine i kulture.', 1, 'Laguna', 1954, 128, 'Srpski', 'https://books.google.com/books/content?id=PMUSAAAAYAAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 3, 3),

('Alisa u Zemlji čuda', 'Luis Kerol', '9788610002102', 'Fantastična priča o devojčici Alisi koja upada u čudesan svet pun neobičnih bića i apsurdnih situacija.', 8, 'Vulkan izdavaštvo', 1865, 176, 'Srpski', 'https://books.google.com/books/content?id=Y7sOAAAAIAAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 4, 4),

-- Nove knjige uvezene sa Google Books API

('Braća Karamazovi', 'F. M. Dostojevski', '9788610003574', 'Poslednji roman Dostojevskog, filozofska drama o tri brata i ubistvu njihovog oca. Jedno od najvećih dela svetske književnosti.', 1, 'Vulkan izdavaštvo', 1880, 928, 'Srpski', 'https://books.google.com/books/content?id=wJDaDwAAQBAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 4, 4),

('Sto godina samoće', 'Gabriel García Márquez', '9788610010169', 'Magično-realistički roman o porodici Buendija kroz sedam generacija u izmišljenom gradiću Makondu.', 1, 'Laguna', 1967, 420, 'Srpski', 'https://books.google.com/books/content?id=pgPWAjKbPVYC&printsec=frontcover&img=1&zoom=1&source=gbs_api', 3, 3),

('Besnilo', 'Borislav Pekić', '9788610004901', 'Roman o epidemiji besnila u Londonu. Metafora o razaranju civilizacije i ljudske prirode.', 1, 'Laguna', 1987, 568, 'Srpski', 'https://books.google.com/books/content?id=YWJOMAEACAAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 3, 3),

('Gospoda Glembajevi', 'Miroslav Krleža', '9789533041018', 'Drama o propasti građanske porodice Glembaj. Krležino najpoznatije dramsko delo.', 1, 'Školska knjiga', 1929, 160, 'Srpski', 'https://books.google.com/books/content?id=tCgvAAAAMAAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 4, 4),

('Don Kihot', 'Migel de Servantes', '9780060934347', 'Klasik svetske književnosti o ludom vitezu koji se bori sa vetrenjačama. Jedan od prvih modernih romana.', 1, 'Harper Collins', 1605, 992, 'Srpski', 'https://books.google.com/books/content?id=eUo_AAAAYAAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 3, 3),

('Rat i mir', 'Lav Tolstoj', '9781400079988', 'Monumentalni roman o pet aristokratskih porodica tokom Napoleonovih ratova. Remek-delo svetske književnosti.', 1, 'Vintage Classics', 1869, 1296, 'Srpski', 'https://books.google.com/books/content?id=c4HHNAAACAAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 3, 3),

('Gorski vijenac', 'Petar II Petrović Njegoš', '9788617174819', 'Ep o istrazi poturica u Crnoj Gori. Najveće delo crnogorske i jedna od najvažnijih dela srpske književnosti.', 1, 'Školska knjiga', 1847, 160, 'Srpski', 'https://books.google.com/books/content?id=v8VhAAAAMAAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 3, 3),

('Veliki Getsbi', 'F. Skot Ficdžerald', '9780743273565', 'Roman o američkom snu, bogatstvu i izgubljenoj ljubavi u doba džez muzike 1920-ih.', 1, 'Scribner', 1925, 180, 'Srpski', 'https://books.google.com/books/content?id=iXn5U2IzVH0C&printsec=frontcover&img=1&zoom=1&source=gbs_api', 4, 4),

('Dune', 'Frank Herbert', '9780441013593', 'Naučno-fantastični ep o planeti Arakis, začinima i borbi za opstanak. Jedan od najprodavanijih SF romana svih vremena.', 2, 'Ace Books', 1965, 688, 'Engleski', 'https://books.google.com/books/content?id=B1hSG45JCX4C&printsec=frontcover&img=1&zoom=1&source=gbs_api', 4, 4),

('Fahrenheit 451', 'Ray Bradbury', '9781451673319', 'Distopijski roman o društvu u kojem su knjige zabranjene i vatrogasci ih spaljuju.', 2, 'Simon & Schuster', 1953, 194, 'Engleski', 'https://books.google.com/books/content?id=AU9YtwAACAAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 3, 3),

('Vrli novi svet', 'Aldous Huxley', '9780060850524', 'Distopijski roman o budućem društvu kontrolisanom genetskim inženjeringom i drogom soma.', 2, 'Harper Perennial', 1932, 288, 'Engleski', 'https://books.google.com/books/content?id=zyePPwAACAAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 4, 4),

('Zadužbina', 'Isaac Asimov', '9780553293357', 'Naučno-fantastični roman o propasti Galaktičkog carstva i pokušaju očuvanja znanja čovečanstva.', 2, 'Bantam', 1951, 296, 'Engleski', 'https://books.google.com/books/content?id=LYmzDAAAQBAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 3, 3),

('Puške, klice i čelik', 'Jared M. Diamond', '9780393354324', 'Zašto su neke civilizacije dominirale drugima? Fascinantna analiza istorije čovečanstva.', 3, 'W. W. Norton', 1997, 528, 'Engleski', 'https://books.google.com/books/content?id=1W4JnCxyo5gC&printsec=frontcover&img=1&zoom=1&source=gbs_api', 3, 3),

('Kratka istorija skoro svega', 'Bill Bryson', '9780767908184', 'Zabavno putovanje kroz nauku - od atoma do kosmosa, od dinosaurusa do bakterija.', 3, 'Broadway Books', 2003, 544, 'Engleski', 'https://books.google.com/books/content?id=41wRAgAAQBAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 3, 3),

('Kosmos', 'Carl Sagan', '9780345539434', 'Popularnoznaučna knjiga i TV serija o svemiru, životu i mestu čovečanstva u kosmosu.', 4, 'Ballantine Books', 1980, 432, 'Engleski', 'https://books.google.com/books/content?id=_-XhL6_xsVkC&printsec=frontcover&img=1&zoom=1&source=gbs_api', 3, 3),

('Sebični gen', 'Richard Dawkins', '9780198788607', 'Revolucionarna knjiga o evoluciji iz perspektive gena. Promenila je način razmišljanja o biologiji.', 4, 'Oxford University Press', 1976, 544, 'Engleski', 'https://books.google.com/books/content?id=WkHO9HI7koEC&printsec=frontcover&img=1&zoom=1&source=gbs_api', 3, 3),

('Država', 'Platon', '9780140455113', 'Jedno od najuticajnijih filozofskih dela svih vremena. Dijalog o pravdi, državi i idealnom društvu.', 5, 'Penguin Classics', -380, 416, 'Srpski', 'https://books.google.com/books/content?id=CpBnDAAAQBAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 3, 3),

('Tako je govorio Zaratustra', 'Fridrih Niče', '9788610002898', 'Filozofski roman o Zaratustri koji silazi sa planine da podeli svoju mudrost sa svetom. Natčovek, volja za moć.', 5, 'Dereta', 1885, 352, 'Srpski', 'https://books.google.com/books/content?id=pCR2DQAAQBAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 3, 3),

('Meditacije', 'Marko Aurelije', '9780140449334', 'Privatni dnevnik rimskog cara i stoičkog filozofa. Bezvremena mudrost o životu, smrti i vrlini.', 5, 'Penguin Classics', 180, 304, 'Srpski', 'https://books.google.com/books/content?id=kGk0BgAAQBAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 4, 4),

('Steve Jobs', 'Walter Isaacson', '9781451648539', 'Jedina zvanična biografija osnivača Apple-a, bazirana na više od 40 intervjua sa Jobsom.', 6, 'Simon & Schuster', 2011, 656, 'Engleski', 'https://books.google.com/books/content?id=8U2oAAAAQBAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 3, 3),

('Moji pronalasci', 'Nikola Tesla', '9781599869940', 'Autobiografija jednog od najgenijalnijih izumitelja u istoriji čovečanstva.', 6, 'Cosimo Classics', 1919, 112, 'Srpski', 'https://books.google.com/books/content?id=0Si0BAAAQBAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 4, 4),

('Antologija novije srpske lirike', 'Bogdan Popović', '9788617058430', 'Antologija koja je definisala kanon srpske poezije. Izbor najlepših pesama srpskih pesnika.', 7, 'Školska knjiga', 1911, 320, 'Srpski', 'https://books.google.com/books/content?id=QwQ1AQAAIAAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 3, 3),

('Hobit', 'J.R.R. Tolkien', '9780547928227', 'Avantura hobita Bilba Baginsa koji kreće na neočekivano putovanje sa čarobnjakom Gandalfom i trinaest patuljaka.', 8, 'Houghton Mifflin', 1937, 320, 'Engleski', 'https://books.google.com/books/content?id=pD6arNyKyi8C&printsec=frontcover&img=1&zoom=1&source=gbs_api', 5, 5),

('Čarli i fabrika čokolade', 'Roald Dahl', '9780142410318', 'Priča o dečaku Čarliju koji osvaja zlatnu kartu za obilazak magične fabrike čokolade Vilija Vonke.', 8, 'Penguin Books', 1964, 176, 'Engleski', 'https://books.google.com/books/content?id=f6yKDQAAQBAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 4, 4),

('Lav, veštica i orman', 'C. S. Lewis', '9780064404990', 'Četvoro dece ulazi kroz orman u magičnu zemlju Narniju koju drži u večnoj zimi zla Bela Veštica.', 8, 'HarperCollins', 1950, 208, 'Engleski', 'https://books.google.com/books/content?id=dOluDQAAQBAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 4, 4),

('Razmišljaj brzo i polako', 'Daniel Kahneman', '9780374533557', 'Nobelovac objašnjava dva sistema mišljenja - brzi intuitivni i spori analitički. Revolucionarna knjiga o psihologiji odlučivanja.', 9, 'Farrar Straus and Giroux', 2011, 499, 'Engleski', 'https://books.google.com/books/content?id=ZuKTvERuPG8C&printsec=frontcover&img=1&zoom=1&source=gbs_api', 4, 4),

('Atomske navike', 'Džejms Klir', '9780735211292', 'Praktičan vodič za građenje dobrih navika i razbijanje loših. Male promene, izvanredni rezultati.', 9, 'Avery', 2018, 320, 'Engleski', 'https://books.google.com/books/content?id=XfFvDwAAQBAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 5, 5),

('Čist kod', 'Robert C. Martin', '9780132350884', 'Priručnik za pisanje čistog, čitljivog i održivog koda. Obavezna literatura za svakog programera.', 10, 'Prentice Hall', 2008, 464, 'Engleski', 'https://books.google.com/books/content?id=_i6bDeoCQzsC&printsec=frontcover&img=1&zoom=1&source=gbs_api', 4, 4),

('Dizajn obrasci', 'Erich Gamma, Richard Helm, Ralph Johnson, John Vlissides', '9780201633610', 'Klasična knjiga o projektnim obrascima u objektno orijentisanom programiranju. Gang of Four.', 10, 'Addison-Wesley', 1994, 416, 'Engleski', 'https://books.google.com/books/content?id=6oHuKQe3TjQC&printsec=frontcover&img=1&zoom=1&source=gbs_api', 3, 3),

('Bogat otac, siromašan otac', 'Robert T. Kiyosaki', '9781612680194', 'Bestseler o finansijskoj pismenosti. Lekcije o novcu koje bogati uče svoju decu, a siromašni ne.', 13, 'Plata Publishing', 1997, 336, 'Srpski', 'https://books.google.com/books/content?id=2cVJPgAACAAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 4, 4);

-- Dodeli lokacije knjigama
UPDATE books SET location_id = 1 WHERE category_id = 1 AND id <= 6;
UPDATE books SET location_id = 2 WHERE category_id = 1 AND id > 6;
UPDATE books SET location_id = 3 WHERE category_id = 2;
UPDATE books SET location_id = 4 WHERE category_id IN (3, 4);
UPDATE books SET location_id = 5 WHERE category_id IN (5, 9);
UPDATE books SET location_id = 6 WHERE category_id = 6;
UPDATE books SET location_id = 7 WHERE category_id = 8;
UPDATE books SET location_id = 8 WHERE category_id IN (7, 11);
UPDATE books SET location_id = 9 WHERE category_id = 10;
UPDATE books SET location_id = 10 WHERE category_id IN (12, 13, 14);
UPDATE books SET location_id = 11 WHERE category_id = 15;

-- Generiši QR kodove za knjige (format: BOOK-{id})
UPDATE books SET qr_code = CONCAT('BOOK-', LPAD(id, 5, '0'));

-- Dodaj last_read_at kolonu za day streak praćenje
ALTER TABLE reading_progress ADD COLUMN last_read_at DATETIME DEFAULT NULL AFTER notes;

-- ============================================================
-- Realni podaci - Zaduživanja (loans)
-- ============================================================
-- Korisnici: 5=Petar, 6=Ana, 7=Stefan, 8=Milica, 9=Luka, 10=Maja, 11=Dušan, 12=Ivana, 13=Marko, 14=Jovana
-- Bibliotekari: 2=Marija, 3=Nikola, 4=Jelena

-- Vraćena zaduživanja (istorija)
INSERT INTO loans (user_id, book_id, issued_by, loan_date, due_date, return_date, status, penalty_amount) VALUES
(5, 1, 2, '2025-10-01 10:00:00', '2025-10-15 10:00:00', '2025-10-14 09:30:00', 'returned', 0.00),
(5, 13, 3, '2025-10-20 11:00:00', '2025-11-03 11:00:00', '2025-11-01 14:00:00', 'returned', 0.00),
(5, 7, 2, '2025-11-15 09:00:00', '2025-11-29 09:00:00', '2025-12-02 10:00:00', 'returned', 150.00),
(6, 3, 4, '2025-10-05 14:00:00', '2025-10-19 14:00:00', '2025-10-18 16:00:00', 'returned', 0.00),
(6, 5, 2, '2025-11-01 10:30:00', '2025-11-15 10:30:00', '2025-11-14 11:00:00', 'returned', 0.00),
(6, 12, 3, '2025-12-01 09:00:00', '2025-12-15 09:00:00', '2025-12-13 15:00:00', 'returned', 0.00),
(7, 2, 2, '2025-10-10 10:00:00', '2025-10-24 10:00:00', '2025-10-23 11:00:00', 'returned', 0.00),
(7, 6, 4, '2025-11-05 14:30:00', '2025-11-19 14:30:00', '2025-11-25 10:00:00', 'returned', 300.00),
(7, 10, 2, '2025-12-10 09:00:00', '2025-12-24 09:00:00', '2025-12-22 16:00:00', 'returned', 0.00),
(8, 11, 3, '2025-10-15 11:00:00', '2025-10-29 11:00:00', '2025-10-28 09:30:00', 'returned', 0.00),
(8, 1, 2, '2025-11-10 10:00:00', '2025-11-24 10:00:00', '2025-11-23 14:00:00', 'returned', 0.00),
(8, 16, 4, '2025-12-05 09:30:00', '2025-12-19 09:30:00', '2025-12-18 10:00:00', 'returned', 0.00),
(9, 5, 2, '2025-11-01 10:00:00', '2025-11-15 10:00:00', '2025-11-13 11:30:00', 'returned', 0.00),
(9, 15, 3, '2025-11-20 14:00:00', '2025-12-04 14:00:00', '2025-12-03 09:00:00', 'returned', 0.00),
(10, 3, 4, '2025-11-05 09:00:00', '2025-11-19 09:00:00', '2025-11-18 15:00:00', 'returned', 0.00),
(10, 20, 2, '2025-11-25 10:30:00', '2025-12-09 10:30:00', '2025-12-08 14:00:00', 'returned', 0.00),
(10, 8, 3, '2025-12-15 09:00:00', '2025-12-29 09:00:00', '2025-12-28 11:00:00', 'returned', 0.00),
(11, 13, 2, '2025-12-01 10:00:00', '2025-12-15 10:00:00', '2025-12-14 16:00:00', 'returned', 0.00),
(11, 4, 4, '2025-12-20 09:30:00', '2026-01-03 09:30:00', '2026-01-02 10:00:00', 'returned', 0.00),
(12, 9, 2, '2025-11-15 11:00:00', '2025-11-29 11:00:00', '2025-11-28 14:00:00', 'returned', 0.00),
(12, 14, 3, '2025-12-10 10:00:00', '2025-12-24 10:00:00', '2025-12-23 09:30:00', 'returned', 0.00),
(13, 7, 4, '2025-12-20 14:00:00', '2026-01-03 14:00:00', '2026-01-02 11:00:00', 'returned', 0.00),
(13, 2, 2, '2026-01-10 10:00:00', '2026-01-24 10:00:00', '2026-01-22 15:00:00', 'returned', 0.00),
(14, 1, 3, '2026-01-08 09:00:00', '2026-01-22 09:00:00', '2026-01-20 10:30:00', 'returned', 0.00),
(14, 11, 4, '2026-01-15 11:00:00', '2026-01-29 11:00:00', '2026-01-28 14:00:00', 'returned', 0.00);

-- Aktivna zaduživanja (trenutno zaduženo)
INSERT INTO loans (user_id, book_id, issued_by, loan_date, due_date, status) VALUES
(5, 12, 2, '2026-02-05 10:00:00', '2026-02-19 10:00:00', 'active'),
(5, 5, 3, '2026-02-10 09:30:00', '2026-02-24 09:30:00', 'active'),
(6, 1, 4, '2026-02-08 11:00:00', '2026-02-22 11:00:00', 'active'),
(6, 6, 2, '2026-02-12 14:00:00', '2026-02-26 14:00:00', 'active'),
(7, 13, 3, '2026-02-03 10:00:00', '2026-02-17 10:00:00', 'overdue'),
(8, 3, 2, '2026-02-10 09:00:00', '2026-02-24 09:00:00', 'active'),
(9, 7, 4, '2026-02-06 11:30:00', '2026-02-20 11:30:00', 'active'),
(9, 2, 2, '2026-02-11 10:00:00', '2026-02-25 10:00:00', 'active'),
(10, 16, 3, '2026-02-07 14:00:00', '2026-02-21 14:00:00', 'active'),
(11, 8, 4, '2026-02-09 10:30:00', '2026-02-23 10:30:00', 'active'),
(11, 18, 2, '2026-02-13 09:00:00', '2026-02-27 09:00:00', 'active'),
(12, 5, 3, '2026-02-04 11:00:00', '2026-02-18 11:00:00', 'overdue'),
(13, 14, 4, '2026-02-11 14:30:00', '2026-02-25 14:30:00', 'active'),
(13, 9, 2, '2026-02-15 10:00:00', '2026-03-01 10:00:00', 'active'),
(14, 4, 3, '2026-02-12 09:30:00', '2026-02-26 09:30:00', 'active'),
(14, 20, 4, '2026-02-14 11:00:00', '2026-02-28 11:00:00', 'active');

-- Ažuriraj dostupne primerke za aktivno zadužene knjige
UPDATE books SET available_copies = available_copies - 1 WHERE id IN (12, 5, 1, 6, 13, 3, 7, 2, 16, 8, 18, 5, 14, 9, 4, 20);
-- Ispravka: ponovljeni id-evi, radimo tačno
UPDATE books SET available_copies = total_copies;
UPDATE books b SET available_copies = total_copies - (
    SELECT COUNT(*) FROM loans l WHERE l.book_id = b.id AND l.status IN ('active', 'overdue')
);

-- ============================================================
-- Realni podaci - Rezervacije
-- ============================================================
INSERT INTO reservations (user_id, book_id, status, reserved_at, expires_at, confirmed_by) VALUES
(8, 10, 'pending', '2026-02-17 09:00:00', '2026-02-20 09:00:00', NULL),
(14, 6, 'pending', '2026-02-18 10:00:00', '2026-02-21 10:00:00', NULL),
(9, 12, 'confirmed', '2026-02-15 11:00:00', '2026-02-18 11:00:00', 2),
(5, 10, 'completed', '2026-01-20 10:00:00', '2026-01-23 10:00:00', 3),
(6, 7, 'cancelled', '2026-01-25 14:00:00', '2026-01-28 14:00:00', NULL);

-- ============================================================
-- Realni podaci - Recenzije
-- ============================================================
INSERT INTO reviews (user_id, book_id, rating, comment, created_at) VALUES
(5, 1, 5, 'Remek-delo svetske književnosti. Tolstoj majstorski opisuje rusko društvo, a lik Ane je nezaboravan. Obavezno čitanje!', '2025-10-16 09:00:00'),
(5, 13, 4, 'Andrić je genije. Most na Drini je više od knjige - to je istorija jednog naroda ispričana kroz generacije.', '2025-11-03 10:00:00'),
(5, 7, 5, 'Harari je uspeo da 70.000 godina ljudske istorije pretvori u stranicu-prevrtač. Čita se u dahu!', '2025-12-04 14:00:00'),
(6, 3, 5, 'Jednostavna a duboka priča. Mali princ uči nas o ljubavi i prijateljstvu na način koji razumeju i deca i odrasli.', '2025-10-20 11:00:00'),
(6, 5, 4, 'Zastrašujuće proročanski roman. Orvel je napisao ovo 1949. a čini se kao da opisuje savremeni svet.', '2025-11-16 09:30:00'),
(6, 12, 5, 'Derviš i smrt je knjiga koja se ne čita - proživljava se. Selimović je napisao delo za večnost.', '2025-12-15 15:00:00'),
(7, 2, 5, 'Dostojevski na vrhuncu. Raskolnikov je jedan od najkompleksnijih likova u svetskoj književnosti.', '2025-10-25 10:00:00'),
(7, 6, 4, 'Fantastičan roman koji meša realnost i fantaziju. Bulgakov piše sa humorom i dubinom.', '2025-11-27 11:00:00'),
(7, 10, 3, 'Kafka je jedinstven, ali Proces je ponekad previše apstraktan. Ipak, važno delo za razumevanje moderne književnosti.', '2025-12-24 14:00:00'),
(8, 11, 5, 'Hari Poter je zauvek promenio moj odnos prema čitanju. Magičan svet koji osvaja svako srce!', '2025-10-30 09:00:00'),
(8, 1, 4, 'Duga ali vredna svake stranice. Ana Karenjina je slojevit roman sa mnogo životnih lekcija.', '2025-11-25 10:00:00'),
(8, 16, 5, 'Viktor Frankl pruža perspektivu koja menja život. Ova knjiga bi trebalo da bude obavezna lektira.', '2025-12-20 11:00:00'),
(9, 5, 5, 'Najbolji distopijski roman ikada napisan. 1984 je upozorenje koje ne smemo ignorisati.', '2025-11-15 10:00:00'),
(9, 15, 4, 'Odličan uvod u programiranje. Jasno objašnjeno, sa dobrim primerima. Preporučujem za početnike.', '2025-12-05 09:00:00'),
(10, 3, 5, 'Mali princ je knjiga koja raste sa čitaocem. Svaki put kad je ponovo čitam, otkrijem nešto novo.', '2025-11-20 14:00:00'),
(10, 20, 4, 'Alisa u Zemlji čuda je čista radost. Luis Kerol je stvorio svet koji nikada ne dosadi.', '2025-12-10 15:00:00'),
(10, 8, 5, 'Hoking uspeva da kompleksnu fiziku objasni tako da je svako može razumeti. Briljantna knjiga!', '2025-12-30 10:00:00'),
(11, 13, 4, 'Na Drini ćuprija je klasik sa razlogom. Andrić priča priču mosta koji je svedok vekova.', '2025-12-16 11:00:00'),
(11, 4, 5, 'Hemingvej u svom najčistijem obliku. Starac i more je priča o upornosti i dostojanstvu.', '2026-01-04 09:00:00'),
(12, 9, 4, 'Homerova Ilijada je temelj evropske književnosti. Ep koji se još uvek čita sa uživanjem.', '2025-11-30 14:00:00'),
(12, 14, 3, 'Mobi Dik ima sjajne delove, ali je ponekad predugačak. Ipak, Ahab je nezaboravan lik.', '2025-12-25 10:00:00'),
(13, 7, 5, 'Sapijens mi je otvorio oči. Harari piše sa strašću i znanjem. Apsolutno obavezno čitanje!', '2026-01-05 11:00:00'),
(13, 2, 4, 'Zločin i kazna je psihološki triler pre nego što je taj žanr postojao. Dostojevski je veličanstven.', '2026-01-24 14:00:00'),
(14, 1, 5, 'Tolstojevo remek-delo! Ana Karenjina je roman koji definiše rusku književnost. Svaka reč je na mestu.', '2026-01-22 10:00:00'),
(14, 11, 4, 'Hari Poter i Kamen mudrosti - savršen uvod u čarobni svet. Nostalgija u svakom poglavlju.', '2026-01-30 11:00:00');

-- ============================================================
-- Realni podaci - Praćenje napretka čitanja
-- ============================================================
INSERT INTO reading_progress (user_id, book_id, current_page, total_pages, status, started_at, completed_at, notes, last_read_at) VALUES
-- Petar (id=5): čita 2, završio 2, želi 1 - streak 5 dana
(5, 12, 280, 432, 'reading', '2026-02-05 10:00:00', NULL, 'Odličan ritam, završavam ovu nedelju', '2026-02-20 09:00:00'),
(5, 5, 120, 352, 'reading', '2026-02-10 09:30:00', NULL, 'Veliki Brat me podseca na savremeni svet', '2026-02-19 21:00:00'),
(5, 1, 864, 864, 'completed', '2025-10-01 10:00:00', '2025-10-14 09:00:00', 'Fantastično! Obavezno ponovo pročitati', '2025-10-14 09:00:00'),
(5, 7, 480, 480, 'completed', '2025-11-15 09:00:00', '2025-12-02 10:00:00', 'Harari je genije', '2025-12-02 10:00:00'),
(5, 6, 0, 480, 'want_to_read', NULL, NULL, NULL, NULL),

-- Ana (id=6): čita 2, završila 3 - streak 3 dana
(6, 1, 350, 864, 'reading', '2026-02-08 11:00:00', NULL, 'Polako ali sigurno', '2026-02-20 08:30:00'),
(6, 6, 100, 480, 'reading', '2026-02-12 14:00:00', NULL, 'Bulgakov je fascinantan', '2026-02-18 22:00:00'),
(6, 3, 96, 96, 'completed', '2025-10-05 14:00:00', '2025-10-10 20:00:00', 'Preslatka knjiga', '2025-10-10 20:00:00'),
(6, 5, 352, 352, 'completed', '2025-11-01 10:30:00', '2025-11-12 22:00:00', 'Jezivo realna', '2025-11-12 22:00:00'),
(6, 12, 432, 432, 'completed', '2025-12-01 09:00:00', '2025-12-12 21:00:00', 'Selimović je majstor', '2025-12-12 21:00:00'),

-- Stefan (id=7): čita 1, pauzirao 1, završio 2 - streak 1 dan
(7, 13, 200, 368, 'reading', '2026-02-03 10:00:00', NULL, 'Andrić piše prelepo', '2026-02-20 11:00:00'),
(7, 2, 672, 672, 'completed', '2025-10-10 10:00:00', '2025-10-22 23:00:00', 'Psihološki remek-delo', '2025-10-22 23:00:00'),
(7, 6, 480, 480, 'completed', '2025-11-05 14:30:00', '2025-11-24 20:00:00', 'Fantazija i realnost u savršenom skladu', '2025-11-24 20:00:00'),
(7, 10, 150, 272, 'paused', '2025-12-10 09:00:00', NULL, 'Pauziran - previse apstraktno, vratiću se', '2025-12-22 16:00:00'),

-- Milica (id=8): čita 1, završila 2, želi 2 - streak 2 dana
(8, 3, 40, 96, 'reading', '2026-02-10 09:00:00', NULL, 'Čitam sa detetom', '2026-02-20 20:00:00'),
(8, 11, 336, 336, 'completed', '2025-10-15 11:00:00', '2025-10-25 19:00:00', 'Magija!', '2025-10-25 19:00:00'),
(8, 16, 176, 176, 'completed', '2025-12-05 09:30:00', '2025-12-16 22:00:00', 'Knjiga koja menja perspektivu', '2025-12-16 22:00:00'),
(8, 2, 0, 672, 'want_to_read', NULL, NULL, 'Ana mi preporučila', NULL),
(8, 7, 0, 480, 'want_to_read', NULL, NULL, NULL, NULL),

-- Luka (id=9): čita 2, završio 1 - streak 4 dana
(9, 7, 250, 480, 'reading', '2026-02-06 11:30:00', NULL, 'Najbolja naučna knjiga ikad', '2026-02-20 14:00:00'),
(9, 2, 90, 672, 'reading', '2026-02-11 10:00:00', NULL, NULL, '2026-02-19 10:00:00'),
(9, 5, 352, 352, 'completed', '2025-11-01 10:00:00', '2025-11-12 18:00:00', 'Orvel je prorok', '2025-11-12 18:00:00'),

-- Maja (id=10): čita 1, završila 3 - streak 0 (nije čitala danas)
(10, 16, 100, 256, 'reading', '2026-02-07 14:00:00', NULL, 'Andrićeva proza', '2026-02-17 14:00:00'),
(10, 3, 96, 96, 'completed', '2025-11-05 09:00:00', '2025-11-07 21:00:00', 'Divna priča', '2025-11-07 21:00:00'),
(10, 20, 176, 176, 'completed', '2025-11-25 10:30:00', '2025-12-05 20:00:00', 'Kerol je genijalan', '2025-12-05 20:00:00'),
(10, 8, 256, 256, 'completed', '2025-12-15 09:00:00', '2025-12-27 22:00:00', 'Hoking objašnjava svemir jednostavno', '2025-12-27 22:00:00'),

-- Dušan (id=11): čita 2, pauzirao 1
(11, 8, 120, 256, 'reading', '2026-02-09 10:30:00', NULL, 'Odlična nauka', '2026-02-20 10:30:00'),
(11, 18, 200, 400, 'reading', '2026-02-13 09:00:00', NULL, 'Crnjanski piše sa emocijom', '2026-02-19 09:00:00'),
(11, 4, 80, 128, 'paused', '2026-01-15 10:00:00', NULL, 'Vratiću se uskoro', '2026-01-20 10:00:00'),

-- Ivana (id=12): čita 1, završila 2, želi 1
(12, 5, 180, 352, 'reading', '2026-02-04 11:00:00', NULL, 'Strašno ali fascinantno', '2026-02-20 11:00:00'),
(12, 9, 512, 512, 'completed', '2025-11-15 11:00:00', '2025-11-27 20:00:00', 'Ep za sve generacije', '2025-11-27 20:00:00'),
(12, 14, 640, 640, 'completed', '2025-12-10 10:00:00', '2025-12-22 21:00:00', 'Melvil je vizionar', '2025-12-22 21:00:00'),
(12, 3, 0, 96, 'want_to_read', NULL, NULL, 'Moram konačno pročitati', NULL),

-- Marko (id=13): čita 2, završio 2 - streak 6 dana
(13, 14, 150, 640, 'reading', '2026-02-11 14:30:00', NULL, NULL, '2026-02-20 14:30:00'),
(13, 9, 100, 512, 'reading', '2026-02-15 10:00:00', NULL, 'Homer je temelj', '2026-02-20 10:00:00'),
(13, 7, 480, 480, 'completed', '2025-12-20 14:00:00', '2026-01-01 20:00:00', 'Odlična knjiga, preporučujem', '2026-01-01 20:00:00'),
(13, 2, 672, 672, 'completed', '2026-01-10 10:00:00', '2026-01-21 23:00:00', 'Dostojevski ne razočarava', '2026-01-21 23:00:00'),

-- Jovana (id=14): čita 2, završila 1, želi 1
(14, 4, 60, 128, 'reading', '2026-02-12 09:30:00', NULL, 'Hemingvej piše kratko ali snažno', '2026-02-20 09:30:00'),
(14, 20, 90, 176, 'reading', '2026-02-14 11:00:00', NULL, NULL, '2026-02-19 11:00:00'),
(14, 1, 864, 864, 'completed', '2026-01-08 09:00:00', '2026-01-19 22:00:00', 'Tolstoj je zauvek u mom srcu', '2026-01-19 22:00:00'),
(14, 13, 0, 368, 'want_to_read', NULL, NULL, 'Sledeća na listi', NULL);

-- ============================================================
-- Realni podaci - Poruke (chat sa bibliotekarom)
-- ============================================================
INSERT INTO messages (sender_id, receiver_id, subject, message, is_read, parent_id, created_at) VALUES
(5, NULL, 'Dostupnost knjige', 'Poštovani, da li imate u planu nabavku knjige "Braća Karamazovi" od Dostojevskog? Vidim da imate Zločin i kaznu ali ne i ovo remek-delo.', 1, NULL, '2026-01-15 10:00:00'),
(2, 5, NULL, 'Poštovani Petre, hvala na interesovanju! Planiramo nabavku novih knjiga u martu i Braća Karamazovi su na listi. Obavestićemo vas čim knjiga bude dostupna.', 1, 1, '2026-01-15 14:30:00'),
(5, NULL, NULL, 'Odlično, hvala puno! Jedva čekam.', 1, 1, '2026-01-15 15:00:00'),

(6, NULL, 'Produženje roka', 'Zdravo, da li je moguće produžiti rok za vraćanje knjige "Ana Karenjina"? Imam dosta obaveza na fakultetu pa ne stižem da završim.', 0, NULL, '2026-02-16 11:00:00'),

(8, NULL, 'Preporuka za decu', 'Poštovani, tražim preporuku za knjige za decu od 8 godina. Moja ćerka je upravo počela da čita Mali princ i oduševljena je. Šta biste preporučili posle toga?', 1, NULL, '2026-02-10 09:30:00'),
(4, 8, NULL, 'Poštovana Milice, odlična pitanja! Posle Malog princa preporučujemo "Alisu u Zemlji čuda" i "Harija Potera". Oboje su savršeni za tu uzrasnu grupu. Javite se ako vam treba još preporuka!', 1, 5, '2026-02-10 14:00:00'),
(8, NULL, NULL, 'Hvala vam puno! Uzećemo Alisu sledeći put kad dođemo.', 1, 5, '2026-02-10 15:30:00'),

(13, NULL, 'Radno vreme za vikend', 'Zdravo, da li je biblioteka otvorena subotom posle podne? Radim tokom nedelje pa mi je subota jedini dan kad mogu doći.', 0, NULL, '2026-02-17 16:00:00');

-- ============================================================
-- Realni podaci - Notifikacije
-- ============================================================
INSERT INTO notifications (user_id, title, message, type, is_read, created_at) VALUES
(5, 'Knjiga je zadužena', 'Uspešno ste zadužili knjigu "Derviš i smrt". Rok za vraćanje: 19.02.2026.', 'general', 1, '2026-02-05 10:00:00'),
(5, 'Knjiga je zadužena', 'Uspešno ste zadužili knjigu "1984". Rok za vraćanje: 24.02.2026.', 'general', 0, '2026-02-10 09:30:00'),
(6, 'Knjiga je zadužena', 'Uspešno ste zadužili knjigu "Ana Karenjina". Rok za vraćanje: 22.02.2026.', 'general', 1, '2026-02-08 11:00:00'),
(7, 'Kašnjenje sa vraćanjem', 'Knjiga "Na Drini ćuprija" je trebalo da bude vraćena 17.02.2026. Molimo vas da je vratite što pre.', 'reminder', 0, '2026-02-18 08:00:00'),
(8, 'Rezervacija potvrđena', 'Vaša rezervacija za knjigu "Proces" je primljena. Čeka na potvrdu bibliotekara.', 'reservation', 0, '2026-02-17 09:00:00'),
(9, 'Podsetnik', 'Knjiga "Sapijens" ističe za 2 dana (20.02.2026). Molimo vas da je vratite na vreme.', 'reminder', 0, '2026-02-18 08:00:00'),
(12, 'Kašnjenje sa vraćanjem', 'Knjiga "1984" je trebalo da bude vraćena 18.02.2026. Molimo vas da je vratite što pre da izbegnete kaznu.', 'penalty', 0, '2026-02-19 08:00:00'),
(14, 'Nova knjiga', 'U biblioteku je stigla nova knjiga "Braća Karamazovi" od Dostojevskog. Posetite nas!', 'new_book', 0, '2026-02-15 10:00:00'),
(13, 'Knjiga je zadužena', 'Uspešno ste zadužili knjigu "Mobi Dik". Rok za vraćanje: 25.02.2026.', 'general', 1, '2026-02-11 14:30:00'),
(10, 'Podsetnik', 'Knjiga "Gospođica" ističe za 3 dana (21.02.2026). Molimo vas da je vratite na vreme.', 'reminder', 0, '2026-02-18 08:00:00');
