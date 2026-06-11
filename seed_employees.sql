-- Sample Employees for MMPL Mining HRIS
-- Company ID: 1, Admin User ID: 1

SET @cid = 1;

-- Insert shifts if not present
INSERT IGNORE INTO shifts (company_id, name, start_time, end_time, break_duration, is_night_shift, is_active)
VALUES
(@cid, 'General Shift',  '09:00:00', '18:00:00', 60, 0, 1),
(@cid, 'Morning Shift',  '06:00:00', '14:00:00', 30, 0, 1),
(@cid, 'Night Shift',    '22:00:00', '06:00:00', 30, 1, 1);

-- Insert holidays
INSERT IGNORE INTO holiday_calendar (company_id, name, holiday_date, type) VALUES
(@cid, 'Republic Day',       '2026-01-26', 'Public'),
(@cid, 'Holi',               '2026-03-25', 'Public'),
(@cid, 'Good Friday',        '2026-04-03', 'Public'),
(@cid, 'Eid ul-Fitr',        '2026-03-31', 'Public'),
(@cid, 'Independence Day',   '2026-08-15', 'Public'),
(@cid, 'Gandhi Jayanti',     '2026-10-02', 'Public'),
(@cid, 'Dussehra',           '2026-10-02', 'Optional'),
(@cid, 'Diwali',             '2026-10-20', 'Public'),
(@cid, 'Christmas',          '2026-12-25', 'Public');

-- Insert employees (25 employees)
INSERT IGNORE INTO employees
  (employee_code, company_id, branch_id, department_id, designation_id, grade_id, employment_type_id,
   first_name, last_name, gender, date_of_birth, marital_status, blood_group, mobile, work_email,
   present_address, city, state, pincode, pan_no, date_of_joining, status, is_active, created_by)
VALUES
-- HR Dept (dept 1)
('EMP001', @cid, 1, 1, 2, 2, 1, 'Meena',    'Sharma',    'Female','1982-05-14','Married','B+','9831001001','meena.sharma@mmplmining.com',   '12 Park Street',         'Kolkata',    'West Bengal',  '700016','BQNPS1234A','2021-04-01','Active',1,1),
('EMP002', @cid, 1, 1, 3, 4, 1, 'Ravi',     'Kumar',     'Male',  '1990-08-22','Single', 'O+','9831001002','ravi.kumar@mmplmining.com',     '45 Lake Gardens',        'Kolkata',    'West Bengal',  '700045','CVNPK5678B','2022-06-15','Active',1,1),
('EMP003', @cid, 1, 1, 4, 5, 1, 'Priya',    'Singh',     'Female','1993-11-30','Single', 'A+','9831001003','priya.singh@mmplmining.com',    '78 Salt Lake Sector III','Kolkata',    'West Bengal',  '700091','DXMQS9012C','2023-01-10','Active',1,1),

-- Finance (dept 2)
('EMP004', @cid, 1, 2, 5, 1, 1, 'Suresh',   'Agarwal',   'Male',  '1975-03-18','Married','AB+','9831001004','suresh.agarwal@mmplmining.com',  '23 Ballygunge Place',   'Kolkata',    'West Bengal',  '700019','EHORS3456D','2018-07-01','Active',1,1),
('EMP005', @cid, 1, 2, 7, 4, 1, 'Anita',    'Verma',     'Female','1985-07-25','Married','A-','9831001005','anita.verma@mmplmining.com',    '56 Alipore Road',        'Kolkata',    'West Bengal',  '700027','FIPRT7890E','2019-09-15','Active',1,1),
('EMP006', @cid, 1, 2, 7, 4, 1, 'Deepak',   'Joshi',     'Male',  '1988-12-05','Single', 'B-','9831001006','deepak.joshi@mmplmining.com',   '34 Entally',             'Kolkata',    'West Bengal',  '700014','GJQRU1234F','2021-03-20','Active',1,1),

