-- CN5006 · Α' μέρος. Εισαγωγή σε κενή βάση MySQL 8.0.16+ / MariaDB 10.4+.
-- Επιλέξτε πρώτα τη βάση της εφαρμογής στο phpMyAdmin ή στον SQL client.
SET NAMES utf8mb4;

CREATE TABLE roles (
    id TINYINT UNSIGNED PRIMARY KEY,
    name VARCHAR(20) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO roles (id, name) VALUES (1, 'member'), (2, 'librarian');

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(32) NOT NULL UNIQUE,
    email VARCHAR(254) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role_id TINYINT UNSIGNED NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_user_role FOREIGN KEY (role_id) REFERENCES roles (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Δύο αντίτυπα του ίδιου τίτλου μπορούν να έχουν το ίδιο ISBN.
CREATE TABLE books (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    inventory_code VARCHAR(32) NOT NULL UNIQUE,
    title VARCHAR(200) NOT NULL,
    author VARCHAR(160) NOT NULL,
    isbn VARCHAR(17),
    INDEX idx_books_title (title)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE reservations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    book_id INT UNSIGNED NOT NULL,
    reserved_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    closed_at DATETIME NULL,
    -- Η ίδια θέση μένει δεσμευμένη από την κράτηση ως την επιστροφή.
    active_book_id INT UNSIGNED GENERATED ALWAYS AS
        (CASE WHEN closed_at IS NULL THEN book_id ELSE NULL END) STORED,
    UNIQUE KEY uq_active_book (active_book_id),
    CONSTRAINT fk_reservation_user FOREIGN KEY (user_id) REFERENCES users (id),
    CONSTRAINT fk_reservation_book FOREIGN KEY (book_id) REFERENCES books (id),
    CONSTRAINT chk_reservation_dates CHECK (closed_at IS NULL OR closed_at >= reserved_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Μέλος και αντίτυπο προκύπτουν από την κράτηση. Το closed_at της κράτησης
-- δηλώνει ακύρωση αν δεν εκδόθηκε δάνειο, αλλιώς ημερομηνία επιστροφής.
CREATE TABLE loans (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    reservation_id INT UNSIGNED NOT NULL UNIQUE,
    issued_by INT UNSIGNED NOT NULL,
    loaned_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    due_at DATETIME NOT NULL,
    CONSTRAINT fk_loan_reservation FOREIGN KEY (reservation_id) REFERENCES reservations (id),
    CONSTRAINT fk_loan_librarian FOREIGN KEY (issued_by) REFERENCES users (id),
    CONSTRAINT chk_loan_dates CHECK (due_at >= loaned_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DELIMITER //
-- Η κράτηση ανήκει σε μέλος, ακόμη και αν διορθωθεί αργότερα ο χρήστης της.
CREATE TRIGGER check_reservation_before_insert BEFORE INSERT ON reservations
FOR EACH ROW
BEGIN
    IF (SELECT role_id FROM users WHERE id = NEW.user_id LOCK IN SHARE MODE) <> 1 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Only a member can hold a reservation';
    END IF;
END//

CREATE TRIGGER check_reservation_before_update BEFORE UPDATE ON reservations
FOR EACH ROW
BEGIN
    DECLARE issue_date DATETIME;

    IF NEW.user_id <> OLD.user_id THEN
        IF (SELECT role_id FROM users WHERE id = NEW.user_id LOCK IN SHARE MODE) <> 1 THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Only a member can hold a reservation';
        END IF;
    END IF;

    IF NEW.reserved_at <> OLD.reserved_at OR NOT (NEW.closed_at <=> OLD.closed_at) THEN
        SET issue_date = (SELECT loaned_at FROM loans WHERE reservation_id = OLD.id FOR UPDATE);
        IF NEW.closed_at < issue_date THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Return cannot precede the loan';
        END IF;
        IF NEW.reserved_at > issue_date THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Reservation cannot start after the loan';
        END IF;
    END IF;
END//

-- Αλλαγή ρόλου δεν επιτρέπεται αν αφήνει κρατήσεις στο όνομα μη μέλους.
CREATE TRIGGER check_reservation_role_before_update BEFORE UPDATE ON users
FOR EACH ROW
BEGIN
    IF OLD.role_id = 1 AND NEW.role_id <> 1 THEN
        IF EXISTS (SELECT 1 FROM reservations WHERE user_id = OLD.id LOCK IN SHARE MODE) THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'A user with reservations must remain a member';
        END IF;
    END IF;
END//

CREATE TRIGGER check_loan_before_insert BEFORE INSERT ON loans
FOR EACH ROW
BEGIN
    DECLARE start_date DATETIME;
    DECLARE end_date DATETIME;
    SELECT reserved_at, closed_at INTO start_date, end_date FROM reservations
        WHERE id = NEW.reservation_id FOR UPDATE;
    IF end_date IS NOT NULL OR NEW.loaned_at < start_date THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Loan needs a current reservation';
    END IF;
    IF (SELECT role_id FROM users WHERE id = NEW.issued_by LOCK IN SHARE MODE) <> 2 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Only a librarian can issue a loan';
    END IF;
END//

-- Επιτρέπονται διορθώσεις και σε παλιό δανεισμό, μέσα στα χρονικά όρια της κράτησης.
CREATE TRIGGER check_loan_before_update BEFORE UPDATE ON loans
FOR EACH ROW
BEGIN
    DECLARE start_date DATETIME;
    DECLARE end_date DATETIME;

    IF NEW.reservation_id <> OLD.reservation_id OR NEW.loaned_at <> OLD.loaned_at THEN
        SELECT reserved_at, closed_at INTO start_date, end_date FROM reservations
            WHERE id = NEW.reservation_id FOR UPDATE;
        IF NEW.loaned_at < start_date OR (NEW.reservation_id <> OLD.reservation_id AND end_date IS NOT NULL) THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Loan needs a current reservation';
        END IF;
        IF NEW.loaned_at > end_date THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Return cannot precede the loan';
        END IF;
    END IF;

    IF NEW.issued_by <> OLD.issued_by THEN
        IF (SELECT role_id FROM users WHERE id = NEW.issued_by LOCK IN SHARE MODE) <> 2 THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Only a librarian can issue a loan';
        END IF;
    END IF;
END//
DELIMITER ;

-- Η διαθεσιμότητα υπολογίζεται και δεν χρειάζεται δεύτερη ενημέρωση στο books.
CREATE VIEW available_books AS
    SELECT b.id, b.inventory_code, b.title, b.author, b.isbn
    FROM books AS b
    WHERE NOT EXISTS (
        SELECT 1 FROM reservations AS r WHERE r.active_book_id = b.id
    );
