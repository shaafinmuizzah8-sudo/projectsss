<?php
require_once __DIR__ . '/Auth.php';

Auth::logout();

header('Location: views/auth/login.php');
exit;