-- Mining Operations (dept 3)
('EMP007', @cid, 2, 3, 8, 1, 1, 'Rajesh',   'Mahato',    'Male',  '1972-01-15','Married','O-','9831001007','rajesh.mahato@mmplmining.com',  'Bharat Coking Coal Colony','Dhanbad',  'Jharkhand',    '826001','HKRSU5678G','2015-04-01','Active',1,1),
('EMP008', @cid, 2, 3, 9, 2, 1, 'Sunil',    'Prasad',    'Male',  '1978-06-30','Married','A+','9831001008','sunil.prasad@mmplmining.com',   'Colliery Township',      'Bokaro',     'Jharkhand',    '827001','ILSTV9012H','2016-08-10','Active',1,1),
('EMP009', @cid, 2, 3, 10, 3, 1,'Amit',     'Yadav',     'Male',  '1986-09-12','Married','B+','9831001009','amit.yadav@mmplmining.com',     '12 Mining Quarters',     'Hazaribagh', 'Jharkhand',    '825301','JMTUV3456I','2018-02-14','Active',1,1),
('EMP010', @cid, 3, 3, 10, 3, 1,'Bikram',   'Sahu',      'Male',  '1989-04-22','Single', 'O+','9831001010','bikram.sahu@mmplmining.com',    'Near Mines Office',      'Sundergarh', 'Odisha',       '770001','KNUVW7890J','2019-11-01','Active',1,1),
('EMP011', @cid, 3, 3, 10, 3, 1,'Pradeep',  'Nayak',     'Male',  '1991-02-17','Single', 'A+','9831001011','pradeep.nayak@mmplmining.com',  'Mines Colony Block B',   'Keonjhar',   'Odisha',       '758001','LOVWX1234K','2020-05-18','Active',1,1),

-- Safety (dept 4)
('EMP012', @cid, 2, 4, 13, 3, 1,'Sanjeev',  'Tiwari',    'Male',  '1980-11-08','Married','B+','9831001012','sanjeev.tiwari@mmplmining.com', 'Safety Dept Quarters',   'Dhanbad',    'Jharkhand',    '826001','MPWXY5678L','2017-06-01','Active',1,1),
('EMP013', @cid, 3, 4, 13, 4, 1,'Geeta',    'Das',       'Female','1987-08-14','Married','A+','9831001013','geeta.das@mmplmining.com',      'Rourkela Steel City',    'Rourkela',   'Odisha',       '769001','NQXYZ9012M','2021-08-20','Active',1,1),

-- Engineering (dept 5)
('EMP014', @cid, 2, 5, 15, 3, 1,'Vinod',    'Gupta',     'Male',  '1979-05-25','Married','AB-','9831001014','vinod.gupta@mmplmining.com',   'Engineering Block',      'Dhanbad',    'Jharkhand',    '826002','ORYZA3456N','2016-03-14','Active',1,1),
('EMP015', @cid, 2, 5, 16, 4, 1,'Kavita',   'Sinha',     'Female','1990-10-11','Single', 'O+','9831001015','kavita.sinha@mmplmining.com',   'Maintenance Colony',     'Dhanbad',    'Jharkhand',    '826003','PSZAB7890O','2022-01-07','Active',1,1),

-- Geology (dept 6)
('EMP016', @cid, 2, 6, 18, 3, 1,'Ashok',    'Pandey',    'Male',  '1983-07-03','Married','B+','9831001016','ashok.pandey@mmplmining.com',   'Geological Survey Block','Dhanbad',    'Jharkhand',    '826004','QTABC1234P','2018-09-22','Active',1,1),
('EMP017', @cid, 3, 6, 18, 4, 1,'Nisha',    'Tripathi',  'Female','1992-03-19','Single', 'A-','9831001017','nisha.tripathi@mmplmining.com', 'Survey Quarters',        'Sambalpur',  'Odisha',       '768001','RUBCD5678Q','2021-11-15','Active',1,1),

-- Admin (dept 7)
('EMP018', @cid, 1, 7, 20, 3, 1,'Manoj',    'Chatterjee','Male',  '1977-12-28','Married','O+','9831001018','manoj.chatterjee@mmplmining.com','22 Dalhousie Square',   'Kolkata',    'West Bengal',  '700001','SVCDE9012R','2014-08-01','Active',1,1),
('EMP019', @cid, 1, 7, 21, 5, 1,'Sunita',   'Roy',       'Female','1994-06-06','Single', 'A+','9831001019','sunita.roy@mmplmining.com',     '89 Shyambazar Street',   'Kolkata',    'West Bengal',  '700004','TWDEF3456S','2022-09-01','Probation',1,1),

-- IT (dept 8)
('EMP020', @cid, 1, 8, 23, 3, 1,'Rahul',    'Bose',      'Male',  '1991-09-14','Single', 'B+','9831001020','rahul.bose@mmplmining.com',     '67 New Town Action Area','Kolkata',    'West Bengal',  '700156','UXEFG7890T','2020-07-20','Active',1,1),
('EMP021', @cid, 1, 8, 24, 4, 1,'Pooja',    'Mukherjee', 'Female','1993-04-27','Single', 'O+','9831001021','pooja.mukherjee@mmplmining.com','14 Sector V Salt Lake',  'Kolkata',    'West Bengal',  '700091','VYFGH1234U','2021-12-06','Active',1,1),

