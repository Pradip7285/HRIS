-- Enterprise module tables

CREATE TABLE IF NOT EXISTS company_assets (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    company_id INT UNSIGNED NOT NULL,
    asset_code VARCHAR(50) NOT NULL,
    name VARCHAR(200) NOT NULL,
    category VARCHAR(100),
    brand VARCHAR(100),
    model_number VARCHAR(100),
    serial_number VARCHAR(100),
    purchase_date DATE,
    purchase_cost DECIMAL(12,2),
    current_value DECIMAL(12,2),
    location VARCHAR(200),
    status ENUM('Available','Assigned','Under Repair','Disposed') DEFAULT 'Available',
    notes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS asset_assignments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    asset_id INT UNSIGNED NOT NULL,
    employee_id INT UNSIGNED NOT NULL,
    assigned_date DATE NOT NULL,
    return_date DATE,
    assigned_by INT UNSIGNED,
    condition_out VARCHAR(100),
    condition_in VARCHAR(100),
    notes TEXT,
    status ENUM('Active','Returned') DEFAULT 'Active',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS expense_claims (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    employee_id INT UNSIGNED NOT NULL,
    company_id INT UNSIGNED NOT NULL,
    claim_number VARCHAR(50),
    claim_date DATE NOT NULL,
    title VARCHAR(200) NOT NULL,
    total_amount DECIMAL(12,2) DEFAULT 0,
    status ENUM('Draft','Submitted','Approved','Rejected','Paid') DEFAULT 'Draft',
    approved_by INT UNSIGNED,
    approved_at DATETIME,
    remarks TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS expense_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    claim_id INT UNSIGNED NOT NULL,
    category VARCHAR(100) NOT NULL,
    description VARCHAR(500),
    amount DECIMAL(12,2) NOT NULL,
    receipt_path VARCHAR(500),
    expense_date DATE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS exit_requests (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    employee_id INT UNSIGNED NOT NULL,
    company_id INT UNSIGNED NOT NULL,
    resignation_date DATE NOT NULL,
    last_working_date DATE,
    reason TEXT,
    exit_type ENUM('Resignation','Termination','Retirement','Absconding','Other') DEFAULT 'Resignation',
    status ENUM('Pending','Accepted','Rejected') DEFAULT 'Pending',
    approved_by INT UNSIGNED,
    approved_at DATETIME,
    remarks TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS fnf_settlements (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    employee_id INT UNSIGNED NOT NULL,
    company_id INT UNSIGNED NOT NULL,
    exit_request_id INT UNSIGNED,
    last_working_date DATE,
    settlement_date DATE,
    salary_days INT DEFAULT 0,
    salary_amount DECIMAL(12,2) DEFAULT 0,
    notice_pay DECIMAL(12,2) DEFAULT 0,
    leave_encashment DECIMAL(12,2) DEFAULT 0,
    gratuity DECIMAL(12,2) DEFAULT 0,
    bonus DECIMAL(12,2) DEFAULT 0,
    other_earnings DECIMAL(12,2) DEFAULT 0,
    total_earnings DECIMAL(12,2) DEFAULT 0,
    pf_deduction DECIMAL(12,2) DEFAULT 0,
    tax_deduction DECIMAL(12,2) DEFAULT 0,
    loan_recovery DECIMAL(12,2) DEFAULT 0,
    advance_recovery DECIMAL(12,2) DEFAULT 0,
    other_deductions DECIMAL(12,2) DEFAULT 0,
    total_deductions DECIMAL(12,2) DEFAULT 0,
    net_payable DECIMAL(12,2) DEFAULT 0,
    status ENUM('Draft','Approved','Paid') DEFAULT 'Draft',
    approved_by INT UNSIGNED,
    approved_at DATETIME,
    remarks TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS grievances (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    employee_id INT UNSIGNED NOT NULL,
    company_id INT UNSIGNED NOT NULL,
    grievance_number VARCHAR(50),
    category ENUM('Harassment','Discrimination','Salary','Working Conditions','Management','Other') DEFAULT 'Other',
    subject VARCHAR(300) NOT NULL,
    description TEXT,
    status ENUM('Open','In Review','Resolved','Closed') DEFAULT 'Open',
    priority ENUM('Low','Medium','High','Critical') DEFAULT 'Medium',
    assigned_to INT UNSIGNED,
    resolved_at DATETIME,
    resolution TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS grievance_comments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    grievance_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    comment TEXT NOT NULL,
    is_internal TINYINT(1) DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS onboarding_checklists (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    company_id INT UNSIGNED NOT NULL,
    name VARCHAR(200) NOT NULL,
    type ENUM('Onboarding','Offboarding') DEFAULT 'Onboarding',
    is_active TINYINT(1) DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS onboarding_checklist_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    checklist_id INT UNSIGNED NOT NULL,
    task_name VARCHAR(300) NOT NULL,
    responsible VARCHAR(100),
    due_days INT DEFAULT 1,
    sort_order INT DEFAULT 0
);

CREATE TABLE IF NOT EXISTS employee_checklists (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    employee_id INT UNSIGNED NOT NULL,
    checklist_id INT UNSIGNED,
    type ENUM('Onboarding','Offboarding') DEFAULT 'Onboarding',
    started_at DATE,
    target_date DATE,
    status ENUM('In Progress','Completed','Cancelled') DEFAULT 'In Progress',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS employee_checklist_tasks (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    employee_checklist_id INT UNSIGNED NOT NULL,
    task_name VARCHAR(300) NOT NULL,
    responsible VARCHAR(100),
    due_date DATE,
    completed_at DATETIME,
    status ENUM('Pending','Completed','Skipped') DEFAULT 'Pending',
    notes TEXT
);
