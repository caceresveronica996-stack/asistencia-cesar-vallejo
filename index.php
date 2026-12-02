<?php
require_once __DIR__ . '/app.php';
go(signed_in() ? 'dashboard.php' : 'login.php');
