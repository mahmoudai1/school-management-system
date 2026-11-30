<?php
    require_once 'modules/userModel.php';
    $userObj = new user();
    $id = "";
    $password = "";

    if(isset($_POST['login']))
    {
        $id = (int)($_POST['id'] ?? 0);
        $password = $_POST['password'];
        $userObj->checkUserInDB($id, $password);
    }

    

?>