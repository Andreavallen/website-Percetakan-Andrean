USE percetakan_andrean_v2;

START TRANSACTION;

INSERT INTO users (
  username,
  email,
  password,
  nama_lengkap,
  no_telepon,
  role,
  status
)
SELECT
  CONCAT('pelanggan_', p.id),
  CASE
    WHEN NULLIF(TRIM(p.email), '') IS NOT NULL
      AND NOT EXISTS (
        SELECT 1
        FROM users u_email
        WHERE u_email.email = TRIM(p.email)
      )
    THEN TRIM(p.email)
    ELSE CONCAT('pelanggan.', p.id, '@percetakan.local')
  END,
  '$2y$10$yDS2XgXtZhDmkHRpMk1ReuPRuzB1iS89FsM7fAwpKOFpz5lEMj6.C',
  p.nama_pemilik,
  NULLIF(TRIM(p.no_telepon), ''),
  'user',
  p.status
FROM pelanggan p
WHERE NOT EXISTS (
    SELECT 1
    FROM users u_linked
    WHERE u_linked.id = p.user_id
  )
  AND NOT EXISTS (
    SELECT 1
    FROM users u
    WHERE u.username = CONCAT('pelanggan_', p.id)
  );

UPDATE pelanggan p
JOIN users u ON u.username = CONCAT('pelanggan_', p.id)
SET p.user_id = u.id
WHERE NOT EXISTS (
  SELECT 1
  FROM users u_linked
  WHERE u_linked.id = p.user_id
);

COMMIT;

SELECT
  p.id AS pelanggan_id,
  p.nama_pemilik,
  u.username,
  u.email,
  'pelanggan123' AS password_awal
FROM pelanggan p
JOIN users u ON u.id = p.user_id
WHERE u.username LIKE 'pelanggan_%'
ORDER BY p.id;