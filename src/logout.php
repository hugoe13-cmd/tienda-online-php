<?php
require_once '/home/app/vendor/autoload.php';
require_once __DIR__ . '/services/SessionService.php';

use services\SessionService;

$session = SessionService::getInstance();
$session->logout();

header('Location: login.php');
exit;
