-- Sikai | 5CS045 Week 3 | 02_seed.sql
-- Run after 01_schema.sql, once, on the empty tables.
-- Inserts parents first. No existing data is removed.

SET NAMES utf8mb4;

START TRANSACTION;

INSERT INTO semester (semester_id, semester_number, level_no) VALUES
(1, 1, 1), (2, 2, 1), (3, 3, 2), (4, 4, 2), (5, 5, 3), (6, 6, 3);

INSERT INTO module (module_id, semester_id, module_code, title, short_name, description, difficulty) VALUES
(1, 1, '4CS001', 'Introduction to Programming and Problem Solving', 'IPPS',
 'Build programming and problem-solving skills with introductory Python topics.', 'Beginner'),
(2, 1, '4CS015', 'Fundamentals of Computing', 'FoC',
 'Explore computing foundations through number representation and digital electronics.', 'Beginner'),
(3, 1, '4CS017', 'Internet Software Architecture', 'ISA',
 'Learn web technologies, from HTML and CSS basics to JavaScript.', 'Beginner'),
(4, 2, '4CS020', 'Interactive 3D Application', NULL,
 'Create interactive 3D applications and scenes with Unity.', 'Intermediate'),
(5, 2, '4CS021', 'Introduction to Object-Oriented Programming', 'OOP',
 'Learn object-oriented programming with Java, classes and objects.', 'Intermediate'),
(6, 2, '4MM013', 'Computational Mathematics', NULL,
 'Study sets, functions, graphs, equations and other mathematical foundations.', 'Intermediate');

INSERT INTO week (week_id, module_id, week_number, topic) VALUES
(1, 1, 1, 'Introduction to Python'),
(2, 1, 2, 'Data and Expression'),
(3, 1, 3, 'Control Structures'),
(4, 2, 1, 'Number and Data Representation'),
(5, 2, 2, 'Digital Electronics'),
(6, 2, 3, 'Combinational Circuit'),
(7, 3, 1, 'HTML Basic'),
(8, 3, 2, 'CSS Basic'),
(9, 3, 3, 'JS Basic I'),
(10, 4, 1, 'Introduction to Unity'),
(11, 4, 2, 'Models, Materials and Terrain'),
(12, 4, 3, 'Creating a Scene in Unity'),
(13, 5, 1, 'Introduction to Java'),
(14, 5, 2, 'Conditional Statements'),
(15, 5, 3, 'Array, Class and Objects'),
(16, 6, 1, 'Introduction to Module'),
(17, 6, 2, 'Set Theory, Relations, Function and Graph'),
(18, 6, 3, 'Equations and Inequalities');

INSERT INTO resource_type (resource_type_id, type_name) VALUES
(1, 'Lecture'), (2, 'Tutorial'), (3, 'Workshop'),
(4, 'Coursework'), (5, 'Report'), (6, 'General');

