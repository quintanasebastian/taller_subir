<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$_SESSION = [];

require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/controller.php';
