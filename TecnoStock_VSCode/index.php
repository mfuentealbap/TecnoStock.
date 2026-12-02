<?php
require_once __DIR__ . '/includes/bootstrap.php';
redirigir(!empty($_SESSION['usuario_id']) ? 'dashboard.php' : 'login.php');
