<?php
function text_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
$errName = $errEmail = $errDate = $errTime = "";
$nameValid = $emailValid = $dateValid = $timeValid = $isValid = false;
$message = "";
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = text_input($_POST['username']);
    $email = text_input($_POST['useremail']);
    $date = text_input($_POST['userdate']);
    $time = text_input($_POST['usertime']);
    if (empty($name)) {
        $errName = "* Name is obligatory";
        $nameValid = false;
        $isValid = false;
    } else {
        $errName = "";
        $nameValid = true;
        $isValid = true;
    }
    if (empty($email)) {
        $errEmail = "* Email is obligatory";
        $emailValid = false;
        $isValid = false;
    } else {
        $emailPattern = "/^[a-zA-Z0-9._%+-]+@(gmail\.com|outlook\.com|yahoo\.com|[a-zA-Z0-9._%+-](ma|org))$/";
        if ((preg_match($emailPattern, $email) == 0)) {
            $errEmail = "* Tape a correct email";
            $emailValid = false;
            $isValid = false;
        } else {
            $errEmail = "";
            $emailValid = true;
            $isValid = true;
        }
    }
    if (empty($date)) {
        $errDate = "* Date is obligatory";
        $dateValid = false;
        $isValid = false;
    } else {
        $errDate = "";
        $dateValid = true;
        $isValid = true;
    }
    if (empty($time)) {
        $errTime = "* Time is obligatory";
        $timeValid = false;
        $isValid = false;
    } else {
        $errTime = "";
        $timeValid = true;
        $isValid = true;
    }
}
$servername = "localhost";
$username = "root";
$password = "";
try {
    $conn = new PDO("mysql:host=$servername;dbname=booking_system", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    if ($isValid == true) {
        $sql = $conn->prepare("INSERT INTO reservations (name,email,userdate,usertime) VALUES (:name,:email,:userdate,:usertime);");
        $sql->bindParam(':name', $name);
        $sql->bindParam(':email', $email);
        $sql->bindParam(':userdate', $date);
        $sql->bindParam(':usertime', $time);
        $sql->execute();
        $message = "<div class='container mt-2 mb-2 p-3 bg-success text-light'>Saved Succefuly</div>";
    }
    else{
        $message = "<div class='container mt-2 mb-2 p-3 bg-info'>Welcome ! Tape your information</div>";
    }
} catch (PDOException $e) {
    $message = "<div class='container mt-2 mb-2 p-3 bg-danger'>Something is wrong in informations</div>";
}
$stmt = $conn -> query("SELECT * FROM reservations;");
$rows = $stmt -> fetchAll(PDO::FETCH_ASSOC);
