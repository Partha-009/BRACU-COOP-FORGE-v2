<?php
require_once(__DIR__ . '/DBconnect.php'); // connect + start session
session_unset();
session_destroy();
header("Location: index.php?msg=logout");
exit();
?>
