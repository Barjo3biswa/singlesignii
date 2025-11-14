<?php
session_start();
include "constants.php";
require_once "CentralAuthPasswordManager.php";
// DB connection
$pdo = new PDO("pgsql:host=" . VERIFY_USER_DB_HOST . ";port=" . VERIFY_USER_DB_PORT . ";dbname=" . CENTRAL_AUTH, "postgres", "postgres");
$pm = new CentralAuthPasswordManager($pdo);
if (empty($_POST['new_password'])){
	echo json_encode([
        "result" => false,
        "msg" => "Password is required."
    ]);
    exit;
}
if (empty($_POST['confirm_new_password'])){
	echo json_encode([
        "result" => false,
        "msg" => "Confirm New Password is required."
    ]);
    exit;
}
if (empty($_POST['mobile_no'])){
	echo json_encode([
        "result" => false,
        "msg" => "Mobile No is required."
    ]);
    exit;
}
if($_POST['new_password'] != $_POST['confirm_new_password']){
    echo json_encode([
        "result" => false,
        "msg" => "New Password And Confirm New Password Mismatched..!"
    ]);
    exit;
}
// Run update
// var_dump($_SESSION);die;
$response = $pm->updatePassword($_SESSION['user_name'], $_POST['new_password'], $_POST['mobile_no']);
// Return JSON
echo json_encode($response);
