<?php
include 'includes/db.php';
$result = $db->query("SELECT * FROM matches ORDER BY match_date DESC");
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <title>Maç Raporları</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <h1>⚽ Maç Raporları</h1>
  <table>
    <tr><th>Tarih</th><th>Maç</th><th>Skor</th></tr>
    <?php while ($row = $result->fetchArray()) { ?>
      <tr>
        <td><?= $row['match_date'] ?></td>
        <td><?= htmlspecialchars($row['match_name']) ?></td>
        <td><?= htmlspecialchars($row['score']) ?></td>
      </tr>
    <?php } ?>
  </table>
  <a href="admin.php">Admin Paneli</a>
</body>
</html>
