USE webdev2_lecture12;
-- Lab 2: name only (illustrative SQL; the PHP uses bound parameters).
SELECT id, name, email, department FROM students WHERE name LIKE '%Ahmad%';
-- Labs 3 and 4: group the OR conditions before applying the exact filter.
SELECT id, name, email, department FROM students
WHERE (name LIKE '%Computer%' OR email LIKE '%Computer%' OR department LIKE '%Computer%')
AND department = 'Computer Science';
-- Lab 6: the full-text index is created by schema.sql.
SELECT title, MATCH(title, body) AGAINST ('database security' IN NATURAL LANGUAGE MODE) AS relevance
FROM articles WHERE MATCH(title, body) AGAINST ('database security' IN NATURAL LANGUAGE MODE) > 0
ORDER BY relevance DESC, id ASC;
-- Lab 7: compare results and record actual titles and counts.
SELECT title FROM articles WHERE MATCH(title, body) AGAINST ('+database +security' IN BOOLEAN MODE) > 0;
SELECT title FROM articles WHERE MATCH(title, body) AGAINST ('+database -security' IN BOOLEAN MODE) > 0;
SELECT title FROM articles WHERE MATCH(title, body) AGAINST ('databas*' IN BOOLEAN MODE) > 0;
