<?php
include 'add_reserv.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP : Reservation</title>
    <link rel="shortcut icon" href="icons8-réservation-96.png" type="image/x-icon">
    <link rel="stylesheet" href="bootstrap.min.css">
</head>
<style>
    body {
        margin: 0;
        font-weight: 700;
        color: black;
        background-color:lightgrey;
    }

    h1 {
        font-weight: bolder;
    }

    h1,
    p {
        text-align: center;
    }

    span {
        color: red;
    }

    .btn {
        font-weight: 700;
    }
</style>

<body>
    <div class="container mt-3 mb-3">
        <h1>Booking System <img src="icons8-evénement-accepté.gif" width="40px" height="auto"></h1>
        <p>Tape all informations</p>
        <form action="" method="post" value="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
            <div class="mt-2 mb-2">
                <label for="userName" class="form-label">Name :</label>
                <input type="text" id="userName" name="username" class="form-control" placeholder="Tape your name ..." value="<?php if ($nameValid == true) {
                                                                                                                                    echo htmlspecialchars($name);
                                                                                                                                } ?>">
                <span><?php echo $errName; ?></span>
            </div>
            <div class="mt-2 mb-2">
                <label for="userEmail" class="form-label">Email :</label>
                <input type="email" name="useremail" id="userEmail" class="form-control" placeholder="Tape your email ...." value="<?php if ($emailValid == true) {
                                                                                                                                        echo htmlspecialchars($email);
                                                                                                                                    } ?>">
                <span><?php echo $errEmail; ?></span>
            </div>
            <div class="mt-2 mb-2">
                <label for="userDate" class="form-label">Date :</label>
                <input type="date" name="userdate" id="userDate" class="form-control" value="<?php if ($dateValid == true) {
                                                                                                    echo htmlspecialchars($date);
                                                                                                } ?>" min="<?php $d = date("Y-m-d");
                                                                                    if ($date < $d) {
                                                                                        $errDate = "* Tape a date superior at $d";
                                                                                    } else {
                                                                                        $errDate = "";
                                                                                    } ?>">
                <span><?php echo $errDate; ?></span>
            </div>
            <div class="mt-2 mb-2">
                <label for="userTime" class="form-label">Time :</label>
                <input type="time" name="usertime" id="userTime" class="form-control" value="<?php if ($timeValid == true) {
                                                                                                    echo htmlspecialchars($time);
                                                                                                } ?>">
                <span><?php echo $errTime; ?></span>
            </div>
            <div class="mt-2 mb-2">
                <button type="submit" class="btn btn-primary w-100">Add</button>
            </div>
            <div class="mt-2 mb-2 text-center">
                <a href="reservations.php">Reservations</a>
            </div>
        </form>
        <?php echo $message; ?>
    </div>

    <script src="bootstrap.bundle.min.js"></script>
</body>

</html>