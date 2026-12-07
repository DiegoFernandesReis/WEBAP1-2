<?php

// TODO: output the numbers from 1 to 25
$numberMax=$_GET["numberMax"] ?? "";
for ($i = 1; $i <= $numberMax; $i++) {
    echo  '<ul><li>' . $i . "<br>" . '</li></ul>';
}
?>
