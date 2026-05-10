<?php
session_start(); //Getting session details like user_id
require_once("dbh.inc.php"); //getting access to the database --> $pdo
header("Content-Type: application/json"); //important for AJAX

$input = json_decode(file_get_contents("php://input"), true); //reciving the data from app.js (line 119) and converting it to an array

$userId=$_SESSION["user_id"]; //getting the user_id from the session so we can browse the database
$presetName=$input["preset_name"]; //getting the desired preset name

function get_preset_info($pdo, $userId, $presetName){ //function to get the preset info from the database ($pdo is the database connection)
    $query = "SELECT exercise_id, type, number_of_exercises, note FROM exercise WHERE user_id = :uid and name = :preset_name;"; //SQL query with aliases (:uid, :preset_name)
    $stmt = $pdo->prepare($query); //preparing the query
    $stmt->bindValue(':uid', $userId, PDO::PARAM_INT); //bining the aliases
    $stmt->bindParam(':preset_name', $presetName); //bining the aliases
    $stmt->execute(); //executing the query

    $row = $stmt->fetch(PDO::FETCH_ASSOC); //fetching the result as an associative array (column names as keys)
    
    $response = [ //creating the response array with the desired data
        "exercise_id" => $row["exercise_id"],
        "user_id" => $userId,
        "name" => $presetName,
        "type" => $row["type"],
        "number_of_exercises" => $row["number_of_exercises"],
        "note" => $row["note"]
    ];
    echo json_encode($response); //encoding the response array to JSON and sending it back to the client (app.js line 133)
}

get_preset_info($pdo, $userId, $presetName); //calling the function and passing on the data