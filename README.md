# Online Exam System (HTML + CSS + JavaScript + PHP + MySQL)

## Run it (XAMPP)
1. Install XAMPP, open its control panel and start **Apache** and **MySQL**.
2. Copy this whole folder to `C:\xampp\htdocs\exam-system`.
3. Open http://localhost/phpmyadmin -> **Import** -> choose `database.sql` -> Go.
   This creates the `exam_db` database, 3 tables and 10 sample questions.
4. If your MySQL has a password, edit `config.php`.
5. Open http://localhost/exam-system/ , click **Create an account**, then login.

## Files
| File | Purpose |
|---|---|
| database.sql | tables: users, questions, results + sample questions |
| config.php | DB settings, exam length, helper functions |
| login.php / register.php / logout.php | accounts (passwords are hashed) |
| instructions.php | rules page with START button |
| exam.php | picks random questions, shows them one at a time with a timer |
| submit.php | scores answers on the server and saves the result |
| result.php | shows score and your recent attempts |
| style.css | styling |

## Changing things
- Number of questions / time: `EXAM_QUESTIONS`, `EXAM_SECONDS` in `config.php`.
- Add questions: insert rows into the `questions` table (`correct` is 1-4).
