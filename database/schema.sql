

CREATE DATABASE IF NOT EXISTS lebaladna_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lebaladna_db;


CREATE TABLE users (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    role        ENUM('admin','member','analyst') NOT NULL DEFAULT 'member',
    phone       VARCHAR(20),
    avatar      VARCHAR(255) DEFAULT NULL,
    is_active   TINYINT(1) NOT NULL DEFAULT 1,
    last_login  DATETIME DEFAULT NULL,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role  (role)
) ENGINE=InnoDB;


CREATE TABLE password_resets (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id    INT UNSIGNED NOT NULL,
    token      VARCHAR(64) NOT NULL UNIQUE,
    expires_at DATETIME NOT NULL,
    used       TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_token (token)
) ENGINE=InnoDB;


CREATE TABLE surveys (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(255) NOT NULL,
    description TEXT,
    status      ENUM('draft','active','closed','scheduled') NOT NULL DEFAULT 'draft',
    created_by  INT UNSIGNED NOT NULL,
    open_date   DATETIME DEFAULT NULL,
    close_date  DATETIME DEFAULT NULL,
    is_template TINYINT(1) NOT NULL DEFAULT 0,
    template_name VARCHAR(100) DEFAULT NULL,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE RESTRICT,
    INDEX idx_status     (status),
    INDEX idx_created_by (created_by),
    INDEX idx_dates      (open_date, close_date)
) ENGINE=InnoDB;


CREATE TABLE questions (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    survey_id     INT UNSIGNED NOT NULL,
    question_text TEXT NOT NULL,
    type          ENUM('text','paragraph','multiple_choice','checkbox','dropdown','number','date') NOT NULL,
    is_required   TINYINT(1) NOT NULL DEFAULT 0,
    sort_order    INT UNSIGNED NOT NULL DEFAULT 0,
    validation    JSON DEFAULT NULL,   
    options       JSON DEFAULT NULL,  
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (survey_id) REFERENCES surveys(id) ON DELETE CASCADE,
    INDEX idx_survey_order (survey_id, sort_order)
) ENGINE=InnoDB;


