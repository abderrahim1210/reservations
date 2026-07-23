<?php
include "add_reserv.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservations List</title>
    <link rel="shortcut icon" href="icons8-réservation-96.png" type="image/x-icon">
    <link rel="stylesheet" href="bootstrap.min.css">
</head>
<style>
    body{margin: 0;font-weight: 700;}

    h1{
        text-align: center;
        font-weight: bolder;
    }
</style>
<body class="bg-light">

    <div class="container mt-3 mb-3">
        <h1>Reservations List</h1>
        <table border="1" class="table table-bordered table-striped mt-3 mb-3">
            <tr>
                <td>ID</td>
                <td>Name</td>
                <td>Email</td>
                <td>Date</td>
                <td>Time</td>
                <td>Created At</td>
            </tr>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']); ?></td>
                    <td><?= htmlspecialchars($row["name"]); ?></td>
                    <td><?= htmlspecialchars($row["email"]); ?></td>
                    <td><?= htmlspecialchars($row["userdate"]); ?></td>
                    <td><?= htmlspecialchars($row["usertime"]); ?></td>
                    <td><?= htmlspecialchars($row["created_at"]); ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <script src="bootstrap.bundle.min.js"></script>
</body>

</html>