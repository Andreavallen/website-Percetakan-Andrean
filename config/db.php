<?php

declare(strict_types=1);

const DB_HOST = 'localhost';
const DB_NAME = 'percetakan_andrean_v2';
const DB_USER = 'root';
const DB_PASSWORD = '';

$conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
if ($conn->connect_error) {
  http_response_code(500);
  die('Koneksi database gagal.');
}
$conn->set_charset('utf8mb4');
