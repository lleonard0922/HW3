<?php
include("common.php");

$name = $_POST["name"];
$gender = $_POST["gender"];
$age = $_POST["age"];
$personality = strtoupper($_POST["personality"]);
$os = $_POST["os"];
$min = $_POST["min"];
$max = $_POST["max"];

$new_user = "\n" . $name . "," . $gender . "," . $age . "," . $personality .
    "," . $os . "," . $min . "," . $max;

file_put_contents("singles.txt", $new_user, FILE_APPEND);

top_part("Sign Up");
?>

<h1>Thank you!</h1>

<p>Welcome to NerdLuv, <?= $name ?>!</p>

<p>Now <a href="matches.php">log in to see your matches!</a></p>

<?php
bottom_part();
?>