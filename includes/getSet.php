<?php

/*
 |---------------------------------|
 | SAME LOGIC AS getpreset.inc.php |
 |---------------------------------|
*/

require_once("dbh.inc.php");
header("Content-Type: application/json");

$input = json_decode(file_get_contents("php://input"), true); //line 170

$exercise_id=$input["exercise_id"];
$template_index=$input["template_index"];

function get_template_data($pdo, $exercise_id, $template_index){
    $query = "SELECT template_id, display_name, number_of_sets FROM template_exercise WHERE exercise_id = :exId and template_index = :template_index;";
    $stmt = $pdo->prepare($query);
    $stmt->bindValue(':exId', $exercise_id, PDO::PARAM_INT);
    $stmt->bindParam(':template_index', $template_index, PDO::PARAM_INT);
    $stmt->execute();

    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $response = [
        "template_id" => $row["template_id"],
        "exercise_id" => $exercise_id,
        "template_index" => $template_index,
        "display_name" => $row["display_name"],
        "number_of_sets" => $row["number_of_sets"]
    ];
    echo json_encode($response); //line 179
}

get_template_data($pdo, $exercise_id, $template_index);