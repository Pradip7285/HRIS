-- ============================================================
-- MMPL HRIS - Initial Seed Data
-- ============================================================

USE mmpl_hris;

-- Company
INSERT INTO `companies` (`id`, `name`, `short_name`, `address`, `city`, `state`, `country`, `phone`, `email`, `website`, `pan_no`, `financial_year_start`, `is_active`) VALUES
(1, 'MMPL Mining Pvt. Ltd.', 'MMPL', 'Industrial Area, Phase-II, Sector 12', 'Kolkata', 'West Bengal', 'India', '+91-33-22334455', 'hr@mmplmining.com', 'www.mmplmining.com', 'AABCM1234A', 4, 1);

-- Branches
INSERT INTO `branches` (`company_id`, `name`, `code`, `address`, `city`, `state`, `is_head_office`, `is_active`) VALUES
(1, 'Head Office - Kolkata', 'KOL-HO', 'Industrial Area, Phase-II', 'Kolkata', 'West Bengal', 1, 1),
(1, 'Mine Site - Jharkhand', 'JHK-SITE', 'Mining Zone, Dhanbad', 'Dhanbad', 'Jharkhand', 0, 1),
(1, 'Mine Site - Odisha', 'ODS-SITE', 'Mining Zone, Keonjhar', 'Keonjhar', 'Odisha', 0, 1),
(1, 'Regional Office - Delhi', 'DEL-RO', 'Connaught Place', 'New Delhi', 'Delhi', 0, 1);

-- Departments
INSERT INTO `departments` (`company_id`, `name`, `code`, `is_active`) VALUES
(1, 'Human Resources', 'HR', 1),
(1, 'Finance & Accounts', 'FIN', 1),
(1, 'Mining Operations', 'OPS', 1),
(1, 'Safety & Environment', 'SHE', 1),
(1, 'Engineering & Maintenance', 'ENG', 1),
(1, 'Geology & Survey', 'GEO', 1),
(1, 'Administration', 'ADMIN', 1),
(1, 'Information Technology', 'IT', 1),
(1, 'Logistics & Supply Chain', 'LOG', 1),
(1, 'Legal & Compliance', 'LEGAL', 1);

-- Designations
INSERT INTO `designations` (`company_id`, `department_id`, `name`, `code`, `is_active`) VALUES
(1, 1, 'HR Director', 'HR-DIR', 1),
(1, 1, 'HR Manager', 'HR-MGR', 1),
(1, 1, 'HR Executive', 'HR-EXE', 1),
(1, 1, 'Recruiter', 'HR-REC', 1),
(1, 2, 'Chief Financial Officer', 'FIN-CFO', 1),
(1, 2, 'Finance Manager', 'FIN-MGR', 1),
(1, 2, 'Accountant', 'FIN-ACC', 1),
(1, 3, 'General Manager - Operations', 'OPS-GM', 1),
(1, 3, 'Mine Manager', 'OPS-MM', 1),
(1, 3, 'Mining Engineer', 'OPS-ME', 1),
(1, 3, 'Mine Foreman', 'OPS-MF', 1),
(1, 3, 'Mine Worker', 'OPS-MW', 1),
(1, 4, 'Safety Officer', 'SHE-SO', 1),
(1, 4, 'Environment Officer', 'SHE-EO', 1),
(1, 5, 'Chief Engineer', 'ENG-CE', 1),
(1, 5, 'Maintenance Engineer', 'ENG-ME', 1),
(1, 5, 'Electrician', 'ENG-EL', 1),
(1, 6, 'Chief Geologist', 'GEO-CG', 1),
(1, 6, 'Geologist', 'GEO-GL', 1),
(1, 7, 'Administration Manager', 'ADMIN-MGR', 1),
(1, 8, 'IT Manager', 'IT-MGR', 1),
(1, 8, 'System Administrator', 'IT-SA', 1),
(1, 9, 'Logistics Manager', 'LOG-MGR', 1),
(1, 10, 'Legal Manager', 'LEGAL-MGR', 1);

-- Grades
INSERT INTO `grades` (`company_id`, `name`, `code`, `min_salary`, `max_salary`, `is_active`) VALUES
(1, 'Grade A - Executive', 'GR-A', 150000, 500000, 1),
(1, 'Grade B - Senior Management', 'GR-B', 80000, 149999, 1),
(1, 'Grade C - Middle Management', 'GR-C', 50000, 79999, 1),
(1, 'Grade D - Junior Management', 'GR-D', 30000, 49999, 1),
(1, 'Grade E - Staff', 'GR-E', 20000, 29999, 1),
(1, 'Grade F - Workmen', 'GR-F', 10000, 19999, 1),
(1, 'Grade G - Contract', 'GR-G', 8000, 9999, 1);

