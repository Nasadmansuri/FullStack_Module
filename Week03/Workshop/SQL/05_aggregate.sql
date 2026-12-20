-- Sikai | 5CS045 Week 3 | 05_aggregate.sql

-- How many files does each module have?
-- Expected: 6 rows: 4CS001 = 10, 4CS015 = 11, 4CS017 = 11,
--           4CS020 = 14, 4CS021 = 10, 4MM013 = 10.
SELECT m.module_code, m.title, COUNT(r.resource_id) AS file_count
FROM module AS m
LEFT JOIN week AS w ON w.module_id = m.module_id
LEFT JOIN resource AS r ON r.week_id = w.week_id
GROUP BY m.module_id, m.module_code, m.title
ORDER BY m.module_code;