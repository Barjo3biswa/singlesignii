<?php
session_start();
include "constants.php";
// var_dump($_SESSION);
require_once __DIR__ . '/CentralAuthPasswordManager.php';
// DB connection
$pdo = new PDO("pgsql:host=" . VERIFY_USER_DB_HOST . ";port=" . VERIFY_USER_DB_PORT . ";dbname=" . CENTRAL_AUTH, "postgres", "postgres");
// Init manager
$pm = new CentralAuthPasswordManager($pdo);
if(empty($_POST['user_name'])){
        echo json_encode([
            "result" => false,
            "msg" => "User name not found..!"
        ]);
        exit;
}  
if(empty($_POST['fp_new_password'])){
    echo json_encode([
        "result" => false,
        "msg" => "Please Enter The New Password..!"
    ]);
    exit;
}  
if(empty($_POST['fp_confirm_new_password'])){
    echo json_encode([
        "result" => false,
        "msg" => "Please Enter The Confirm New Password..!"
    ]);
    exit;
}  
if(empty($_POST['fpcaptcha'])){
    echo json_encode([
        "result" => false,
        "msg" => "Please Enter The Captcha..!"
    ]);
    exit;
}
if($_POST['fpcaptcha']!=$_SESSION['my_captcha']){
    $errors['captcha']=" ";
    echo json_encode([
        "result" => false,
        "msg" => "Captcha Mismatched, Please Enter The Captcha Correctly..!"
    ]);
    exit;
}
if($_POST['user_name'] != $_SESSION['user_name']){
    echo json_encode([
        "result" => false,
        "msg" => "User name not matched..!"
    ]);
    exit;
}
// Run update
$response = $pm->updatePassword($_SESSION['user_name'], $_POST['fp_new_password'], $_SESSION['credentials']['mobile']);
// Return JSON
echo json_encode($response);