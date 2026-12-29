<?= PHP_VERSION ?>.
<?php
include 'ateliers/c/db.php';
echo '<br>' . db()->query('select count(*) as tot from velos')->fetchAll()['0']['tot'];
?>

