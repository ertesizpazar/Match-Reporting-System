<?php
$db = new SQLite3(__DIR__ . '/../database.sqlite');
$db->exec("CREATE TABLE IF NOT EXISTS matches (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  match_date TEXT,
  match_name TEXT,
  score TEXT
)");
?>
