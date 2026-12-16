-- sql/schema_sqlite.sql — SQLite version of schema
CREATE TABLE IF NOT EXISTS rental_forms (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    reference_no VARCHAR(20) UNIQUE NOT NULL,
    vehicle_type TEXT NOT NULL CHECK(vehicle_type IN ('Bas','Lori')),
    registration_number VARCHAR(20),
    applicant_name VARCHAR(150) NOT NULL,
    position VARCHAR(100),
    department VARCHAR(150),
    programme VARCHAR(255),
    applicant_id VARCHAR(30) NOT NULL,
    contact_phone VARCHAR(20) NOT NULL,
    rental_date DATE NOT NULL,
    rental_end_date DATE,
    time_from TIME NOT NULL,
    time_until TIME NOT NULL,
    waiting_place VARCHAR(255) NOT NULL,
    departure_time TIME NOT NULL,
    return_time TIME NOT NULL,
    destination TEXT NOT NULL,
    actual_km INTEGER,
    actual_hours REAL,
    current_diesel_price REAL,
    current_petrol_price REAL,
    rental_cost REAL,
    fuel_cost REAL,
    maintenance_cost REAL,
    grand_total REAL,
    applicant_signature_date DATE,
    applicant_notes TEXT,
    officer_signature_date DATE,
    officer_remarks TEXT,
    approval_status TEXT NOT NULL DEFAULT 'Pending' CHECK(approval_status IN ('Pending','Approved','Rejected')),
    driver_1_name VARCHAR(150),
    driver_2_name VARCHAR(150),
    submitted_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    ip_address VARCHAR(45)
);

CREATE INDEX IF NOT EXISTS idx_reference ON rental_forms(reference_no);
CREATE INDEX IF NOT EXISTS idx_applicant_id ON rental_forms(applicant_id);
CREATE INDEX IF NOT EXISTS idx_rental_date ON rental_forms(rental_date);
CREATE INDEX IF NOT EXISTS idx_approval_status ON rental_forms(approval_status);

CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    staff_id VARCHAR(30) UNIQUE NOT NULL,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150),
    role TEXT NOT NULL DEFAULT 'Applicant' CHECK(role IN ('Applicant','Officer','Driver','Admin')),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
