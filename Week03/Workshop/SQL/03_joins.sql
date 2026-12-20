-- Sikai | 5CS045 Week 3 | 03_joins.sql (run after 02_seed.sql)
-- Tip: run one query at a time. phpMyAdmin shows only the last result of a batch.

-- Q1 INNER JOIN: which files belong to which module and week?
-- Expected: 66 rows (every week has files).
SELECT m.module_code, m.title, w.week_number, w.topic, rt.type_name, r.file_name
FROM module AS m
INNER JOIN week AS w ON w.module_id = m.module_id
INNER JOIN resource AS r ON r.week_id = w.week_id
INNER JOIN resource_type AS rt ON rt.resource_type_id = r.resource_type_id
ORDER BY m.module_code, w.week_number, r.resource_id;

-- Q2 INNER JOIN: which semesters have modules?
-- Expected: 6 rows (semesters 1 and 2 only).
SELECT s.semester_number, s.level_no, m.module_code, m.title
FROM semester AS s
INNER JOIN module AS m ON m.semester_id = s.semester_id
ORDER BY s.semester_number, m.module_code;

-- Q3 LEFT JOIN: every semester, with its modules if it has any
-- Expected: 10 rows = the 6 above + semesters 3, 4, 5, 6 with NULL module data.
SELECT s.semester_number, s.level_no, m.module_code, m.title
FROM semester AS s
LEFT JOIN module AS m ON m.semester_id = s.semester_id
ORDER BY s.semester_number, m.module_code;

-- Q4 INNER JOIN: which modules have an assessment?
-- Expected: 1 row (4CS020).
SELECT m.module_code, m.title, a.title AS assessment_title
FROM module AS m
INNER JOIN assessment AS a ON a.module_id = m.module_id
ORDER BY m.module_code;

-- Q5 LEFT JOIN: every module, with its assessment if it has one
-- Expected: 6 rows. 4CS020 shows its assessment; the other five show NULL.
SELECT m.module_code, m.title, a.title AS assessment_title
FROM module AS m
LEFT JOIN assessment AS a ON a.module_id = m.module_id
ORDER BY m.module_code;