INSERT INTO resource (resource_id, week_id, resource_type_id, file_name) VALUES
(1, 1, 1, 'Lecture_1_Introduction.pdf'),
(2, 1, 2, 'Week-1_Tutorial_v1.1.pdf'),
(3, 1, 3, 'Workshop 1 - Problem Solving Skills.pdf'),
(4, 10, 1, 'Week01_Lecture_Game_Technology.pptx'),
(5, 10, 1, 'unity_What is Unity.pdf'),
(6, 10, 1, 'unity_Unity Editor.pptx'),
(7, 10, 1, 'unity_Fundamental Unity Concepts.pptx'),
(8, 10, 6, 'lec_Administration.pdf'),
(9, 10, 6, 'WelcomeToModule_v2.pdf'),
(10, 11, 1, 'Week02_Lecture_Game_Technology.pptx'),
(11, 11, 3, 'Unity_ws_Models and Materials_v2.pdf'),
(12, 11, 3, 'Unity_ws_Unity Terrain.pdf'),
(13, 12, 1, 'Week03_Lecture_Game_Technology.pptx'),
(14, 12, 3, 'Unity_ws_Creating a Scene in Unity Challenge_v2.pdf'),
(15, 12, 4, '4CS020_I2GT4SA - Coursework Assessment 2025_26_v1.0.pdf'),
(16, 12, 4, 'Coursework.pdf'),
(17, 12, 5, 'Report.pdf'),
-- 4CS015 (module 2)
(18, 4, 2, '4CS015 - Week1_Tutorial.docx'),
(19, 4, 3, '4CS015 -Week1_Workshop.docx.pdf'),
(20, 4, 1, 'week 1 lecture.pptx'),
(21, 5, 2, '4CS015-T1W2.pdf'),
(22, 5, 1, 'week 2 lecture.pdf'),
(23, 5, 1, 'week 2 lecture.pptx'),
(24, 5, 3, 'Workshop 2.docx'),
(25, 6, 3, 'FOC workshop week3.pdf'),
(26, 6, 6, 'How to install Logsim.docx'),
(27, 6, 1, 'lecture 3.pdf'),
(28, 6, 2, 'Tutorial 3.docx'),
-- 4CS017 (module 3)
(29, 7, 6, 'ISA REV JS 1,2,3.pdf'),
(30, 7, 6, 'ISA REVISION WEEK 1-2.pdf'),
(31, 7, 1, 'WEEK 1 - HTML Basics.pdf'),
(32, 7, 2, 'Week-1-tutorial.pdf'),
(33, 7, 3, 'Week-1-Workshop.docx'),
(34, 8, 2, 'Tutorial-2-CSSBasics.pdf'),
(35, 8, 1, 'WEEK 2.pdf'),
(36, 8, 3, 'Workshop-2-CSSBasics.docx'),
(37, 9, 2, 'Week 3 Tutorial Questions.docx'),
(38, 9, 1, 'WEEK 3.pdf'),
(39, 9, 3, 'Workshop 3 Questions.docx'),
-- 4CS021 (module 5)
(40, 13, 6, 'Installation.docx'),
(41, 13, 1, 'Lecture 1 .pptx'),
(42, 13, 2, 'Tutorial 1.pptx'),
(43, 13, 3, 'Workshop week1.docx'),
(44, 14, 1, 'Lecture2.pptx'),
(45, 14, 2, 'Tutorial 2.pptx'),
(46, 14, 3, 'Workshop_week2.docx'),
(47, 15, 1, 'Lecture3.pptx'),
(48, 15, 2, 'Tutorial_3.pptx'),
(49, 15, 3, 'Workshop_3.docx'),
-- 4MM013 (module 6)
(50, 16, 1, 'Lecture1.pdf'),
(51, 16, 2, 'Tutorial-1.pdf'),
(52, 16, 3, 'Workshop 1.pdf'),
(53, 16, 3, 'Workshop1.pdf'),
(54, 17, 1, '4MM013-Lec-2.pptx'),
(55, 17, 2, 'Tutorial-2.pdf'),
(56, 17, 3, 'Worskhop 2.pdf'),
(57, 18, 1, '4MM013-Lec-3.pptx'),
(58, 18, 2, 'Tutorial-3.pdf'),
(59, 18, 3, 'Workshop 3.pdf'),
-- 4CS001 weeks 2 and 3 (module 1)
(60, 2, 6, 'Python Instalation Tutorial.docx'),
(61, 2, 2, 'Tutorial 2 - Data and Expression.pptx'),
(62, 2, 1, 'Week 2  Data and Expression.pdf'),
(63, 2, 3, 'Workshop 2 - Data and Expression.docx'),
(64, 3, 2, 'Tutorial 3 - Selection Control.pptx'),
(65, 3, 1, 'Week 3- Control Statement.pdf'),
(66, 3, 3, 'Workshop 3 - Conditional Statement.docx');

INSERT INTO assessment (assessment_id, module_id, title) VALUES
(1, 4, 'Interactive 3D Application: coursework');

COMMIT;

-- Check. Expected: 6, 6, 18, 6, 66, 1
SELECT 'semester' AS table_name, COUNT(*) AS row_count FROM semester
UNION ALL SELECT 'module', COUNT(*) FROM module
UNION ALL SELECT 'week', COUNT(*) FROM week
UNION ALL SELECT 'resource_type', COUNT(*) FROM resource_type
UNION ALL SELECT 'resource', COUNT(*) FROM resource
UNION ALL SELECT 'assessment', COUNT(*) FROM assessment;