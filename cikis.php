<?php
require_once 'config.php';

session_unset();
session_destroy();

header("Location: giris.php?cikis=1");
exit();
?>
