<?php

// TODO: output the numbers from 1 to 25
$numberMax=$_GET["numberMax"] ?? "";

$missing = $_GET["missing"] ?? "";

if($missing === ""){
    echo "Please enter a number !";
    exit;
}
echo "Hello" . htmlspecialchars($missing) . ", number: $numberMax";

for ($i = 1; $i <= $numberMax; $i++) {
    echo  '<ul><li>' . $i . "<br>" . '</li></ul>';
}
?>