-- Logistics (dept 9)
('EMP022', @cid, 1, 9, NULL, 4, 1,'Santosh', 'Mishra',   'Male',  '1985-02-10','Married','A+','9831001022','santosh.mishra@mmplmining.com', '78 Garden Reach Road',   'Kolkata',    'West Bengal',  '700024','WZGHI5678V','2019-04-03','Active',1,1),
('EMP023', @cid, 2, 9, NULL, 5, 1,'Prem',    'Murmu',     'Male',  '1988-11-23','Married','B+','9831001023','prem.murmu@mmplmining.com',     'Transport Yard Colony',  'Dhanbad',    'Jharkhand',    '826005','XAHIJ9012W','2020-10-12','Active',1,1),

-- Legal (dept 10)
('EMP024', @cid, 1, 10, NULL, 3, 1,'Aditi',  'Banerjee',  'Female','1986-08-31','Single', 'AB+','9831001024','aditi.banerjee@mmplmining.com','15 Camac Street',        'Kolkata',    'West Bengal',  '700017','YBIJK3456X','2020-02-17','Active',1,1),
('EMP025', @cid, 4, 7,  21,  5, 1,'Dinesh',  'Rawat',     'Male',  '1996-01-15','Single', 'O+','9831001025','dinesh.rawat@mmplmining.com',   '56 Connaught Place Area','Delhi',      'Delhi',        '110001','ZCJKL7890Y','2024-03-01','Probation',1,1);

-- Create user accounts for employees (linking users.employee_id)
-- Password hash for 'Employee@123'
SET @emp_password = '$2y$10$rPZ1UMFhJp2Ue1wOI.VUreNxWnN6w5ZaJNJXHJSjMGfVWXK7Ey9xi';

INSERT INTO users (company_id, employee_id, username, full_name, email, password, is_active, created_at)
SELECT @cid, e.id, e.work_email, CONCAT(e.first_name, ' ', e.last_name), e.work_email, @emp_password, 1, NOW()
FROM employees e
WHERE e.company_id = @cid
ON DUPLICATE KEY UPDATE employee_id = e.id;

-- Link admin user (id=1) to EMP001 (Meena Sharma - HR Director)
UPDATE users SET employee_id = (SELECT id FROM employees WHERE employee_code = 'EMP001' LIMIT 1) WHERE id = 1;

-- Assign reporting managers
UPDATE employees SET reporting_manager_id = (SELECT id FROM employees WHERE employee_code = 'EMP001' LIMIT 1) WHERE department_id = 1 AND employee_code != 'EMP001';
UPDATE employees SET reporting_manager_id = (SELECT id FROM employees WHERE employee_code = 'EMP004' LIMIT 1) WHERE department_id = 2 AND employee_code != 'EMP004';
UPDATE employees SET reporting_manager_id = (SELECT id FROM employees WHERE employee_code = 'EMP007' LIMIT 1) WHERE department_id IN (3,4,5,6) AND employee_code NOT IN ('EMP007','EMP012','EMP014','EMP016');
UPDATE employees SET reporting_manager_id = (SELECT id FROM employees WHERE employee_code = 'EMP018' LIMIT 1) WHERE department_id IN (7,8,9,10) AND employee_code NOT IN ('EMP018','EMP020','EMP022','EMP024');

-- Assign salaries to all employees
INSERT INTO employee_salaries (employee_id, ctc, gross_salary, net_salary, effective_from, is_current, created_by)
SELECT
    e.id,
    CASE e.grade_id
        WHEN 1 THEN 3600000  -- Grade A Executive: 36L
        WHEN 2 THEN 2400000  -- Grade B Senior Mgmt: 24L
        WHEN 3 THEN 1200000  -- Grade C Middle Mgmt: 12L
        WHEN 4 THEN 720000   -- Grade D Junior Mgmt: 7.2L
        WHEN 5 THEN 360000   -- Grade E Staff: 3.6L
        ELSE 240000          -- Others: 2.4L
    END AS ctc,
    CASE e.grade_id
        WHEN 1 THEN 280000   -- Monthly gross
        WHEN 2 THEN 185000
        WHEN 3 THEN 92000
        WHEN 4 THEN 55000
        WHEN 5 THEN 28000
        ELSE 18000
    END AS gross_salary,
    CASE e.grade_id
        WHEN 1 THEN 245000
        WHEN 2 THEN 162000
        WHEN 3 THEN 80000
        WHEN 4 THEN 48000
        WHEN 5 THEN 24500
        ELSE 15600
    END AS net_salary,
    '2025-04-01',
    1,
    1
