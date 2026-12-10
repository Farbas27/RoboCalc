<?php
$result = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $capacity = (float)
    $_POST["capacity"];
    $current = (float)
    $_POST["current"];
    if ($capacity > 0) {
        $result = round($capacity / $current, 2);
    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Battery Life Calculator</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>🔋 Battery Life Calculator</h1>

    <form method="POST">

        <label for="capacity">Battery Capacity (mAh)</label>
        <br>
        <input type="number" name="capacity" id="capacity" required>

        <br><br>

        <label for="current">Current Draw (mA)</label>
        <br>
        <input type="number" name="current" id="current" required>

        <br><br>

        <button type="submit">Calculate</button>

    </form>

    <?php if ($result !== null): ?>

        <h2>Estimated Runtime</h2>
        <p><?= $result ?> hours</p>

    <?php endif; ?>

</body>

</html>