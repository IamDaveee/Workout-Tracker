<?php
session_start();
require_once("dbh.inc.php");
header("Content-Type: application/json");

$input = json_decode(file_get_contents("php://input"), true);

$userId=$_SESSION["user_id"];
$presetName=$input["preset_name"];

function get_preset_info($pdo, $userId, $presetName){
    $query = "SELECT exercise_id, type, number_of_exercises, note FROM exercise WHERE user_id = :uid and name = :preset_name;";
    $stmt = $pdo->prepare($query);
    $stmt->bindValue(':uid', $userId, PDO::PARAM_INT);
    $stmt->bindParam(':preset_name', $presetName);
    $stmt->execute();

    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $response = [
        "exercise_id" => $row["exercise_id"],
        "user_id" => $userId,
        "name" => $presetName,
        "type" => $row["type"],
        "number_of_exercises" => $row["number_of_exercises"],
        "note" => $row["note"]
    ];
    echo json_encode($response);
}

get_preset_info($pdo, $userId, $presetName);