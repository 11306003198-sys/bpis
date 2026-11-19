ALTER TABLE students
    ADD COLUMN completion_year SMALLINT UNSIGNED NULL AFTER no_direct_contact,
    ADD COLUMN house_number VARCHAR(50) NULL AFTER completion_year,
    ADD COLUMN house_unavailable TINYINT(1) NOT NULL DEFAULT 0 AFTER house_number;
