<?php
include("common.php");

$name = $_GET["name"];
$singles = read_singles("singles.txt");
$user = find_user($singles, $name);

top_part("Matches");
?>

<h1>Matches for <?= $name ?></h1>

<?php
foreach ($singles as $candidate) {
    if (is_match($user, $candidate)) {
        print_match($candidate);
    }
}

bottom_part();
?>