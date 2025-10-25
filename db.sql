-- Care Connect Physiotherapy Database Schema
-- Version: 1.0
-- Created: 2024-01-01

SET FOREIGN_KEY_CHECKS = 0;
DROP DATABASE IF EXISTS care_connect_physio;
CREATE DATABASE care_connect_physio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE care_connect_physio;

-- Table des utilisateurs (physiothérapeutes)
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    professional_license VARCHAR(50) UNIQUE,
    specialization VARCHAR(100),
    phone VARCHAR(20),
    address TEXT,
    city VARCHAR(100),
    postal_code VARCHAR(20),
    country VARCHAR(100) DEFAULT 'France',
    avatar_url VARCHAR(500),
    is_active BOOLEAN DEFAULT TRUE,
    last_login DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_license (professional_license),
    INDEX idx_active (is_active)
);

-- Table des patients
CREATE TABLE patients (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL, -- Thérapeute responsable
    patient_code VARCHAR(50) UNIQUE NOT NULL, -- Code patient unique (ex: PAT-2024-001)
    social_security_number VARCHAR(15) UNIQUE, -- Numéro de sécurité sociale
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    birth_date DATE NOT NULL,
    gender ENUM('male', 'female', 'other') NOT NULL,
    email VARCHAR(255),
    phone VARCHAR(20),
    emergency_contact_name VARCHAR(200),
    emergency_contact_phone VARCHAR(20),
    address TEXT,
    city VARCHAR(100),
    postal_code VARCHAR(20),
    country VARCHAR(100) DEFAULT 'France',
    occupation VARCHAR(200),
    employer VARCHAR(200),
    family_situation ENUM('single', 'married', 'divorced', 'widowed'),
    children_count INT DEFAULT 0,
    referring_doctor VARCHAR(200),
    doctor_contact VARCHAR(500),
    insurance_company VARCHAR(200),
    insurance_number VARCHAR(100),
    has_secondary_insurance BOOLEAN DEFAULT FALSE,
    secondary_insurance_company VARCHAR(200),
    secondary_insurance_number VARCHAR(100),
    medical_history TEXT, -- Antécédents médicaux
    current_medications TEXT, -- Médicaments actuels
    known_allergies TEXT, -- Allergies connues
    lifestyle_habits TEXT, -- Habitudes de vie (sport, tabac, alcool, etc.)
    initial_complaint TEXT, -- Motif de consultation initial
    status ENUM('active', 'inactive', 'completed', 'transferred') DEFAULT 'active',
    avatar_url VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT,
    INDEX idx_patient_code (patient_code),
    INDEX idx_ssn (social_security_number),
    INDEX idx_name (last_name, first_name),
    INDEX idx_status (status),
    INDEX idx_doctor (referring_doctor(100)),
    INDEX idx_created (created_at)
);

-- Table des rendez-vous
CREATE TABLE appointments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT NOT NULL,
    user_id INT NOT NULL, -- Thérapeute
    appointment_code VARCHAR(50) UNIQUE NOT NULL, -- RDV-2024-001
    appointment_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    duration_minutes INT NOT NULL, -- Durée en minutes
    appointment_type ENUM(
        'initial_evaluation', 
        'follow_up', 
        'treatment_session', 
        're_evaluation',
        'emergency',
        'consultation'
    ) NOT NULL,
    specialization ENUM(
        'rhumatologie',
        'neuro_adulte', 
        'neuro_enfant', 
        'cardio_respiratoire',
        'perineale', 
        'autres'
    ) NOT NULL,
    status ENUM('scheduled', 'confirmed', 'in_progress', 'completed', 'cancelled', 'no_show') DEFAULT 'scheduled',
    cancellation_reason TEXT,
    cancellation_date DATETIME,
    notes TEXT, -- Notes pré-consultation
    reminder_sent BOOLEAN DEFAULT FALSE,
    reminder_sent_at DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_appointment_date (appointment_date),
    INDEX idx_status (status),
    INDEX idx_type (appointment_type),
    INDEX idx_specialization (specialization),
    INDEX idx_patient (patient_id),
    INDEX idx_therapist (user_id),
    UNIQUE KEY unique_appointment_slot (user_id, appointment_date, start_time)
);

