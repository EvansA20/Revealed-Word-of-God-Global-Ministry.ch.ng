<?php
require_once __DIR__ . '/common.php';

session_unset();
session_destroy();

header('Location: login.php');
exit;