CREATE TABLE survey_assignments (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    survey_id  INT UNSIGNED NOT NULL,
    user_id    INT UNSIGNED NOT NULL,
    assigned_by INT UNSIGNED NOT NULL,
    assigned_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (survey_id)   REFERENCES surveys(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id)     REFERENCES users(id)   ON DELETE CASCADE,
    FOREIGN KEY (assigned_by) REFERENCES users(id)   ON DELETE RESTRICT,
    UNIQUE KEY uq_assignment (survey_id, user_id),
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB;


CREATE TABLE responses (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    survey_id    INT UNSIGNED NOT NULL,
    user_id      INT UNSIGNED NOT NULL,
    status       ENUM('draft','submitted') NOT NULL DEFAULT 'draft',
    submitted_at DATETIME DEFAULT NULL,
    started_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (survey_id) REFERENCES surveys(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id)   REFERENCES users(id)   ON DELETE CASCADE,
    UNIQUE KEY uq_response (survey_id, user_id),
    INDEX idx_survey_status (survey_id, status)
) ENGINE=InnoDB;


CREATE TABLE response_answers (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    response_id INT UNSIGNED NOT NULL,
    question_id INT UNSIGNED NOT NULL,
    answer_text TEXT,
    answer_json JSON DEFAULT NULL,  
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (response_id) REFERENCES responses(id)  ON DELETE CASCADE,
    FOREIGN KEY (question_id) REFERENCES questions(id)  ON DELETE CASCADE,
    INDEX idx_response_question (response_id, question_id)
) ENGINE=InnoDB;


CREATE TABLE analytics_reports (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    survey_id   INT UNSIGNED NOT NULL,
    created_by  INT UNSIGNED NOT NULL,
    report_type ENUM('csv','excel','pdf') NOT NULL,
    file_path   VARCHAR(255) NOT NULL,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (survey_id)  REFERENCES surveys(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id)   ON DELETE RESTRICT
) ENGINE=InnoDB;


CREATE TABLE activity_logs (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED DEFAULT NULL,
    action      VARCHAR(100) NOT NULL,
    description TEXT,
    ip_address  VARCHAR(45),
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user_action (user_id, action),
    INDEX idx_created_at  (created_at)
) ENGINE=InnoDB;


CREATE TABLE survey_templates (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    survey_id   INT UNSIGNED NOT NULL,
    name        VARCHAR(150) NOT NULL,
    description TEXT,
    created_by  INT UNSIGNED NOT NULL,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (survey_id)  REFERENCES surveys(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id)   ON DELETE RESTRICT
) ENGINE=InnoDB;


INSERT INTO users (name, email, password, role) VALUES
('Admin User',    'admin@lebaladna.org',   '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Analyst One',   'analyst@lebaladna.org', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'analyst'),
('Ahmed Hassan',  'ahmed@lebaladna.org',   '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member'),
('Sara Mohamed',  'sara@lebaladna.org',    '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member'),
('Omar Khalil',   'omar@lebaladna.org',    '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member');


INSERT INTO surveys (title, description, status, created_by, open_date, close_date) VALUES
('Community Needs Assessment 2025', 'Assess the primary needs of community members in Ismailia region.', 'active', 1, '2025-01-01 00:00:00', '2025-12-31 23:59:59'),
('Health & Wellness Survey',         'Evaluate community health awareness and access to services.',          'active', 1, '2025-02-01 00:00:00', '2025-11-30 23:59:59'),
('Education Feedback Survey',        'Collect feedback on educational programs offered by Lebaladna.',       'closed', 1, '2024-09-01 00:00:00', '2024-12-31 23:59:59'),
('Youth Engagement Survey',          'Understand youth participation and interests in charity activities.',  'draft',  1, NULL, NULL);


INSERT INTO questions (survey_id, question_text, type, is_required, sort_order, options) VALUES
(1, 'What is your age group?', 'multiple_choice', 1, 1, '["Under 18","18-25","26-35","36-50","Over 50"]'),
(1, 'What is your primary need?', 'multiple_choice', 1, 2, '["Food","Healthcare","Education","Employment","Housing"]'),
(1, 'Please describe your situation briefly.', 'paragraph', 0, 3, NULL),
(1, 'How many family members depend on you?', 'number', 1, 4, NULL),
(1, 'Which services have you used? (Select all)', 'checkbox', 0, 5, '["Medical Aid","Food Baskets","School Supplies","Job Training","None"]'),
(1, 'Rate your overall satisfaction (1-10)', 'number', 1, 6, NULL);

INSERT INTO questions (survey_id, question_text, type, is_required, sort_order, options) VALUES
(2, 'Do you have access to regular healthcare?', 'multiple_choice', 1, 1, '["Yes, regularly","Sometimes","Rarely","No access"]'),
(2, 'What health challenges do you face?', 'checkbox', 0, 2, '["Chronic illness","Mental health","Dental issues","Vision problems","None"]'),
(2, 'How often do you visit a doctor?', 'dropdown', 1, 3, '["Never","Once a year","Twice a year","Every few months","Monthly"]'),
(2, 'Additional health concerns?', 'paragraph', 0, 4, NULL);


INSERT INTO survey_assignments (survey_id, user_id, assigned_by) VALUES
(1, 3, 1),(1, 4, 1),(1, 5, 1),
(2, 3, 1),(2, 4, 1),
(3, 3, 1),(3, 4, 1),(3, 5, 1);


INSERT INTO responses (survey_id, user_id, status, submitted_at) VALUES
(1, 3, 'submitted', '2025-03-10 14:22:00'),
(1, 4, 'submitted', '2025-03-12 09:15:00'),
(2, 3, 'submitted', '2025-03-15 11:00:00'),
(3, 3, 'submitted', '2024-10-05 16:30:00'),
(3, 4, 'submitted', '2024-10-07 10:00:00'),
(3, 5, 'submitted', '2024-10-09 13:45:00');


INSERT INTO activity_logs (user_id, action, description, ip_address) VALUES
(1, 'survey_created',  'Created survey: Community Needs Assessment 2025', '127.0.0.1'),
(1, 'user_login',      'Admin logged in',                                  '127.0.0.1'),
(3, 'survey_submitted','Submitted Community Needs Assessment 2025',        '192.168.1.10'),
(2, 'report_exported', 'Exported CSV for Education Feedback Survey',       '192.168.1.5');
