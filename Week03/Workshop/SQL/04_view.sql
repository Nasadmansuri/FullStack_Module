-- Sikai | 5CS045 Week 3 | 04_view.sql

-- A reusable list of every file with its module, week and type
CREATE OR REPLACE VIEW v_module_resource AS
SELECT m.module_code, m.title AS module_title, w.week_number, w.topic,
       rt.type_name, r.file_name
FROM module AS m
INNER JOIN week AS w ON w.module_id = m.module_id
INNER JOIN resource AS r ON r.week_id = w.week_id
INNER JOIN resource_type AS rt ON rt.resource_type_id = r.resource_type_id;

-- Proof: which files does 4CS020 have? Expected: 14 rows.
SELECT module_code, week_number, topic, type_name, file_name
FROM v_module_resource
WHERE module_code = '4CS020'
ORDER BY week_number, type_name, file_name;