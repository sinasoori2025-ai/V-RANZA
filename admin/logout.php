<?php require __DIR__.'/../config/config.php'; unset($_SESSION['vz_admin']); session_regenerate_id(true); header('Location: login.php'); exit;