-- Employment Types
INSERT INTO `employment_types` (`name`, `code`, `is_active`) VALUES
('Permanent', 'PERM', 1),
('Contract', 'CONT', 1),
('Probationary', 'PROB', 1),
('Part-Time', 'PT', 1),
('Apprentice', 'APP', 1),
('Trainee', 'TRN', 1);

-- Document Types
INSERT INTO `document_types` (`name`, `is_mandatory`, `is_active`) VALUES
('Aadhar Card', 1, 1),
('PAN Card', 1, 1),
('Passport', 0, 1),
('Driving License', 0, 1),
('Educational Certificate', 1, 1),
('Experience Certificate', 0, 1),
('Offer Letter', 1, 1),
('Medical Fitness Certificate', 1, 1),
('Caste Certificate', 0, 1),
('Bank Passbook', 1, 1);

-- Roles
INSERT INTO `roles` (`name`, `slug`, `description`, `is_system`, `is_active`) VALUES
('Super Administrator', 'super-admin', 'Full access to all modules', 1, 1),
('HR Manager', 'hr-manager', 'HR operations management', 0, 1),
('HR Executive', 'hr-executive', 'Day-to-day HR operations', 0, 1),
('Finance Manager', 'finance-manager', 'Payroll and finance', 0, 1),
('Department Manager', 'dept-manager', 'Department-level management', 0, 1),
('Employee', 'employee', 'Self-service access only', 0, 1),
('Recruiter', 'recruiter', 'Recruitment module access', 0, 1);

-- Permissions (key ones)
INSERT INTO `permissions` (`module`, `action`, `name`, `slug`) VALUES
('employee', 'view', 'View Employees', 'employee.view'),
('employee', 'create', 'Create Employee', 'employee.create'),
('employee', 'edit', 'Edit Employee', 'employee.edit'),
('employee', 'delete', 'Delete Employee', 'employee.delete'),
('attendance', 'view', 'View Attendance', 'attendance.view'),
('attendance', 'mark', 'Mark Attendance', 'attendance.mark'),
('leave', 'view', 'View Leave Requests', 'leave.view'),
('leave', 'approve', 'Approve/Reject Leave', 'leave.approve'),
('leave', 'apply', 'Apply for Leave', 'leave.apply'),
('payroll', 'view', 'View Payroll', 'payroll.view'),
('payroll', 'process', 'Process Payroll', 'payroll.process'),
('recruitment', 'view', 'View Recruitment', 'recruitment.view'),
('recruitment', 'manage', 'Manage Recruitment', 'recruitment.manage'),
('performance', 'view', 'View Performance', 'performance.view'),
('performance', 'review', 'Conduct Reviews', 'performance.review'),
('training', 'view', 'View Training', 'training.view'),
('reports', 'view', 'View Reports', 'reports.view'),
('admin', 'view', 'View Administration', 'admin.view'),
('admin', 'manage', 'Manage Administration', 'admin.manage');

-- Assign all permissions to Super Admin role
INSERT INTO `role_permissions` (`role_id`, `permission_id`)
SELECT 1, id FROM `permissions`;

-- HR Manager permissions
INSERT INTO `role_permissions` (`role_id`, `permission_id`)
SELECT 2, id FROM `permissions` WHERE `module` IN ('employee','attendance','leave','payroll','recruitment','performance','training','reports');

-- Super Admin user
INSERT INTO `users` (`id`, `company_id`, `username`, `email`, `password`, `full_name`, `is_super_admin`, `is_active`) VALUES
(1, 1, 'admin', 'admin@mmplmining.com', '$2y$12$LKBxJmQnxFJBrHrJHSlNBOeF9VMO3p6O.GXNf5mxuAPJc0XGiGqJy', 'System Administrator', 1, 1);
-- Password: Admin@123

-- HR Manager user
INSERT INTO `users` (`id`, `company_id`, `username`, `email`, `password`, `full_name`, `is_super_admin`, `is_active`) VALUES
(2, 1, 'pradip.paul', 'pradip.paul@mmplmining.com', '$2y$12$LKBxJmQnxFJBrHrJHSlNBOeF9VMO3p6O.GXNf5mxuAPJc0XGiGqJy', 'Pradip Paul', 0, 1);
-- Password: Admin@123

