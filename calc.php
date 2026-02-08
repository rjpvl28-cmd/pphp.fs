<?php 
    require_once 'cors.php';

    $raw = file_get_contents('php://input');
    $data =json_decode($raw, true);

    echo json_encode([
        // "result" => $_POST['a'] + $_GET['b']
        "result" => $data['a'] + $data['b']
    ]);


?>