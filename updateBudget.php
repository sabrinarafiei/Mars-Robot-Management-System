<?php

header("Content-Type: application/json");

$file = "budget.json";

if (!file_exists($file)) {
    echo json_encode([
        "success" => false,
        "message" => "Budget file not found."
    ]);
    exit;
}

$data = json_decode(file_get_contents($file), true);

if ($data === null) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid JSON."
    ]);
    exit;
}

$data["money_amount"] = intval($data["money_amount"]);

if ($data["money_amount"] < 1000000) {
    echo json_encode([
        "success" => false,
        "message" => "Not enough budget.",
        "money_amount" => $data["money_amount"]
    ]);
    exit;
}

$data["money_amount"] -= 1000000;

file_put_contents(
    $file,
    json_encode($data, JSON_PRETTY_PRINT)
);

echo json_encode([
    "success" => true,
    "money_amount" => $data["money_amount"]
]);

?>