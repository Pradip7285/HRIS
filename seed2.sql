SET @cid = 1;

-- Fix reporting managers
SET @mgr_hr      = (SELECT id FROM employees WHERE employee_code = 'EMP001' LIMIT 1);
SET @mgr_finance = (SELECT id FROM employees WHERE employee_code = 'EMP004' LIMIT 1);
SET @mgr_mining  = (SELECT id FROM employees WHERE employee_code = 'EMP007' LIMIT 1);
SET @mgr_admin   = (SELECT id FROM employees WHERE employee_code = 'EMP018' LIMIT 1);

UPDATE employees SET reporting_manager_id = @mgr_hr      WHERE department_id = 1 AND employee_code != 'EMP001';
UPDATE employees SET reporting_manager_id = @mgr_finance  WHERE department_id = 2 AND employee_code != 'EMP004';
UPDATE employees SET reporting_manager_id = @mgr_mining   WHERE department_id IN (3,4,5,6) AND employee_code NOT IN ('EMP007','EMP012','EMP014','EMP016');
UPDATE employees SET reporting_manager_id = @mgr_admin    WHERE department_id IN (7,8,9,10) AND employee_code NOT IN ('EMP018','EMP020','EMP022','EMP024');

-- Assign salaries
INSERT IGNORE INTO employee_salaries (employee_id, ctc, gross_salary, net_salary, effective_from, is_current, created_by)
SELECT e.id,
    CASE e.grade_id WHEN 1 THEN 3600000 WHEN 2 THEN 2400000 WHEN 3 THEN 1200000 WHEN 4 THEN 720000 WHEN 5 THEN 360000 ELSE 240000 END,
    CASE e.grade_id WHEN 1 THEN 280000  WHEN 2 THEN 185000  WHEN 3 THEN 92000   WHEN 4 THEN 55000  WHEN 5 THEN 28000  ELSE 18000  END,
    CASE e.grade_id WHEN 1 THEN 245000  WHEN 2 THEN 162000  WHEN 3 THEN 80000   WHEN 4 THEN 48000  WHEN 5 THEN 24500  ELSE 15600  END,
    '2025-04-01', 1, 1
FROM employees e WHERE e.company_id = @cid;

-- Allocate leaves 2026
INSERT IGNORE INTO leave_allocations (employee_id, leave_type_id, year, allocated_days, used_days, carried_forward)
SELECT e.id, lt.id, 2026, lt.days_per_year, 0,
    CASE WHEN lt.is_carry_forward = 1 THEN LEAST(lt.max_carry_forward, lt.days_per_year * 0.3) ELSE 0 END
FROM employees e CROSS JOIN leave_types lt
WHERE e.company_id = @cid AND lt.company_id = @cid;

-- Attendance for last 10 working days
INSERT IGNORE INTO attendance (employee_id, attendance_date, status, working_hours)
SELECT e.id, d.att_date,
    ELT(1 + FLOOR(RAND()*4), 'Present','Present','Present','Absent'),
    CASE WHEN RAND() < 0.85 THEN ROUND(7.5 + RAND()*2,2) ELSE 0 END
FROM employees e
CROSS JOIN (
    SELECT DATE(CURDATE() - INTERVAL n DAY) AS att_date
    FROM (SELECT 0 n UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4
          UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) nums
    WHERE DAYOFWEEK(CURDATE() - INTERVAL n DAY) NOT IN (1,7)
) d
WHERE e.company_id = @cid;
