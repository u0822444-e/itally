<?php
require_once __DIR__ . '/../app/bootstrap.php';
if (!current_user()) { header('Location: ' . base_url('login')); exit; }
header('Location: ' . base_url('dashboard')); exit;
