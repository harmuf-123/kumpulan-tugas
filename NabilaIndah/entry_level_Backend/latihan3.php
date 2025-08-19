<?php
echo "Perulangan for:<br>";
for ($i = 1; $i <= 10; $i++) {
    echo $i . " ";
}

echo "<br><br>";


echo "Perulangan while:<br>";
$i = 1;
while ($i <= 10) {
    echo $i . " ";
    $i++;
}

echo "<br><br>";

echo "Perulangan do...while:<br>";
$i = 1;
do {
    echo $i . " ";
    $i++;
} while ($i <= 10);
?>
