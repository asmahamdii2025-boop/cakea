<?php
session_start();
session_destroy();
header('Location: pageG.php');
exit();
?>
