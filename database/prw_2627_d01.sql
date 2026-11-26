DROP DATABASE IF EXISTS prw_2627_d01;
CREATE DATABASE prw_2627_d01
    DEFAULT CHARACTER SET utf8mb4
    DEFAULT COLLATE utf8mb4_unicode_ci;
USE prw_2627_d01;

CREATE TABLE patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    national_registry_number VARCHAR(255) NOT NULL,
    last_name VARCHAR(255) NOT NULL,
    first_name VARCHAR(255) NOT NULL,
    birth_date DATE NOT NULL,
    death_date DATE NULL,
    is_allergic BOOLEAN NOT NULL,
    picture_path VARCHAR(255) NULL,
    CONSTRAINT uq_patients_niss UNIQUE (national_registry_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE drugs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    active_ingredient VARCHAR(255) NOT NULL,
    is_allergenic BOOLEAN NOT NULL,
    dose_per_administration INT NOT NULL,
    dose_per_day INT NOT NULL,
    CONSTRAINT chk_drugs_dose_per_administration CHECK (dose_per_administration > 0),
    CONSTRAINT chk_drugs_dose_per_day CHECK (dose_per_day > 0),
    CONSTRAINT chk_drugs_dose_multiple CHECK (
        dose_per_day % dose_per_administration = 0
        AND dose_per_day / dose_per_administration IN (1, 2, 3)
    )
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    head_physician INT NOT NULL,
    head_nurse INT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE rooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    number INT NOT NULL,
    service_id INT NOT NULL,
    CONSTRAINT fk_rooms_service FOREIGN KEY (service_id) REFERENCES services(id),
    CONSTRAINT uq_rooms_number UNIQUE (number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE beds (
    id INT AUTO_INCREMENT PRIMARY KEY,
    position INT NOT NULL,
    room_id INT NOT NULL,
    CONSTRAINT fk_beds_room FOREIGN KEY (room_id) REFERENCES rooms(id),
    CONSTRAINT chk_beds_position CHECK (position IN (1, 2)),
    CONSTRAINT uq_beds_room_position UNIQUE (room_id, position)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    last_name VARCHAR(255) NOT NULL,
    first_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,
    birth_date DATE NOT NULL,
    is_active BOOLEAN NOT NULL,
    role ENUM('PHYSICIAN', 'NURSE', 'ADMIN') NOT NULL,
    service_id INT NULL,
    picture_path VARCHAR(255) NULL,
    CONSTRAINT uq_employees_email UNIQUE (email),
    CONSTRAINT fk_employees_service FOREIGN KEY (service_id) REFERENCES services(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE stays (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admission_date DATE NOT NULL,
    planned_discharge_date DATE NOT NULL,
    actual_discharge_date DATE NULL,
    patient_id INT NOT NULL,
    service_id INT NOT NULL,
    bed_id INT NULL,
    CONSTRAINT fk_stays_patient FOREIGN KEY (patient_id) REFERENCES patients(id),
    CONSTRAINT fk_stays_service FOREIGN KEY (service_id) REFERENCES services(id),
    CONSTRAINT fk_stays_bed FOREIGN KEY (bed_id) REFERENCES beds(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE prescriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    stay_id INT NOT NULL,
    nurse_id INT NULL,
    physician_id INT NOT NULL,
    start_date DATE NOT NULL,
    is_validated BOOLEAN NULL,
    CONSTRAINT fk_prescriptions_stay FOREIGN KEY (stay_id) REFERENCES stays(id),
    CONSTRAINT fk_prescriptions_nurse FOREIGN KEY (nurse_id) REFERENCES employees(id),
    CONSTRAINT fk_prescriptions_physician FOREIGN KEY (physician_id) REFERENCES employees(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE drug_prescriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    drug_id INT NOT NULL,
    prescription_id INT NOT NULL,
    end_date DATE NOT NULL,
    CONSTRAINT uq_drug_prescriptions UNIQUE (drug_id, prescription_id),
    CONSTRAINT fk_drug_prescriptions_drug FOREIGN KEY (drug_id) REFERENCES drugs(id),
    CONSTRAINT fk_drug_prescriptions_prescription FOREIGN KEY (prescription_id) REFERENCES prescriptions(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE drug_administrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    drug_id INT NOT NULL,
    employee_id INT NULL,
    administered_at DATETIME NOT NULL,
    prescription_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    memo TEXT NULL,
    CONSTRAINT uq_drug_administrations UNIQUE (prescription_id, drug_id, administered_at),
    CONSTRAINT fk_drug_administrations_drug FOREIGN KEY (drug_id) REFERENCES drugs(id),
    CONSTRAINT fk_drug_administrations_employee FOREIGN KEY (employee_id) REFERENCES employees(id),
    CONSTRAINT fk_drug_administrations_prescription FOREIGN KEY (prescription_id) REFERENCES prescriptions(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE services
    ADD CONSTRAINT fk_services_head_physician FOREIGN KEY (head_physician) REFERENCES employees(id),
    ADD CONSTRAINT fk_services_head_nurse FOREIGN KEY (head_nurse) REFERENCES employees(id);

-- Singleton: AppTime current datetime (seed value must match config app_time_base)
CREATE TABLE simulated_time (
    id TINYINT PRIMARY KEY,
    `now` DATETIME NOT NULL,
    CONSTRAINT chk_simulated_time_singleton CHECK (id = 1)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO simulated_time (id, `now`) VALUES (1, '2026-11-15 06:30:00');
