<?php
// calculate.php - PHP backend for the calculator
// University of Hargeisa, Assignment #2
//
// Receives num1, num2 and operation from the form,
// validates them, does the calculation and sends the answer back as JSON.

header("Content-Type: application/json; charset=UTF-8");

$symbols = ["add" => "+", "subtract" => "−", "multiply" => "×", "divide" => "÷"];

function reply($data) {
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

// Only accept form submissions
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    reply(["ok" => false, "error" => "Please use the calculator form 😊"]);
}

$num1 = trim($_POST["num1"] ?? "");
$num2 = trim($_POST["num2"] ?? "");
$op   = $_POST["operation"] ?? "";

// ---- Input validation ----
if ($num1 === "" || $num2 === "") {
    reply(["ok" => false, "error" => "Oops! Fill in both numbers 😊"]);
}
if (!is_numeric($num1) || !is_numeric($num2)) {
    reply(["ok" => false, "error" => "Hmm, numbers only please 🔢"]);
}
if (!array_key_exists($op, $symbols)) {
    reply(["ok" => false, "error" => "Pick an operation first 👆"]);
}

$a = (float) $num1;
$b = (float) $num2;

// ---- Calculation ----
switch ($op) {
    case "add":
        $result = $a + $b;
        break;
    case "subtract":
        $result = $a - $b;
        break;
    case "multiply":
        $result = $a * $b;
        break;
    case "divide":
        if ($b == 0) {
            reply(["ok" => false, "error" => "Can't divide by zero 🙈"]);
        }
        $result = $a / $b;
        break;
}

reply([
    "ok"         => true,
    "result"     => (string) round($result, 10),
    "expression" => $num1 . " " . $symbols[$op] . " " . $num2,
]);
