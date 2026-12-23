<?php

require __DIR__ . '/connect.php';

$stmt = $pdo->query('SELECT * FROM exam_snacks ORDER BY snackID DESC');
$exam_snacks = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Home page</title>
</head>
<body>

<h1>All the available snacks</h1>
<a href="add.php">Add New snacks</a>

<table>
    <tr>
        <th>snackId</th>
        <th>snackName</th>
        <th>Price</th>
    </tr>
    <?php foreach ($exam_snacks as $row): ?>
        <tr>
            <td><?= (int) $row['snackID'] ?></td>
            <td><?= htmlspecialchars($row['snackName']) ?></td>
            <td><?= htmlspecialchars($row['Price']) ?></td>
        </tr>
    <?php endforeach; ?>

</table>

</body>
</html> 