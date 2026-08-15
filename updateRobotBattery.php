<?php

header("Content-Type: application/json");

$robotName = $_POST["robotName"] ?? "";
$batteryCost = intval($_POST["batteryCost"] ?? 0);

$filePath = "robots.json";

$robots = json_decode(
    file_get_contents($filePath),
    true
);

$robotFound = false;

foreach ($robots as &$robot) {

    if ($robot["name"] === $robotName) {

        if ($robot["battery"] < $batteryCost) {

            echo json_encode([
                "success" => false,
                "message" => "This robot does not have enough battery!"
            ]);

            exit;

        }

        $robot["battery"] -= $batteryCost;
    

        $robotFound = true;

        $newBattery = $robot["battery"];

        break;

    }

}

if (!$robotFound) {

    echo json_encode([
        "success" => false,
        "message" => "Robot not found!"
    ]);

    exit;

}

file_put_contents(
    $filePath,
    json_encode(
        $robots,
        JSON_PRETTY_PRINT
    )
);

echo json_encode([
    "success" => true,
    "battery" => $newBattery
]);

?>