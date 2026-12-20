# Sikai: Normalization (Gate 1)

## Step 0: flat table (not normalized)

| module_code | title                                           | semester_number | level_no | week_number | topic                  | files (type)                                                                                                                  | assessment_title |
| ----------- | ----------------------------------------------- | --------------- | -------- | ----------- | ---------------------- | ----------------------------------------------------------------------------------------------------------------------------- | ---------------- |
| 4CS001      | Introduction to Programming and Problem Solving | 1               | 1        | 1           | Introduction to Python | Lecture_1_Introduction.pdf (Lecture), Week-1_Tutorial_v1.1.pdf (Tutorial), Workshop 1 - Problem Solving Skills.pdf (Workshop) | NULL             |
| 4CS001      | Introduction to Programming and Problem Solving | 1               | 1        | 2           | Data and Expression    | NULL                                                                                                                          | NULL             |

The flat table would also hold short_name, description and difficulty (left out here to keep it readable).

## 1NF: one value per cell

**Violation:** `files (type)` holds a list of files and types.

**Fix:** one row per file, with separate `file_name` and `type_name` columns. A file row is identified by (module_code, week_number, file_name).

- Rule: every column holds a single atomic value.
- Without it: you cannot reliably search, count or update one file inside a list.

## 2NF: depend on the whole key

**Violations** (key: module_code, week_number, file_name):

| Columns                                                                                 | Depend only on           |
| --------------------------------------------------------------------------------------- | ------------------------ |
| title, short_name, description, difficulty, semester_number, level_no, assessment_title | module_code              |
| topic                                                                                   | module_code, week_number |

**Fix:** split into `module`, `week`, `resource` and `assessment`.

- Rule: a non-key column depends on the whole composite key, not part of it.
- Without it: a module title repeats on every file row, and a week with no files cannot be stored because file_name is part of the key.

## 3NF: no dependency through another non-key column

**Violation:** module_code → semester_number → level_no.

**Fix:** `semester(semester_id, semester_number, level_no)`; `module` keeps only `semester_id`.

- Rule: non-key columns depend on the key, not on other non-key columns.
- Without it: the level repeats on every module, two rows could disagree, and semesters 3 to 6 (no modules yet) could not be recorded.

## Design choices (not required by the normal forms)

**resource_type table**

- Choice: each type name is stored once and referenced by ID.
- Without it: spellings such as "Lecture" and "lecture" could drift, and an unused type could not be listed.

**Surrogate IDs** (`module_id` and so on)

- Choice: short numeric keys, with `UNIQUE` on the real identifiers such as module_code.
- Without the UNIQUE rules: the same module or week could be entered twice.

**difficulty stays in module**

- Choice: it is treated as a property of each module.
- Note: in today's data it matches the semester. If it ever became a fixed rule per semester, 3NF would move it to `semester`.

## Final tables

Every column is NOT NULL except `short_name`.

| Table         | Column           | Type                              | Key                                  |
| ------------- | ---------------- | --------------------------------- | ------------------------------------ |
| semester      | semester_id      | TINYINT UNSIGNED, auto increment  | PK                                   |
|               | semester_number  | TINYINT UNSIGNED                  | UNIQUE                               |
|               | level_no         | TINYINT UNSIGNED                  |                                      |
| module        | module_id        | SMALLINT UNSIGNED, auto increment | PK                                   |
|               | semester_id      | TINYINT UNSIGNED                  | FK → semester                        |
|               | module_code      | CHAR(6)                           | UNIQUE                               |
|               | title            | VARCHAR(100)                      |                                      |
|               | short_name       | VARCHAR(10), NULL allowed         |                                      |
|               | description      | VARCHAR(255)                      |                                      |
|               | difficulty       | VARCHAR(20)                       |                                      |
| week          | week_id          | SMALLINT UNSIGNED, auto increment | PK                                   |
|               | module_id        | SMALLINT UNSIGNED                 | FK → module, UNIQUE with week_number |
|               | week_number      | TINYINT UNSIGNED                  |                                      |
|               | topic            | VARCHAR(100)                      |                                      |
| resource_type | resource_type_id | TINYINT UNSIGNED, auto increment  | PK                                   |
|               | type_name        | VARCHAR(20)                       | UNIQUE                               |
| resource      | resource_id      | INT UNSIGNED, auto increment      | PK                                   |
|               | week_id          | SMALLINT UNSIGNED                 | FK → week, UNIQUE with file_name     |
|               | resource_type_id | TINYINT UNSIGNED                  | FK → resource_type                   |
|               | file_name        | VARCHAR(255)                      |                                      |
| assessment    | assessment_id    | SMALLINT UNSIGNED, auto increment | PK                                   |
|               | module_id        | SMALLINT UNSIGNED                 | FK → module                          |
|               | title            | VARCHAR(150)                      |                                      |

## Relationships (all one-to-many)

- semester → module
- module → week
- module → assessment
- week → resource
- resource_type → resource
