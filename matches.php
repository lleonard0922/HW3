<?php
include("common.php");
top_part("Matches");
?>

<form action="matches-submit.php" method="get">
    <fieldset>
        <legend>Returning User:</legend>

        <div>
            <strong>Name:</strong>
            <input type="text" name="name" size="16">
        </div>

        <div>
            <input type="submit" value="View My Matches">
        </div>
    </fieldset>
</form>

<?php
bottom_part();
?>