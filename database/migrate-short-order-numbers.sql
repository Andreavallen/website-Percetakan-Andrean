CREATE TABLE IF NOT EXISTS notifications (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  order_id INT UNSIGNED NULL,
  type VARCHAR(40) NOT NULL DEFAULT 'payment_reminder',
  title VARCHAR(160) NOT NULL,
  message TEXT NOT NULL,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_notifications_user (user_id, is_read, created_at),
  CONSTRAINT fk_notifications_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_notifications_order FOREIGN KEY (order_id) REFERENCES pesanan(id) ON DELETE SET NULL
) ENGINE=InnoDB;

START TRANSACTION;

UPDATE activity_logs AS a
JOIN pesanan AS p
  ON LOCATE(
    BINARY CONCAT(' ', p.no_pesanan, ' '),
    BINARY CONCAT(' ', a.action_text, ' ')
  ) > 0
SET a.action_text = REPLACE(BINARY a.action_text, BINARY p.no_pesanan, BINARY CONCAT('ORD-', p.id));

UPDATE notifications AS n
JOIN pesanan AS p
  ON LOCATE(
    BINARY CONCAT(' ', p.no_pesanan, ' '),
    BINARY CONCAT(' ', n.message, ' ')
  ) > 0
SET n.message = REPLACE(BINARY n.message, BINARY p.no_pesanan, BINARY CONCAT('ORD-', p.id));

UPDATE pesanan
SET no_pesanan = CONCAT('TMP-', UUID());

UPDATE pesanan
SET no_pesanan = CONCAT('ORD-', id);

COMMIT;
