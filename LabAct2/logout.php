<?php
session_start();
// destroy everything and return to login
session_unset();
session_destroy();
header('Location: login.php');
exit;
