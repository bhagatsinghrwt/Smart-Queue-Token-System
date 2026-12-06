<?php
echo php_ini_loaded_file();
echo "<br>";
print_r(PDO::getAvailableDrivers());
?>