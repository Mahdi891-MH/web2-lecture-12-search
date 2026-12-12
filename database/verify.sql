USE webdev2_lecture12;
DESCRIBE students;
SHOW INDEX FROM students;
SELECT * FROM students ORDER BY id;

DESCRIBE users;
SHOW INDEX FROM users;
SELECT id, name, email, role, created_at FROM users ORDER BY id;

DESCRIBE articles;
SHOW INDEX FROM articles;
SELECT COUNT(*) AS article_count FROM articles;
