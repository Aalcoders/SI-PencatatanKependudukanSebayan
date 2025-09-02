<?php
session_start();
require_once '../controller/db.php';
require_once '../models/User.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $db = new Database();
    $userModel = new User($db);

    $query = $db->connection->prepare("DELETE FROM users WHERE id = ?");
    $query->bind_param("i", $id);
    $result = $query->execute();

    $_SESSION['status'] = $result ? 'hapus_sukses' : 'hapus_gagal';
}

header('Location: ../controller/pengguna.php');
exit;
