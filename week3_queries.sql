USE `np03cy4a250018`;

-- INNER JOIN: only courses that have resources
SELECT c.title, r.resource_title
FROM Courses c
INNER JOIN Learning_Resources r ON c.course_id = r.course_id;

-- LEFT JOIN: all courses, NULL where there is no resource
SELECT c.title, r.resource_title
FROM Courses c
LEFT JOIN Learning_Resources r ON c.course_id = r.course_id;

-- View: courses with their resources and level
CREATE VIEW courseResources AS
SELECT c.title, l.level_name, r.resource_title, r.resource_type
FROM Courses c
JOIN Levels l ON c.level_id = l.level_id
JOIN Learning_Resources r ON c.course_id = r.course_id;

SELECT * FROM courseResources;

-- COUNT + GROUP BY: number of resources for each course
SELECT c.title, COUNT(r.resource_id) AS ResourceCount
FROM Courses c
LEFT JOIN Learning_Resources r ON c.course_id = r.course_id
GROUP BY c.title;

-- CTE: courses that have no resources
WITH ResourceCounts AS (
  SELECT c.title, COUNT(r.resource_id) AS ResourceCount
  FROM Courses c
  LEFT JOIN Learning_Resources r ON c.course_id = r.course_id
  GROUP BY c.title
)
SELECT title
FROM ResourceCounts
WHERE ResourceCount = 0;
