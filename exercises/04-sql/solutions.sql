-- Écrivez ici vos requêtes SQL.
/* Question 1 */

SELECT
  p.id,
  p.name,
  SUM(oi.quantity) AS total_sold
FROM
  products p
  JOIN order_items oi ON oi.product_id = p.id
  JOIN orders o ON o.id = oi.order_id
WHERE
  o.created_at >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
GROUP BY
  p.id, p.name
ORDER BY
  total_sold DESC
LIMIT 5;


/* Question 2 */
-- Chiffre d'affaires par jour sur les 14 derniers jours (même s'il est 0)
WITH days AS (
  SELECT CURDATE() - INTERVAL seq DAY AS day
  FROM (
    SELECT 0 AS seq UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4
    UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9
    UNION ALL SELECT 10 UNION ALL SELECT 11 UNION ALL SELECT 12 UNION ALL SELECT 13
  ) AS seqs
)
SELECT
  days.day,
  COALESCE(SUM(oi.qty * p.price), 0) AS total_sales
FROM days
LEFT JOIN orders o ON DATE(o.created_at) = days.day
LEFT JOIN order_items oi ON oi.order_id = o.id
LEFT JOIN products p ON p.id = oi.product_id
GROUP BY days.day
ORDER BY days.day DESC;

/* Question 3 */

-- Top 5 des utilisateurs par dépenses totales, avec email et total (desc)
SELECT u.email, SUM(oi.qty * p.price) AS total_spent
FROM users u
JOIN orders o ON o.user_id = u.id
JOIN order_items oi ON oi.order_id = o.id
JOIN products p ON p.id = oi.product_id
GROUP BY u.id, u.email
ORDER BY total_spent DESC
LIMIT 5;