-- User roles
INSERT INTO `user_roles` (`user_id`, `role_id`) VALUES (1, 1), (2, 2);

-- Shifts
INSERT INTO `shifts` (`company_id`, `name`, `code`, `start_time`, `end_time`, `break_duration`, `grace_period`, `half_day_hours`, `full_day_hours`, `is_night_shift`, `is_active`) VALUES
(1, 'General Shift', 'GEN', '09:00:00', '18:00:00', 60, 15, 4.00, 8.00, 0, 1),
(1, 'Morning Shift', 'MRN', '06:00:00', '14:00:00', 30, 15, 4.00, 8.00, 0, 1),
(1, 'Evening Shift', 'EVN', '14:00:00', '22:00:00', 30, 15, 4.00, 8.00, 0, 1),
(1, 'Night Shift', 'NGT', '22:00:00', '06:00:00', 30, 15, 4.00, 8.00, 1, 1);

-- Leave Types
INSERT INTO `leave_types` (`company_id`, `name`, `code`, `color`, `days_per_year`, `is_paid`, `is_carry_forward`, `max_carry_forward`, `gender_applicable`, `is_active`) VALUES
(1, 'Earned Leave', 'EL', '#3b82f6', 15.00, 1, 1, 15.00, 'All', 1),
(1, 'Casual Leave', 'CL', '#10b981', 12.00, 1, 0, 0.00, 'All', 1),
(1, 'Sick Leave', 'SL', '#f59e0b', 7.00, 1, 0, 0.00, 'All', 1),
(1, 'Maternity Leave', 'ML', '#ec4899', 182.00, 1, 0, 0.00, 'Female', 1),
(1, 'Paternity Leave', 'PL', '#8b5cf6', 15.00, 1, 0, 0.00, 'Male', 1),
(1, 'Compensatory Leave', 'CO', '#6366f1', 0.00, 1, 1, 10.00, 'All', 1),
(1, 'Loss of Pay', 'LOP', '#ef4444', 0.00, 0, 0, 0.00, 'All', 1);

-- Salary Components
INSERT INTO `salary_components` (`company_id`, `name`, `code`, `type`, `calculation_type`, `calculation_value`, `is_taxable`, `is_pf_applicable`, `is_esi_applicable`, `is_active`, `display_order`) VALUES
(1, 'Basic Salary', 'BASIC', 'Earning', 'Fixed', NULL, 1, 1, 1, 1, 1),
(1, 'House Rent Allowance', 'HRA', 'Earning', 'Percentage', '40', 1, 0, 0, 1, 2),
(1, 'Conveyance Allowance', 'CONV', 'Earning', 'Fixed', '1600', 0, 0, 0, 1, 3),
(1, 'Medical Allowance', 'MED', 'Earning', 'Fixed', '1250', 0, 0, 0, 1, 4),
(1, 'Special Allowance', 'SPCL', 'Earning', 'Fixed', NULL, 1, 0, 0, 1, 5),
(1, 'Site Allowance', 'SITE', 'Earning', 'Fixed', NULL, 0, 0, 0, 1, 6),
(1, 'Overtime Pay', 'OT', 'Earning', 'Fixed', NULL, 1, 0, 0, 1, 7),
(1, 'Provident Fund (Employee)', 'PF_EMP', 'Deduction', 'Percentage', '12', 0, 0, 0, 1, 10),
(1, 'ESI (Employee)', 'ESI_EMP', 'Deduction', 'Percentage', '0.75', 0, 0, 0, 1, 11),
(1, 'Professional Tax', 'PT', 'Deduction', 'Fixed', NULL, 0, 0, 0, 1, 12),
(1, 'Income Tax (TDS)', 'TDS', 'Deduction', 'Fixed', NULL, 0, 0, 0, 1, 13),
(1, 'Loan Deduction', 'LOAN', 'Deduction', 'Fixed', NULL, 0, 0, 0, 1, 14),
(1, 'Provident Fund (Employer)', 'PF_EMP2', 'Employer Contribution', 'Percentage', '12', 0, 0, 0, 1, 20),
(1, 'ESI (Employer)', 'ESI_EMP2', 'Employer Contribution', 'Percentage', '3.25', 0, 0, 0, 1, 21);

