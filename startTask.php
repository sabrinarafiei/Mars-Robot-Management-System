<?php

header("Content-Type: application/json");

$robotName = $_POST["robotName"] ?? "";
$taskName = $_POST["taskName"] ?? "";

if (
    $robotName === "" ||
    $taskName === ""
) {

    echo json_encode([

        "success" => false,

        "message" =>
        "Robot or task information is missing."

    ]);

    exit;

}


$tasksFile =
"activeTasks.json";


$activeTasks = [];

if (
    file_exists($tasksFile)
) {

    $activeTasks =
    json_decode(

        file_get_contents(
            $tasksFile
        ),

        true

    );

}


if (
    !is_array(
        $activeTasks
    )
) {

    $activeTasks = [];

}


$activeTasks[] = [

    "robotName" =>
    $robotName,

    "taskName" =>
    $taskName,

    "startTime" =>
    time(),

    "duration" =>
    7,

    "completed" =>
    false

];


file_put_contents(

    $tasksFile,

    json_encode(

        $activeTasks,

        JSON_PRETTY_PRINT

    )

);


echo json_encode([

    "success" => true

]);

?>