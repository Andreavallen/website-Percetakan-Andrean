<?php

declare(strict_types=1);

function record_activity(mysqli $conn, int $userId, string $userName, string $action, string $category = 'Sistem', string $status = 'Berhasil'): void
{
  $stmt = $conn->prepare('INSERT INTO activity_logs (user_id, user_name, action_text, category, status) VALUES (?, ?, ?, ?, ?)');
  if ($stmt) {
    $stmt->bind_param('issss', $userId, $userName, $action, $category, $status);
    $stmt->execute();
  }
}
