<?php 
require __DIR__.'/connect.php';  

$snackName = '';
$Price = '';
$errors = []; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $snackName  = trim($_POST['snackName'] ?? '');
    $priceRaw  = trim($_POST['Price'] ?? '');
    $Price     = filter_var($priceRaw, FILTER_VALIDATE_FLOAT);


if ($snackName === '' || strlen($snackName) > 100) {
  $errors = "please enter valid name";
}

if ($Price === false || $Price < 0) {
  $errors = "Please enter valid number";
} 


 if (empty($errors)) {
        $stmt = $pdo->prepare('INSERT INTO exam_snacks (snackName, Price) Values (?, ?)');
        $stmt->execute([$snackName, $Price]);
        header('Location: index.php');
        exit;
    }
}


?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Add Snack</title>
</head>
<body>


<?php if (!empty($errors)): ?>
    <ul>
        <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post">
    <p>
        <label for="snackName">Enter snack name</label><br>
        <input type="text" id="snackName" name="snackName" value="<?= htmlspecialchars($snackName) ?>">
    </p>

    <p>
        <label for="Price">Enter price</label><br>
        <input type="number" step="0.01" id="Price" name="Price" value="<?= htmlspecialchars($Price) ?>">
    </p>

    <p>
        <button type="submit">Save</button>
        <a href="index.php">Cancel</a>
    </p>
</form>
</body>
</html>
