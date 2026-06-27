<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('
            CREATE OR REPLACE FUNCTION fn_calculate_tenure(p_employee_id INT)
            RETURNS VARCHAR(50)
            READS SQL DATA
            NOT DETERMINISTIC
            BEGIN
                DECLARE v_hire_date DATE;
                DECLARE v_years INT;
                DECLARE v_months INT;
                SELECT hire_date INTO v_hire_date FROM employees WHERE id = p_employee_id;
                IF v_hire_date IS NULL THEN RETURN \'No data\'; END IF;
                SET v_years = TIMESTAMPDIFF(YEAR, v_hire_date, CURDATE());
                SET v_months = TIMESTAMPDIFF(MONTH, v_hire_date, CURDATE()) - (v_years * 12);
                RETURN CONCAT(v_years, \' years, \', v_months, \' months\');
            END
        ');
        DB::unprepared('
            CREATE OR REPLACE FUNCTION fn_calculate_vacation_days(p_employee_id INT)
            RETURNS INT
            READS SQL DATA
            NOT DETERMINISTIC
            BEGIN
                DECLARE v_hire_date DATE;
                DECLARE v_years INT;
                SELECT hire_date INTO v_hire_date FROM employees WHERE id = p_employee_id;
                IF v_hire_date IS NULL THEN RETURN 0; END IF;
                SET v_years = TIMESTAMPDIFF(YEAR, v_hire_date, CURDATE());
                IF v_years >= 10 THEN RETURN 25; ELSEIF v_years >= 5 THEN RETURN 20; ELSE RETURN 15; END IF;
            END
        ');
        DB::unprepared('
            CREATE OR REPLACE FUNCTION fn_calculate_attendance_percentage(p_employee_id INT, p_year INT, p_month INT)
            RETURNS DECIMAL(5,2)
            READS SQL DATA
            DETERMINISTIC
            BEGIN
                DECLARE v_total_days INT;
                DECLARE v_present_days INT;
                SET v_total_days = DAY(LAST_DAY(CONCAT(p_year, \'-\', p_month, \'-01\')));
                SELECT COUNT(*) INTO v_present_days FROM attendances a
                WHERE a.employee_id = p_employee_id AND YEAR(a.date) = p_year AND MONTH(a.date) = p_month
                AND a.status IN (\'present\', \'late\', \'overtime\');
                IF v_total_days = 0 THEN RETURN 0.00; END IF;
                RETURN ROUND((v_present_days / v_total_days) * 100, 2);
            END
        ');
        DB::unprepared('
            CREATE OR REPLACE FUNCTION fn_employee_average_score(p_employee_id INT)
            RETURNS DECIMAL(5,2)
            READS SQL DATA
            DETERMINISTIC
            BEGIN
                DECLARE v_avg DECIMAL(5,2);
                SELECT AVG(e.overall_score) INTO v_avg FROM evaluations e
                WHERE e.employee_id = p_employee_id AND e.status IN (\'completed\', \'acknowledged\');
                RETURN COALESCE(v_avg, 0.00);
            END
        ');
        DB::unprepared('
            CREATE OR REPLACE FUNCTION fn_department_avg_score(p_dept_id INT)
            RETURNS DECIMAL(5,2)
            READS SQL DATA
            DETERMINISTIC
            BEGIN
                DECLARE v_avg DECIMAL(5,2);
                SELECT AVG(e.overall_score) INTO v_avg FROM evaluations e
                INNER JOIN employees emp ON e.employee_id = emp.id
                WHERE emp.department_id = p_dept_id AND e.status IN (\'completed\', \'acknowledged\');
                RETURN COALESCE(v_avg, 0.00);
            END
        ');
        DB::unprepared('
            CREATE OR REPLACE FUNCTION fn_employee_late_count(p_employee_id INT, p_year INT, p_month INT)
            RETURNS INT
            READS SQL DATA
            DETERMINISTIC
            BEGIN
                DECLARE v_count INT;
                SELECT COUNT(*) INTO v_count FROM attendances a
                WHERE a.employee_id = p_employee_id AND YEAR(a.date) = p_year AND MONTH(a.date) = p_month AND a.status = \'late\';
                RETURN COALESCE(v_count, 0);
            END
        ');
        DB::unprepared('
            CREATE OR REPLACE FUNCTION fn_employee_overtime_hours(p_employee_id INT, p_year INT, p_month INT)
            RETURNS DECIMAL(10,2)
            READS SQL DATA
            DETERMINISTIC
            BEGIN
                DECLARE v_total_minutes INT;
                SELECT COALESCE(SUM(a.overtime_minutes), 0) INTO v_total_minutes
                FROM attendances a WHERE a.employee_id = p_employee_id
                AND YEAR(a.date) = p_year AND MONTH(a.date) = p_month;
                RETURN ROUND(v_total_minutes / 60.0, 2);
            END
        ');
        DB::unprepared('
            CREATE OR REPLACE FUNCTION fn_employee_leave_balance(p_employee_id INT, p_leave_type_id INT, p_year INT)
            RETURNS INT
            READS SQL DATA
            DETERMINISTIC
            BEGIN
                DECLARE v_max_days INT;
                DECLARE v_used_days INT;
                SELECT lt.max_days_per_year INTO v_max_days FROM leave_types lt WHERE lt.id = p_leave_type_id;
                SELECT COALESCE(SUM(l.days_count), 0) INTO v_used_days FROM leaves l
                WHERE l.employee_id = p_employee_id AND l.leave_type_id = p_leave_type_id
                AND l.status IN (\'approved\', \'taken\') AND YEAR(l.start_date) = p_year;
                RETURN v_max_days - v_used_days;
            END
        ');
        DB::unprepared('
            CREATE OR REPLACE FUNCTION fn_employee_ranking(p_employee_id INT, p_year INT)
            RETURNS INT
            READS SQL DATA
            DETERMINISTIC
            BEGIN
                DECLARE v_ranking INT;
                SELECT ranked.ranking INTO v_ranking FROM (
                    SELECT e.employee_id, RANK() OVER (ORDER BY AVG(e.overall_score) DESC) AS ranking
                    FROM evaluations e
                    WHERE YEAR(e.evaluation_date) = p_year AND e.status IN (\'completed\', \'acknowledged\')
                    GROUP BY e.employee_id
                ) ranked WHERE ranked.employee_id = p_employee_id;
                RETURN COALESCE(v_ranking, 0);
            END
        ');
        DB::unprepared('
            CREATE OR REPLACE FUNCTION fn_salary_history_count(p_employee_id INT)
            RETURNS INT
            READS SQL DATA
            DETERMINISTIC
            BEGIN
                DECLARE v_count INT;
                SELECT COUNT(*) INTO v_count FROM salary_history sh WHERE sh.employee_id = p_employee_id;
                RETURN COALESCE(v_count, 0);
            END
        ');
        DB::unprepared('
            CREATE OR REPLACE PROCEDURE sp_register_employee(
                p_first_name VARCHAR(50), p_last_name VARCHAR(50), p_email VARCHAR(180),
                p_hire_date DATE, p_position_id INT, p_department_id INT, p_branch_id INT, p_salary DECIMAL(10,2)
            )
            MODIFIES SQL DATA
            BEGIN
                DECLARE v_employee_id INT;
                DECLARE v_code VARCHAR(10);
                DECLARE v_next_num INT;
                SELECT COALESCE(MAX(CAST(SUBSTRING(code, 4) AS UNSIGNED)), 0) + 1 INTO v_next_num FROM employees;
                SET v_code = CONCAT(\'EMP\', LPAD(v_next_num, 6, \'0\'));
                INSERT INTO employees (code, first_name, last_name, email, hire_date, position_id, department_id, branch_id, salary, status, vacation_days_available)
                VALUES (v_code, p_first_name, p_last_name, p_email, p_hire_date, p_position_id, p_department_id, p_branch_id, p_salary, \'active\', 15);
                SET v_employee_id = LAST_INSERT_ID();
                UPDATE employees SET vacation_days_available = fn_calculate_vacation_days(v_employee_id) WHERE id = v_employee_id;
                INSERT INTO employment_history (employee_id, position_id, department_id, branch_id, action_type, effective_date, new_data, reason)
                VALUES (v_employee_id, p_position_id, p_department_id, p_branch_id, \'hire\', p_hire_date,
                JSON_OBJECT(\'salary\', p_salary, \'position_id\', p_position_id, \'department_id\', p_department_id, \'branch_id\', p_branch_id),
                \'New employee registration\');
                SELECT v_employee_id AS employee_id, v_code AS employee_code;
            END
        ');
        DB::unprepared('
            CREATE OR REPLACE PROCEDURE sp_update_salary(p_employee_id INT, p_new_salary DECIMAL(10,2), p_reason TEXT, p_approved_by INT)
            MODIFIES SQL DATA
            BEGIN
                DECLARE v_old_salary DECIMAL(10,2);
                DECLARE v_percentage_change DECIMAL(5,2);
                DECLARE v_change_type VARCHAR(20);
                SELECT salary INTO v_old_salary FROM employees WHERE id = p_employee_id;
                IF v_old_salary IS NULL THEN SIGNAL SQLSTATE \'45000\' SET MESSAGE_TEXT = \'Employee not found\'; END IF;
                IF v_old_salary > 0 THEN SET v_percentage_change = ROUND(((p_new_salary - v_old_salary) / v_old_salary) * 100, 2);
                ELSE SET v_percentage_change = 100.00; END IF;
                IF p_new_salary > v_old_salary THEN SET v_change_type = \'increase\';
                ELSEIF p_new_salary < v_old_salary THEN SET v_change_type = \'decrease\';
                ELSE SET v_change_type = \'adjustment\'; END IF;
                INSERT INTO salary_history (employee_id, previous_salary, new_salary, percentage_change, change_type, reason, effective_date, approved_by)
                VALUES (p_employee_id, v_old_salary, p_new_salary, v_percentage_change, v_change_type, p_reason, CURDATE(), p_approved_by);
                UPDATE employees SET salary = p_new_salary WHERE id = p_employee_id;
                INSERT INTO employment_history (employee_id, action_type, effective_date, previous_data, new_data, reason, created_by)
                VALUES (p_employee_id, \'salary_change\', CURDATE(), JSON_OBJECT(\'salary\', v_old_salary), JSON_OBJECT(\'salary\', p_new_salary), p_reason, p_approved_by);
            END
        ');
        DB::unprepared('
            CREATE OR REPLACE PROCEDURE sp_register_attendance(p_employee_id INT, p_date DATE, p_check_in TIME, p_check_out TIME)
            MODIFIES SQL DATA
            BEGIN
                DECLARE v_expected_check_in TIME; DECLARE v_expected_check_out TIME;
                DECLARE v_late_minutes INT DEFAULT 0; DECLARE v_overtime_minutes INT DEFAULT 0;
                DECLARE v_status VARCHAR(20) DEFAULT \'present\';
                SELECT s.start_time, s.end_time INTO v_expected_check_in, v_expected_check_out
                FROM employee_schedules es INNER JOIN shifts s ON es.shift_id = s.id
                WHERE es.employee_id = p_employee_id AND es.is_active = 1
                AND es.effective_from <= p_date AND (es.effective_to IS NULL OR es.effective_to >= p_date)
                ORDER BY es.effective_from DESC LIMIT 1;
                IF p_check_in IS NOT NULL AND v_expected_check_in IS NOT NULL AND p_check_in > v_expected_check_in THEN
                    SET v_late_minutes = TIMESTAMPDIFF(MINUTE, v_expected_check_in, p_check_in);
                END IF;
                IF p_check_out IS NOT NULL AND v_expected_check_out IS NOT NULL AND p_check_out > v_expected_check_out THEN
                    SET v_overtime_minutes = TIMESTAMPDIFF(MINUTE, v_expected_check_out, p_check_out);
                END IF;
                IF p_check_in IS NULL AND p_check_out IS NULL THEN SET v_status = \'absent\';
                ELSEIF v_late_minutes > 0 THEN SET v_status = \'late\';
                ELSEIF v_overtime_minutes > 0 THEN SET v_status = \'overtime\';
                ELSE SET v_status = \'present\'; END IF;
                INSERT INTO attendances (employee_id, date, check_in, check_out, status, late_minutes, overtime_minutes, expected_check_in, expected_check_out)
                VALUES (p_employee_id, p_date, p_check_in, p_check_out, v_status, v_late_minutes, v_overtime_minutes, v_expected_check_in, v_expected_check_out)
                ON DUPLICATE KEY UPDATE check_in = COALESCE(p_check_in, check_in), check_out = COALESCE(p_check_out, check_out),
                status = v_status, late_minutes = v_late_minutes, overtime_minutes = v_overtime_minutes;
            END
        ');
        DB::unprepared('
            CREATE OR REPLACE PROCEDURE sp_request_vacation(p_employee_id INT, p_start_date DATE, p_end_date DATE, p_reason TEXT)
            MODIFIES SQL DATA
            BEGIN
                DECLARE v_days_count INT; DECLARE v_available_days INT;
                DECLARE v_code VARCHAR(15); DECLARE v_next_num INT; DECLARE v_overlap INT;
                SET v_days_count = DATEDIFF(p_end_date, p_start_date) + 1;
                IF v_days_count <= 0 THEN SIGNAL SQLSTATE \'45000\' SET MESSAGE_TEXT = \'End date must be after start date\'; END IF;
                SELECT COUNT(*) INTO v_overlap FROM vacations v
                WHERE v.employee_id = p_employee_id AND v.status IN (\'pending\', \'approved\')
                AND v.start_date <= p_end_date AND v.end_date >= p_start_date;
                IF v_overlap > 0 THEN SIGNAL SQLSTATE \'45000\' SET MESSAGE_TEXT = \'Overlapping vacation exists\'; END IF;
                SELECT vacation_days_available INTO v_available_days FROM employees WHERE id = p_employee_id;
                IF v_days_count > v_available_days THEN SIGNAL SQLSTATE \'45000\' SET MESSAGE_TEXT = \'Insufficient vacation days\'; END IF;
                SELECT COALESCE(MAX(CAST(SUBSTRING(code, 5) AS UNSIGNED)), 0) + 1 INTO v_next_num FROM vacations;
                SET v_code = CONCAT(\'VAC\', LPAD(v_next_num, 10, \'0\'));
                INSERT INTO vacations (code, employee_id, start_date, end_date, days_count, reason, status)
                VALUES (v_code, p_employee_id, p_start_date, p_end_date, v_days_count, p_reason, \'pending\');
                SELECT LAST_INSERT_ID() AS vacation_id, v_code AS vacation_code;
            END
        ');
        DB::unprepared('
            CREATE OR REPLACE PROCEDURE sp_approve_vacation(p_vacation_id INT, p_approved_by INT)
            MODIFIES SQL DATA
            BEGIN
                DECLARE v_employee_id INT; DECLARE v_days_count INT; DECLARE v_status VARCHAR(20); DECLARE v_available_days INT;
                SELECT v.employee_id, v.days_count, v.status INTO v_employee_id, v_days_count, v_status FROM vacations v WHERE v.id = p_vacation_id;
                IF v_employee_id IS NULL THEN SIGNAL SQLSTATE \'45000\' SET MESSAGE_TEXT = \'Vacation not found\'; END IF;
                IF v_status != \'pending\' THEN SIGNAL SQLSTATE \'45000\' SET MESSAGE_TEXT = \'Not in pending status\'; END IF;
                SELECT vacation_days_available INTO v_available_days FROM employees WHERE id = v_employee_id;
                IF v_days_count > v_available_days THEN SIGNAL SQLSTATE \'45000\' SET MESSAGE_TEXT = \'Insufficient days\'; END IF;
                UPDATE vacations SET status = \'approved\', approved_by = p_approved_by, approved_at = NOW() WHERE id = p_vacation_id;
                UPDATE employees SET vacation_days_available = vacation_days_available - v_days_count WHERE id = v_employee_id;
            END
        ');
        DB::unprepared('
            CREATE OR REPLACE PROCEDURE sp_register_evaluation(p_employee_id INT, p_evaluator_id INT, p_period VARCHAR(20), p_scores_json JSON)
            MODIFIES SQL DATA
            BEGIN
                DECLARE v_evaluation_id INT; DECLARE v_code VARCHAR(15); DECLARE v_next_num INT;
                DECLARE v_idx INT DEFAULT 0; DECLARE v_total_items INT;
                DECLARE v_criteria_id INT; DECLARE v_score DECIMAL(5,2); DECLARE v_weight DECIMAL(5,2);
                DECLARE v_weighted_sum DECIMAL(10,2) DEFAULT 0; DECLARE v_total_weight DECIMAL(5,2) DEFAULT 0;
                DECLARE v_overall DECIMAL(5,2); DECLARE v_rating VARCHAR(20);
                SET v_total_items = JSON_LENGTH(p_scores_json);
                IF v_total_items IS NULL OR v_total_items = 0 THEN SIGNAL SQLSTATE \'45000\' SET MESSAGE_TEXT = \'No scores provided\'; END IF;
                SELECT COALESCE(MAX(CAST(SUBSTRING(code, 5) AS UNSIGNED)), 0) + 1 INTO v_next_num FROM evaluations;
                SET v_code = CONCAT(\'EVAL\', LPAD(v_next_num, 10, \'0\'));
                INSERT INTO evaluations (code, employee_id, evaluator_id, evaluation_date, period, status)
                VALUES (v_code, p_employee_id, p_evaluator_id, CURDATE(), p_period, \'submitted\');
                SET v_evaluation_id = LAST_INSERT_ID();
                WHILE v_idx < v_total_items DO
                    SET v_criteria_id = JSON_EXTRACT(p_scores_json, CONCAT(\'$[\', v_idx, \'].criteria_id\'));
                    SET v_score = JSON_EXTRACT(p_scores_json, CONCAT(\'$[\', v_idx, \'].score\'));
                    INSERT INTO evaluation_details (evaluation_id, criteria_id, score) VALUES (v_evaluation_id, v_criteria_id, v_score);
                    SELECT weight INTO v_weight FROM evaluation_criteria WHERE id = v_criteria_id;
                    IF v_weight IS NULL THEN SET v_weight = 1.00; END IF;
                    SET v_weighted_sum = v_weighted_sum + (v_score * v_weight); SET v_total_weight = v_total_weight + v_weight;
                    SET v_idx = v_idx + 1;
                END WHILE;
                IF v_total_weight > 0 THEN SET v_overall = ROUND(v_weighted_sum / v_total_weight, 2); ELSE SET v_overall = 0; END IF;
                IF v_overall >= 90 THEN SET v_rating = \'excellent\'; ELSEIF v_overall >= 75 THEN SET v_rating = \'good\';
                ELSEIF v_overall >= 60 THEN SET v_rating = \'average\'; ELSEIF v_overall >= 40 THEN SET v_rating = \'below_average\';
                ELSE SET v_rating = \'poor\'; END IF;
                UPDATE evaluations SET overall_score = v_overall, rating = v_rating, status = \'completed\' WHERE id = v_evaluation_id;
                SELECT v_evaluation_id AS evaluation_id, v_code AS evaluation_code, v_overall AS overall_score, v_rating AS rating;
            END
        ');
        DB::unprepared('
            CREATE OR REPLACE PROCEDURE sp_dashboard_stats()
            READS SQL DATA
            BEGIN
                SELECT COUNT(*) AS total_employees,
                    SUM(CASE WHEN status = \'active\' THEN 1 ELSE 0 END) AS active_employees,
                    ROUND(AVG(salary), 2) AS average_salary,
                    ROUND(SUM(salary), 2) AS payroll_total FROM employees;
                SELECT d.name AS department_name, COUNT(e.id) AS employee_count, ROUND(AVG(e.salary), 2) AS avg_salary
                FROM departments d LEFT JOIN employees e ON e.department_id = d.id AND e.status = \'active\'
                GROUP BY d.id, d.name ORDER BY employee_count DESC;
                SELECT status, COUNT(*) AS count FROM employees GROUP BY status;
                SELECT COUNT(*) AS pending_vacations FROM vacations WHERE status = \'pending\';
                SELECT COUNT(*) AS pending_leaves FROM leaves WHERE status = \'pending\';
                SELECT ROUND((SUM(CASE WHEN a.status IN (\'present\',\'late\',\'overtime\') THEN 1 ELSE 0 END) / COUNT(*)) * 100, 2) AS attendance_rate
                FROM attendances a WHERE MONTH(a.date) = MONTH(CURDATE()) AND YEAR(a.date) = YEAR(CURDATE());
            END
        ');
        DB::unprepared('
            CREATE OR REPLACE PROCEDURE sp_monthly_attendance_report(p_year INT, p_month INT)
            READS SQL DATA
            BEGIN
                SELECT e.id AS employee_id, e.code AS employee_code,
                    CONCAT(e.first_name, \' \', e.last_name) AS employee_name, d.name AS department_name,
                    COUNT(a.id) AS total_days,
                    SUM(CASE WHEN a.status = \'present\' THEN 1 ELSE 0 END) AS present_days,
                    SUM(CASE WHEN a.status = \'absent\' THEN 1 ELSE 0 END) AS absent_days,
                    SUM(CASE WHEN a.status = \'late\' THEN 1 ELSE 0 END) AS late_days,
                    SUM(CASE WHEN a.status = \'overtime\' THEN 1 ELSE 0 END) AS overtime_days,
                    COALESCE(SUM(a.late_minutes), 0) AS total_late_minutes,
                    COALESCE(SUM(a.overtime_minutes), 0) AS total_overtime_minutes,
                    ROUND((SUM(CASE WHEN a.status IN (\'present\',\'late\',\'overtime\') THEN 1 ELSE 0 END) / NULLIF(COUNT(a.id), 0)) * 100, 2) AS attendance_percentage
                FROM employees e INNER JOIN departments d ON e.department_id = d.id
                LEFT JOIN attendances a ON a.employee_id = e.id AND MONTH(a.date) = p_month AND YEAR(a.date) = p_year
                WHERE e.status = \'active\' GROUP BY e.id, e.code, e.first_name, e.last_name, d.name ORDER BY d.name, e.first_name;
            END
        ');
        DB::unprepared('
            CREATE OR REPLACE PROCEDURE sp_employee_ranking(p_year INT)
            READS SQL DATA
            BEGIN
                SELECT e.id AS employee_id, e.code AS employee_code,
                    CONCAT(e.first_name, \' \', e.last_name) AS employee_name, d.name AS department_name,
                    p.name AS position_name, ROUND(AVG(ev.overall_score), 2) AS avg_score,
                    COUNT(ev.id) AS evaluation_count,
                    DENSE_RANK() OVER (ORDER BY AVG(ev.overall_score) DESC) AS ranking
                FROM employees e INNER JOIN departments d ON e.department_id = d.id
                INNER JOIN positions p ON e.position_id = p.id
                INNER JOIN evaluations ev ON ev.employee_id = e.id
                WHERE YEAR(ev.evaluation_date) = p_year AND ev.status IN (\'completed\',\'acknowledged\')
                GROUP BY e.id, e.code, e.first_name, e.last_name, d.name, p.name ORDER BY ranking;
            END
        ');
        DB::unprepared('
            CREATE OR REPLACE PROCEDURE sp_department_summary(p_year INT)
            READS SQL DATA
            BEGIN
                SELECT d.id AS department_id, d.code AS department_code, d.name AS department_name,
                    COUNT(DISTINCT e.id) AS total_employees,
                    COUNT(DISTINCT CASE WHEN e.status = \'active\' THEN e.id END) AS active_employees,
                    ROUND(AVG(e.salary), 2) AS avg_salary,
                    ROUND(AVG(ev.overall_score), 2) AS avg_evaluation_score
                FROM departments d LEFT JOIN employees e ON e.department_id = d.id
                LEFT JOIN evaluations ev ON ev.employee_id = e.id AND YEAR(ev.evaluation_date) = p_year
                AND ev.status IN (\'completed\',\'acknowledged\')
                GROUP BY d.id, d.code, d.name ORDER BY avg_evaluation_score DESC;
            END
        ');
        DB::unprepared('
            CREATE OR REPLACE PROCEDURE sp_employee_full_history(p_employee_id INT)
            READS SQL DATA
            BEGIN
                SELECT e.id, e.code, e.first_name, e.last_name, e.email, e.hire_date, e.salary, e.status,
                    d.name AS department_name, p.name AS position_name, b.name AS branch_name,
                    e.vacation_days_available, fn_calculate_tenure(e.id) AS tenure
                FROM employees e LEFT JOIN departments d ON e.department_id = d.id
                LEFT JOIN positions p ON e.position_id = p.id LEFT JOIN branches b ON e.branch_id = b.id
                WHERE e.id = p_employee_id;
                SELECT eh.id, eh.action_type, eh.effective_date, p.name AS position_name, d.name AS department_name, b.name AS branch_name, eh.reason
                FROM employment_history eh LEFT JOIN positions p ON eh.position_id = p.id
                LEFT JOIN departments d ON eh.department_id = d.id LEFT JOIN branches b ON eh.branch_id = b.id
                WHERE eh.employee_id = p_employee_id ORDER BY eh.effective_date DESC;
                SELECT sh.id, sh.previous_salary, sh.new_salary, sh.percentage_change, sh.change_type, sh.reason, sh.effective_date
                FROM salary_history sh WHERE sh.employee_id = p_employee_id ORDER BY sh.effective_date DESC;
            END
        ');
    }

    public function down(): void
    {
        $objects = [
            'FUNCTION fn_salary_history_count', 'FUNCTION fn_employee_ranking',
            'FUNCTION fn_employee_leave_balance', 'FUNCTION fn_employee_overtime_hours',
            'FUNCTION fn_employee_late_count', 'FUNCTION fn_department_avg_score',
            'FUNCTION fn_employee_average_score', 'FUNCTION fn_calculate_attendance_percentage',
            'FUNCTION fn_calculate_vacation_days', 'FUNCTION fn_calculate_tenure',
            'PROCEDURE sp_employee_full_history', 'PROCEDURE sp_department_summary',
            'PROCEDURE sp_employee_ranking', 'PROCEDURE sp_monthly_attendance_report',
            'PROCEDURE sp_dashboard_stats', 'PROCEDURE sp_register_evaluation',
            'PROCEDURE sp_approve_vacation', 'PROCEDURE sp_request_vacation',
            'PROCEDURE sp_register_attendance', 'PROCEDURE sp_update_salary',
            'PROCEDURE sp_register_employee',
        ];
        foreach ($objects as $object) {
            DB::unprepared("DROP {$object} IF EXISTS");
        }
    }
};
