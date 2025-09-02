<?php
session_start();
if (!isset($_SESSION['user_id'])) {
     header('Location: ../controller/login.php');
    exit;
}

include 'db.php';

$message = $_GET['message'] ?? '';
$view = $_GET['view'] ?? 'welcome';

$db = new Database();
// Display the dashboard view
include '../views/dashboard_view_pegawai.php';
?>