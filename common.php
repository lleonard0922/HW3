<?php

function top_part($title) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?= $title ?></title>
    <link href="nerdluv.css" type="text/css" rel="stylesheet">
</head>
<body>
    <div id="banner">
        <img src="nerdluv.png" alt="NerdLuv logo">
    </div>
<?php
}


function bottom_part() {
?>
    <p>
        This page is for single nerds to meet and date each other! Type in<br>
        your personal information and wait for the nerdly luv to begin!<br>
        Thank you for using our site.
    </p>

    <p>Results and page (C) Copyright NerdLuv Inc.</p>

    <p>
        <a href="index.php">
            <img src="back.gif" alt="back"> Back to front page
        </a>
    </p>

    <p>
        <a href="https://validator.w3.org/">
            <img src="html.png" alt="Valid HTML">
        </a>
        <a href="https://jigsaw.w3.org/css-validator/">
            <img src="css.png" alt="Valid CSS">
        </a>
    </p>
</body>
</html>
<?php
}

/*
 * Reads all singles from singles.txt into an array.
 */
function read_singles($filename) {
    $lines = file($filename, FILE_IGNORE_NEW_LINES);
    $singles = [];

    foreach ($lines as $line) {
        if (trim($line) !== "") {
            $singles[] = explode(",", $line);
        }
    }

    return $singles;
}

/*
 * Finds and returns one user record by name.
 */
function find_user($singles, $name) {
    foreach ($singles as $person) {
        if ($person[0] === $name) {
            return $person;
        }
    }

    return null;
}

/*
 * Returns true if two personality strings share at least one letter
 * at the same index.
 */
function personality_match($type1, $type2) {
    for ($i = 0; $i < strlen($type1); $i++) {
        if ($type1[$i] === $type2[$i]) {
            return true;
        }
    }

    return false;
}

/*
 * Returns true if the candidate is a compatible match.
 */
function is_match($user, $candidate) {
    $user_gender = $user[1];
    $user_age = (int) $user[2];
    $user_type = $user[3];
    $user_os = $user[4];
    $user_min = (int) $user[5];
    $user_max = (int) $user[6];

    $cand_gender = $candidate[1];
    $cand_age = (int) $candidate[2];
    $cand_type = $candidate[3];
    $cand_os = $candidate[4];
    $cand_min = (int) $candidate[5];
    $cand_max = (int) $candidate[6];

    return $user[0] !== $candidate[0] &&
        $user_gender !== $cand_gender &&
        $user_os === $cand_os &&
        $cand_age >= $user_min &&
        $cand_age <= $user_max &&
        $user_age >= $cand_min &&
        $user_age <= $cand_max &&
        personality_match($user_type, $cand_type);
}

/*
 * Prints one match block.
 */
function print_match($person) {
?>
    <div class="match">
        <p>
            <img src="user.jpg" alt="user">
            <?= $person[0] ?>
        </p>
        <ul>
            <li><strong>gender:</strong> <?= $person[1] ?></li>
            <li><strong>age:</strong> <?= $person[2] ?></li>
            <li><strong>type:</strong> <?= $person[3] ?></li>
            <li><strong>OS:</strong> <?= $person[4] ?></li>
        </ul>
    </div>
<?php
}
?>