-- Table des évaluations cliniques
CREATE TABLE clinical_evaluations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT NOT NULL,
    user_id INT NOT NULL,
    evaluation_date DATE NOT NULL,
    evaluation_type ENUM('initial', 'follow_up', 'final') NOT NULL,
    
    -- Anamnèse
    pain_history TEXT,
    pain_location TEXT,
    pain_intensity INT CHECK (pain_intensity >= 0 AND pain_intensity <= 10), -- 0-10 EVA
    pain_duration VARCHAR(100), -- Depuis combien de temps
    aggravating_factors TEXT,
    relieving_factors TEXT,
    functional_limitations TEXT,
    
    -- Examen clinique
    observation TEXT,
    palpation TEXT,
    mobility_percentage INT CHECK (mobility_percentage >= 0 AND mobility_percentage <= 100),
    muscle_strength TEXT,
    sensitivity_evaluation TEXT,
    reflexes TEXT,
    special_tests TEXT,
    
    -- Bilans spécifiques
    motor_assessment_scale VARCHAR(100),
    motor_assessment_result TEXT,
    functional_assessment_scale VARCHAR(100),
    functional_assessment_result TEXT,
    postural_assessment_scale VARCHAR(100),
    postural_assessment_result TEXT,
    sensory_assessment_scale VARCHAR(100),
    sensory_assessment_result TEXT,
    psychological_assessment_scale VARCHAR(100),
    psychological_assessment_result TEXT,
    global_assessment_scale VARCHAR(100),
    global_assessment_result TEXT,
    
    -- Conclusion évaluation
    clinical_impression TEXT,
    priority_problems TEXT,
    recommendations TEXT,
    
    status ENUM('draft', 'completed', 'signed') DEFAULT 'draft',
    signed_at DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_evaluation_date (evaluation_date),
    INDEX idx_patient (patient_id),
    INDEX idx_type (evaluation_type)
);

-- Table des diagnostics
CREATE TABLE diagnoses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT NOT NULL,
    user_id INT NOT NULL,
    evaluation_id INT, -- Lien vers l'évaluation associée
    primary_diagnosis VARCHAR(500) NOT NULL,
    primary_diagnosis_code VARCHAR(50), -- Code CIM-10
    secondary_diagnosis VARCHAR(500),
    secondary_diagnosis_code VARCHAR(50),
    additional_diagnoses TEXT,
    clinical_justification TEXT,
    paraclinical_exams TEXT, -- Examens complémentaires
    medical_prescription TEXT, -- Ordonnance médicale
    referring_doctor VARCHAR(200),
    doctor_contact TEXT,
    diagnostic_date DATE NOT NULL,
    certainty_level ENUM('suspected', 'probable', 'confirmed') DEFAULT 'probable',
    status ENUM('active', 'resolved', 'invalid') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (evaluation_id) REFERENCES clinical_evaluations(id) ON DELETE SET NULL,
    INDEX idx_diagnosis_date (diagnostic_date),
    INDEX idx_primary_diagnosis (primary_diagnosis(200))
);

-- Table des conduites à tenir (CAT)
CREATE TABLE treatment_plans (
    id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT NOT NULL,
    user_id INT NOT NULL,
    diagnosis_id INT,
    plan_name VARCHAR(200) NOT NULL,
    global_objective TEXT NOT NULL,
    planned_sessions_count INT NOT NULL,
    sessions_per_week INT DEFAULT 2,
    start_date DATE NOT NULL,
    expected_end_date DATE,
    actual_end_date DATE,
    therapist_comments TEXT,
    status ENUM('draft', 'active', 'completed', 'cancelled') DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (diagnosis_id) REFERENCES diagnoses(id) ON DELETE SET NULL,
    INDEX idx_start_date (start_date),
    INDEX idx_status (status)
);

