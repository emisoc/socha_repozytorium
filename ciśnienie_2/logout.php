<?php
require_once dirname(__FILE__) . '/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

session_unset();
session_destroy();

include _ROOT_PATH . '/login_view.php';
?>