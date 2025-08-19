<?php
echo "<h3>for:</h3>";
for ($i = 1; $i <= 10; $i++) {
    echo $i . " ";
}
?>

<?php
echo "<h3>while:</h3>";
$i = 1;
while ($i <= 10) {
    echo $i . " ";
    $i++;
}
?>

<?php
echo "<h3>do while:</h3>";
$i = 1;
do {
    echo $i . " ";
    $i++;
} while ($i <= 10);
?>