-- Table des objectifs de traitement
CREATE TABLE treatment_goals (
    id INT PRIMARY KEY AUTO_INCREMENT,
    treatment_plan_id INT NOT NULL,
    goal_description TEXT NOT NULL,
    specific_treatment TEXT NOT NULL,
    priority_level ENUM('low', 'medium', 'high') DEFAULT 'medium',
    target_date DATE,
    is_achieved BOOLEAN DEFAULT FALSE,
    achieved_date DATE,
    progress_notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (treatment_plan_id) REFERENCES treatment_plans(id) ON DELETE CASCADE,
    INDEX idx_priority (priority_level),
    INDEX idx_achieved (is_achieved)
);

-- Table des séances de traitement
CREATE TABLE treatment_sessions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT NOT NULL,
    user_id INT NOT NULL,
    treatment_plan_id INT,
    appointment_id INT, -- Lien vers le rendez-vous si existant
    session_number INT NOT NULL,
    session_date DATE NOT NULL,
    start_time TIME,
    end_time TIME,
    duration_minutes INT,
    
    -- Évaluation de la séance
    subjective_assessment TEXT, -- Ce que rapporte le patient
    objective_assessment TEXT, -- Ce que constate le thérapeute
    treatments_applied TEXT, -- Techniques et traitements appliqués
    patient_response TEXT, -- Réponse du patient
    difficulties_encountered TEXT,
    
    -- Mesures
    pain_level_before INT CHECK (pain_level_before >= 0 AND pain_level_before <= 10),
    pain_level_after INT CHECK (pain_level_after >= 0 AND pain_level_after <= 10),
    mobility_before INT CHECK (mobility_before >= 0 AND mobility_before <= 100),
    mobility_after INT CHECK (mobility_after >= 0 AND mobility_after <= 100),
    functional_level_before INT CHECK (functional_level_before >= 0 AND functional_level_before <= 100),
    functional_level_after INT CHECK (functional_level_after >= 0 AND functional_level_after <= 100),
    
    -- Objectifs travaillés
    goals_worked_on TEXT,
    goals_achieved TEXT,
    
    -- Planification suivante
    next_session_objectives TEXT,
    home_exercises_prescribed TEXT,
    recommendations TEXT,
    
    session_status ENUM('scheduled', 'completed', 'cancelled', 'no_show') DEFAULT 'scheduled',
    cancellation_reason TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (treatment_plan_id) REFERENCES treatment_plans(id) ON DELETE SET NULL,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE SET NULL,
    INDEX idx_session_date (session_date),
    INDEX idx_patient_session (patient_id, session_number),
    UNIQUE KEY unique_session_number (treatment_plan_id, session_number)
);

-- Table des mesures de progression
CREATE TABLE progress_measurements (
    id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT NOT NULL,
    user_id INT NOT NULL,
    treatment_plan_id INT,
    measurement_date DATE NOT NULL,
    
    -- Mesures objectives
    pain_level INT CHECK (pain_level >= 0 AND pain_level <= 10),
    mobility_level INT CHECK (mobility_level >= 0 AND mobility_level <= 100),
    functional_level INT CHECK (functional_level >= 0 AND functional_level <= 100),
    strength_level INT CHECK (strength_level >= 0 AND strength_level <= 100),
    endurance_level INT CHECK (endurance_level >= 0 AND endurance_level <= 100),
    
    -- Échelles spécifiques
    specific_scale_name VARCHAR(100),
    specific_scale_score DECIMAL(5,2),
    specific_scale_max_score DECIMAL(5,2),
    
    -- Commentaires
    therapist_comments TEXT,
    patient_comments TEXT,
    goals_progress TEXT,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (treatment_plan_id) REFERENCES treatment_plans(id) ON DELETE SET NULL,
    INDEX idx_measurement_date (measurement_date),
    INDEX idx_patient_progress (patient_id, measurement_date)
);