FROM employees e WHERE e.company_id = @cid;

-- Allocate leaves for all employees (current year 2026)
INSERT INTO leave_allocations (employee_id, leave_type_id, year, allocated_days, used_days, carried_forward)
SELECT e.id, lt.id, 2026, lt.days_per_year, 0,
    CASE WHEN lt.is_carry_forward = 1 THEN LEAST(lt.max_carry_forward, lt.days_per_year * 0.3) ELSE 0 END
FROM employees e
CROSS JOIN leave_types lt
WHERE e.company_id = @cid AND lt.company_id = @cid
ON DUPLICATE KEY UPDATE allocated_days = lt.days_per_year;

-- Mark some attendance for current month (last 10 working days)
INSERT INTO attendance (employee_id, attendance_date, status, check_in, check_out, working_hours)
SELECT
    e.id,
    d.att_date,
    CASE
        WHEN RAND() < 0.85 THEN 'Present'
        WHEN RAND() < 0.92 THEN 'Absent'
        WHEN RAND() < 0.96 THEN 'Half Day'
        ELSE 'Work From Home'
    END,
    CASE WHEN RAND() < 0.85 THEN CONCAT(d.att_date, ' 09:',LPAD(FLOOR(RAND()*30),2,'0'),':00') ELSE NULL END,
    CASE WHEN RAND() < 0.85 THEN CONCAT(d.att_date, ' 18:',LPAD(FLOOR(RAND()*30),2,'0'),':00') ELSE NULL END,
    CASE WHEN RAND() < 0.85 THEN (8 + RAND()*2) ELSE 0 END
FROM employees e
CROSS JOIN (
    SELECT DATE_FORMAT(CURDATE() - INTERVAL n DAY, '%Y-%m-%d') AS att_date
    FROM (SELECT 0 n UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4
          UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) nums
    WHERE DAYOFWEEK(CURDATE() - INTERVAL n DAY) NOT IN (1,7)
) d
WHERE e.company_id = @cid
ON DUPLICATE KEY UPDATE status = VALUES(status);

-- Add some leave requests
INSERT INTO leave_requests (employee_id, leave_type_id, from_date, to_date, total_days, reason, status, approved_by, approved_at)
SELECT
    e.id, 2,
    DATE_SUB(CURDATE(), INTERVAL 15 DAY),
    DATE_SUB(CURDATE(), INTERVAL 13 DAY),
    3, 'Personal work', 'Approved', 1, DATE_SUB(NOW(), INTERVAL 16 DAY)
FROM employees e WHERE e.employee_code IN ('EMP002','EMP009','EMP015');

-- Update used_days for approved leaves
UPDATE leave_allocations la
JOIN leave_requests lr ON lr.employee_id = la.employee_id AND lr.leave_type_id = la.leave_type_id
SET la.used_days = la.used_days + lr.total_days
WHERE lr.status = 'Approved' AND la.year = YEAR(lr.from_date);

-- Salary components (if not already present)
INSERT IGNORE INTO salary_components (company_id, name, code, type, calculation_type, calculation_value, is_taxable, is_active) VALUES
(@cid, 'Basic Salary',          'BASIC', 'Earning',   'Percentage', 50,   1, 1),
(@cid, 'House Rent Allowance',  'HRA',   'Earning',   'Percentage', 20,   0, 1),
(@cid, 'Special Allowance',     'SPCL',  'Earning',   'Percentage', 20,   1, 1),
(@cid, 'Conveyance Allowance',  'CONV',  'Earning',   'Fixed',      1600, 0, 1),
(@cid, 'Medical Allowance',     'MED',   'Earning',   'Fixed',      1250, 0, 1),
(@cid, 'Provident Fund',        'PF',    'Deduction', 'Percentage', 12,   0, 1),
(@cid, 'ESI',                   'ESI',   'Deduction', 'Percentage', 0.75, 0, 1),
(@cid, 'Professional Tax',      'PT',    'Deduction', 'Fixed',      200,  0, 1),
(@cid, 'TDS',                   'TDS',   'Deduction', 'Percentage', 10,   1, 1);
