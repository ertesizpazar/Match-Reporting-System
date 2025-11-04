<?php
include 'includes/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $date = $_POST['match_date'];
  $name = $_POST['match_name'];
  $score = $_POST['score'];
  $stmt = $db->prepare("INSERT INTO matches (match_date, match_name, score) VALUES (:date, :name, :score)");
  $stmt->bindValue(':date', $date, SQLITE3_TEXT);
  $stmt->bindValue(':name', $name, SQLITE3_TEXT);
  $stmt->bindValue(':score', $score, SQLITE3_TEXT);
  $stmt->execute();
  header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <title>Admin Paneli</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <h1>🧠 Yeni Maç Ekle</h1>
  <form method="post">
    <label>Tarih:</label><br>
    <input type="date" name="match_date" required><br>
    <label>Maç Adı:</label><br>
    <input type="text" name="match_name" required><br>
    <label>Skor:</label><br>
    <input type="text" name="score" required><br>
    <button type="submit">Kaydet</button>
  </form>
  <a href="index.php">← Geri dön</a>
</body>
</html>