-- Table des bilans finaux
CREATE TABLE final_assessments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT NOT NULL,
    user_id INT NOT NULL,
    treatment_plan_id INT NOT NULL,
    assessment_date DATE NOT NULL,
    
    -- Comparaison avec bilan initial
    initial_comparison TEXT,
    scale_comparison TEXT,
    
    -- Résultats
    global_result ENUM('improvement', 'stable', 'worsening') NOT NULL,
    improvement_percentage INT CHECK (improvement_percentage >= 0 AND improvement_percentage <= 100),
    therapeutic_conclusion TEXT,
    recommendations TEXT,
    
    -- Suite à donner
    continuation_recommended BOOLEAN,
    continuation_type ENUM('home', 'center', 'teleconsultation'),
    patient_preferences TEXT,
    follow_up_date DATE,
    follow_up_responsible VARCHAR(200),
    
    -- Signature
    therapist_signature VARCHAR(500),
    signature_date DATETIME,
    
    status ENUM('draft', 'completed', 'signed') DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (treatment_plan_id) REFERENCES treatment_plans(id) ON DELETE CASCADE,
    INDEX idx_assessment_date (assessment_date)
);

-- Table des documents médicaux
CREATE TABLE medical_documents (
    id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT NOT NULL,
    user_id INT NOT NULL,
    document_type ENUM(
        'prescription',
        'medical_report',
        'radiology',
        'mri',
        'scanner',
        'ultrasound',
        'lab_results',
        'other'
    ) NOT NULL,
    document_name VARCHAR(255) NOT NULL,
    file_name VARCHAR(500) NOT NULL,
    file_path VARCHAR(1000) NOT NULL,
    file_size INT, -- Taille en octets
    file_type VARCHAR(100),
    description TEXT,
    upload_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    is_confidential BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_document_type (document_type),
    INDEX idx_upload_date (upload_date)
);

-- Table des factures
CREATE TABLE invoices (
    id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT NOT NULL,
    user_id INT NOT NULL,
    invoice_number VARCHAR(50) UNIQUE NOT NULL, -- FAC-2024-001
    invoice_date DATE NOT NULL,
    due_date DATE NOT NULL,
    
    -- Informations de facturation
    patient_name VARCHAR(200) NOT NULL,
    patient_address TEXT,
    patient_insurance VARCHAR(200),
    patient_ssn VARCHAR(15),
    
    -- Détails des prestations
    services_description TEXT NOT NULL,
    sessions_count INT DEFAULT 1,
    unit_price DECIMAL(10,2) NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    tax_rate DECIMAL(5,2) DEFAULT 0,
    tax_amount DECIMAL(10,2) DEFAULT 0,
    total_with_tax DECIMAL(10,2) NOT NULL,
    
    -- Paiement
    amount_paid DECIMAL(10,2) DEFAULT 0,
    payment_date DATETIME,
    payment_method ENUM('cash', 'check', 'credit_card', 'transfer', 'insurance') DEFAULT 'cash',
    payment_reference VARCHAR(200),
    
    -- Statut
    status ENUM('draft', 'sent', 'paid', 'overdue', 'cancelled') DEFAULT 'draft',
    sent_date DATETIME,
    cancellation_reason TEXT,
    
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_invoice_date (invoice_date),
    INDEX idx_status (status),
    INDEX idx_patient_invoice (patient_id, invoice_date)
);

-- Table des lignes de facture
CREATE TABLE invoice_lines (
    id INT PRIMARY KEY AUTO_INCREMENT,
    invoice_id INT NOT NULL,
    line_description VARCHAR(500) NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    unit_price DECIMAL(10,2) NOT NULL,
    total_line DECIMAL(10,2) NOT NULL,
    session_date DATE,
    treatment_type VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (invoice_id) REFERENCES invoices(id) ON DELETE CASCADE,
    INDEX idx_invoice (invoice_id)
);

-- Table des disponibilités des thérapeutes
CREATE TABLE therapist_availability (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    day_of_week ENUM('monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday') NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    is_available BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_availability (user_id, day_of_week, start_time)
);

-- Table des jours fériés et congés
CREATE TABLE holidays (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    holiday_date DATE NOT NULL,
    description VARCHAR(200) NOT NULL,
    is_recurring BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_holiday_date (holiday_date)
);