-- Salary Structure
INSERT INTO `salary_structures` (`company_id`, `name`, `description`, `is_active`) VALUES
(1, 'Management Grade Structure', 'For management and officer grade employees', 1),
(1, 'Staff Grade Structure', 'For staff category employees', 1),
(1, 'Workmen Grade Structure', 'For workmen/operator category', 1);

-- Holiday Calendar (2026)
INSERT INTO `holiday_calendar` (`company_id`, `name`, `holiday_date`, `type`, `year`, `is_active`) VALUES
(1, 'New Year Day', '2026-01-01', 'National', 2026, 1),
(1, 'Republic Day', '2026-01-26', 'National', 2026, 1),
(1, 'Holi', '2026-03-03', 'Regional', 2026, 1),
(1, 'Good Friday', '2026-04-03', 'National', 2026, 1),
(1, 'Eid ul-Fitr', '2026-04-01', 'National', 2026, 1),
(1, 'Ambedkar Jayanti', '2026-04-14', 'National', 2026, 1),
(1, 'Labour Day', '2026-05-01', 'National', 2026, 1),
(1, 'Independence Day', '2026-08-15', 'National', 2026, 1),
(1, 'Janmashtami', '2026-08-16', 'Regional', 2026, 1),
(1, 'Gandhi Jayanti', '2026-10-02', 'National', 2026, 1),
(1, 'Dussehra', '2026-10-22', 'Regional', 2026, 1),
(1, 'Diwali', '2026-11-08', 'Regional', 2026, 1),
(1, 'Christmas', '2026-12-25', 'National', 2026, 1);

-- Performance Cycle
INSERT INTO `performance_cycles` (`company_id`, `name`, `from_date`, `to_date`, `review_start_date`, `review_end_date`, `status`) VALUES
(1, 'Annual Review 2025-26', '2025-04-01', '2026-03-31', '2026-03-01', '2026-03-31', 'Active');

-- Training Programs
INSERT INTO `training_programs` (`company_id`, `name`, `code`, `category`, `description`, `duration_hours`, `training_type`, `is_mandatory`, `is_active`) VALUES
(1, 'Mine Safety Induction', 'MSI-001', 'Safety', 'Mandatory safety training for all mine site employees', 16.00, 'Internal', 1, 1),
(1, 'First Aid & Emergency Response', 'FAER-001', 'Safety', 'Basic first aid and emergency procedures', 8.00, 'Internal', 1, 1),
(1, 'Explosives Handling Safety', 'EHS-001', 'Safety', 'Safe handling of mining explosives', 24.00, 'External', 1, 1),
(1, 'Leadership Development Program', 'LDP-001', 'Leadership', 'Leadership skills for managers', 40.00, 'External', 0, 1),
(1, 'Excel & Data Analytics', 'EDA-001', 'Technology', 'MS Excel and basic data analysis', 16.00, 'Online', 0, 1),
(1, 'Labour Law & Compliance', 'LLC-001', 'Legal', 'Labour laws applicable to mining industry', 8.00, 'External', 0, 1);

-- Sample KPIs
INSERT INTO `kpis` (`company_id`, `name`, `description`, `weightage`, `measurement_unit`, `target_value`, `is_active`) VALUES
(1, 'Production Target Achievement', 'Percentage of production target achieved', 30.00, '%', '100', 1),
(1, 'Safety Incident Rate', 'Number of LTI incidents per million manhours', 20.00, 'Count', '0', 1),
(1, 'Absenteeism Rate', 'Percentage of absenteeism in the team', 15.00, '%', '<5', 1),
(1, 'Cost Control', 'Adherence to operational cost budget', 20.00, '%', '100', 1),
(1, 'Team Development', 'Training hours per employee', 15.00, 'Hours', '40', 1);

-- System Settings
INSERT INTO `system_settings` (`company_id`, `key`, `value`, `type`, `group`) VALUES
(1, 'employee_code_prefix', 'MMPL', 'string', 'employee'),
(1, 'employee_code_padding', '4', 'integer', 'employee'),
(1, 'attendance_cutoff_time', '10:00', 'string', 'attendance'),
(1, 'half_day_threshold_hours', '4', 'integer', 'attendance'),
(1, 'pf_wage_ceiling', '15000', 'integer', 'payroll'),
(1, 'esi_wage_ceiling', '21000', 'integer', 'payroll'),
(1, 'default_currency', 'INR', 'string', 'general'),
(1, 'currency_symbol', '₹', 'string', 'general'),
(1, 'date_format', 'd/m/Y', 'string', 'general'),
(1, 'leave_year_start', '01-01', 'string', 'leave');
