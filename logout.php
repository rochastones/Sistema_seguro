<?php
require_once 'config/seguranca.php';
$seguranca->fazerLogout();
header('Location: index.php');
exit;
?>