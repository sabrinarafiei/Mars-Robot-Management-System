<?php

header(
    "Content-Type: application/json"
);


$tasksFile =
"activeTasks.json";


$budgetFile =
"budget.json";


if (
    !file_exists(
        $tasksFile
    )
) {

    echo json_encode([

        "success" => true,

        "completedTasks" => []

    ]);

    exit;

}


$activeTasks =
json_decode(

    file_get_contents(
        $tasksFile
    ),

    true

);


if (
    !is_array(
        $activeTasks
    )
) {

    $activeTasks = [];

}


$budgetData =
json_decode(

    file_get_contents(
        $budgetFile
    ),

    true

);


if (
    !is_array(
        $budgetData
    )
) {

    $budgetData = [

        "money_amount" =>
        0

    ];

}


$completedTasks = [];


$currentTime =
time();


foreach (
    $activeTasks
    as &$task
) {

    $taskFinished =

    $currentTime >=

    $task["startTime"]

    +

    $task["duration"];


    if (

        !$task["completed"]

        &&

        $taskFinished

    ) {

        $task["completed"] =
        true;


        $reward = 1000000;


        $budgetData[
            "money_amount"
        ]

        +=

        $reward;


        $task[
            "reward"
        ]

        =

        $reward;


        $completedTasks[] =

        $task;

    }

}


file_put_contents(

    $tasksFile,

    json_encode(

        $activeTasks,

        JSON_PRETTY_PRINT

    )

);


file_put_contents(

    $budgetFile,

    json_encode(

        $budgetData,

        JSON_PRETTY_PRINT

    )

);


echo json_encode([

    "success" => true,

    "budget" =>

    $budgetData[
        "money_amount"
    ],

    "completedTasks" =>

    $completedTasks

]);

?>