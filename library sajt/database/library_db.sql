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

-- Članovi biblioteke (lozinka za sve: password)
INSERT INTO users (email, password, first_name, last_name, phone, address, role, is_active) VALUES
('petar.markovic@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Petar', 'Marković', '+381 60 123 4567', 'Knez Mihailova 15, Beograd', 'user', 1),
('ana.nikolic@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Ana', 'Nikolić', '+381 61 234 5678', 'Bulevar Oslobođenja 42, Novi Sad', 'user', 1),
('stefan.djordjevic@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Stefan', 'Đorđević', '+381 62 345 6789', 'Cara Dušana 8, Niš', 'user', 1),
('milica.stojanovic@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Milica', 'Stojanović', '+381 63 456 7890', 'Kralja Petra 23, Kragujevac', 'user', 1),
('luka.ilic@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Luka', 'Ilić', '+381 64 567 8901', 'Jovana Cvijića 5, Beograd', 'user', 1),
('maja.pavlovic@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Maja', 'Pavlović', '+381 65 678 9012', 'Vojvode Stepe 77, Beograd', 'user', 1),
('dusan.milosevic@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Dušan', 'Milošević', '+381 66 789 0123', 'Maksima Gorkog 12, Novi Sad', 'user', 1),
('ivana.savic@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Ivana', 'Savić', '+381 60 890 1234', 'Nemanjina 3, Čačak', 'user', 1);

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

('Gospođica', 'Ivo Andrić', '9788610011883', 'Roman o škrtoj i usamljenoj ženi Rajki Radaković, prikazan kroz duboku psihološku analizu.', 1, 'Laguna', 1945, 256, 'Srpski', NULL, 3, 3),

('Seobe', 'Miloš Crnjanski', '9788610005113', 'Ep o seobama srpskog naroda u 18. veku, jedno od najvažnijih dela srpske književnosti.', 1, 'Laguna', 1929, 400, 'Srpski', NULL, 4, 4),

('Prokleta avlija', 'Ivo Andrić', '9788610011890', 'Priča u priči o zatvoru u Carigradu gde se susreću različite sudbine i kulture.', 1, 'Laguna', 1954, 128, 'Srpski', NULL, 3, 3),

('Alisa u Zemlji čuda', 'Luis Kerol', '9788610002102', 'Fantastična priča o devojčici Alisi koja upada u čudesan svet pun neobičnih bića i apsurdnih situacija.', 8, 'Vulkan izdavaštvo', 1865, 176, 'Srpski', 'https://books.google.com/books/content?id=Y7sOAAAAIAAJ&printsec=frontcover&img=1&zoom=1&source=gbs_api', 4, 4);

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