-- Table des notes et rappels
CREATE TABLE notes_reminders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    patient_id INT,
    title VARCHAR(200) NOT NULL,
    content TEXT,
    note_type ENUM('reminder', 'clinical_note', 'administrative', 'follow_up') DEFAULT 'reminder',
    due_date DATETIME,
    is_completed BOOLEAN DEFAULT FALSE,
    completed_date DATETIME,
    priority ENUM('low', 'medium', 'high') DEFAULT 'medium',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE SET NULL,
    INDEX idx_due_date (due_date),
    INDEX idx_completed (is_completed),
    INDEX idx_priority (priority)
);

-- Table des logs d'activité
CREATE TABLE activity_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    patient_id INT,
    action_type VARCHAR(100) NOT NULL,
    action_description TEXT NOT NULL,
    table_affected VARCHAR(100),
    record_id INT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE SET NULL,
    INDEX idx_action_type (action_type),
    INDEX idx_created_at (created_at)
);

-- Table de configuration
CREATE TABLE system_settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    setting_type ENUM('string', 'integer', 'boolean', 'json') DEFAULT 'string',
    description TEXT,
    is_public BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_setting_key (setting_key)
);

-- Insertion des données de base

-- Insertion d'un utilisateur admin
INSERT INTO users (email, password_hash, first_name, last_name, professional_license, specialization, phone, address, city, postal_code, country) 
VALUES 
('dr.dubois@careconnect.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Marie', 'Dubois', 'LK123456789', 'Rhumatologie', '+33123456789', '123 Avenue des Champs Élysées', 'Paris', '75008', 'France');

-- Insertion des paramètres système
INSERT INTO system_settings (setting_key, setting_value, setting_type, description, is_public) VALUES
('clinic_name', 'Care Connect Physiotherapy', 'string', 'Nom du cabinet', TRUE),
('clinic_address', '123 Avenue des Champs Élysées, 75008 Paris', 'string', 'Adresse du cabinet', TRUE),
('clinic_phone', '+33123456789', 'string', 'Téléphone du cabinet', TRUE),
('clinic_email', 'contact@careconnect.fr', 'string', 'Email du cabinet', TRUE),
('invoice_prefix', 'FAC-', 'string', 'Préfixe des numéros de facture', FALSE),
('patient_code_prefix', 'PAT-', 'string', 'Préfixe des codes patients', FALSE),
('appointment_duration', '45', 'integer', 'Durée par défaut des rendez-vous en minutes', FALSE),
('default_tax_rate', '20.00', 'string', 'Taux de TVA par défaut', FALSE),
('session_price', '45.00', 'string', 'Prix par séance par défaut', FALSE);

-- Insertion des disponibilités par défaut
INSERT INTO therapist_availability (user_id, day_of_week, start_time, end_time) VALUES
(1, 'monday', '08:00:00', '12:00:00'),
(1, 'monday', '14:00:00', '18:00:00'),
(1, 'tuesday', '08:00:00', '12:00:00'),
(1, 'tuesday', '14:00:00', '18:00:00'),
(1, 'wednesday', '08:00:00', '12:00:00'),
(1, 'wednesday', '14:00:00', '18:00:00'),
(1, 'thursday', '08:00:00', '12:00:00'),
(1, 'thursday', '14:00:00', '18:00:00'),
(1, 'friday', '08:00:00', '12:00:00'),
(1, 'friday', '14:00:00', '17:00:00');

-- Insertion des jours fériés 2024
INSERT INTO holidays (user_id, holiday_date, description, is_recurring) VALUES
(1, '2024-01-01', 'Nouvel An', TRUE),
(1, '2024-04-01', 'Lundi de Pâques', FALSE),
(1, '2024-05-01', 'Fête du Travail', TRUE),
(1, '2024-05-08', 'Victoire 1945', TRUE),
(1, '2024-05-09', 'Ascension', FALSE),
(1, '2024-05-20', 'Lundi de Pentecôte', FALSE),
(1, '2024-07-14', 'Fête Nationale', TRUE),
(1, '2024-08-15', 'Assomption', TRUE),
(1, '2024-11-01', 'Toussaint', TRUE),
(1, '2024-11-11', 'Armistice 1918', TRUE),
(1, '2024-12-25', 'Noël', TRUE);

SET FOREIGN_KEY_CHECKS = 1;