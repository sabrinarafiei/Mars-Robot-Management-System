<?php

$robotsFile = "robots.json";

$robots = json_decode(

    file_get_contents($robotsFile),

    true

);
foreach($robots as &$robot){

    $robot["battery"] = 100;
}

file_put_contents(

    $robotsFile,
    json_encode(
        $robots,
        JSON_PRETTY_PRINT
    )
);
echo json_encode([

    "success" => true
]);

?>