<?php

echo "for:<br>";
for ($i = 1; $i <= 10; $i++) {
    echo $i . " ";
}
echo "<br>";

echo "while:<br>";
$i = 1;
while ($i <= 10) {
    echo $i . " ";
    $i++;
}

echo "<br>";

echo "do while:<br>";
$i = 1;
do {
    echo $i . " ";
    $i++;
} while ($i <= 10);
?>
