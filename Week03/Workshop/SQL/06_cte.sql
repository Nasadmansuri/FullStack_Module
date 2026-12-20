-- Sikai | 5CS045 Week 3 | 06_cte.sql

-- For each module, how many of its weeks have files, and how many files?
-- Expected: 6 rows, 3 weeks each, all 3 with files. total_files:
--           4CS001 = 10, 4CS015 = 11, 4CS017 = 11, 4CS020 = 14,
--           4CS021 = 10, 4MM013 = 10.
WITH week_file_count AS (
  SELECT w.week_id, w.module_id, COUNT(r.resource_id) AS file_count
  FROM week AS w
  LEFT JOIN resource AS r ON r.week_id = w.week_id
  GROUP BY w.week_id, w.module_id
)
SELECT m.module_code, m.title,
       COUNT(c.week_id) AS total_weeks,
       SUM(CASE WHEN c.file_count > 0 THEN 1 ELSE 0 END) AS weeks_with_files,
       SUM(c.file_count) AS total_files
FROM module AS m
INNER JOIN week_file_count AS c ON c.module_id = m.module_id
GROUP BY m.module_id, m.module_code, m.title
ORDER BY m.module_code;