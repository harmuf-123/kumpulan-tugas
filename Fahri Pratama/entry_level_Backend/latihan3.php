<?php
echo "<h3>Perulangan for</h3>";
for ($i = 1; $i <= 10; $i++) {
    echo $i . " ";
}
echo "<h3>Perulangan while</h3>";
$i = 1;
while ($i <= 10) {
    echo $i . " ";
    $i++;
}
echo "<h3>Perulangan do while</h3>";
$i = 1;
do {
    echo $i . " ";
    $i++;
} while ($i <= 10);
?>
