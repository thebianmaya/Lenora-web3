
<?php
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["error" => "Invalid request method."]);
    exit;
}

$message = trim($_POST["message"] ?? "");

if ($message === "") {
    http_response_code(400);
    echo json_encode(["error" => "Please enter a message."]);
    exit;
}

if (strlen($message) > 2000) {
    http_response_code(400);
    echo json_encode(["error" => "Message is too long."]);
    exit;
}

// Load the secret API key
$apiKey = require "C:/xampp/lenora-secrets/gemini.php";
require_once __DIR__ . "/includes/db.php";

$prices = $conn->query("
    SELECT price_30, price_50, price_100
    FROM perfume_prices
    WHERE id = 1
")->fetch_assoc();

$perfumeInfo = "";

if ($prices) {
    $perfumeInfo = "
    Lenora perfume prices:
    30ml: $" . $prices['price_30'] . "
    50ml: $" . $prices['price_50'] . "
    100ml: $" . $prices['price_100'] . "
    ";
}

$url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent";

$perfumes = $conn->query("
    SELECT name, type
    FROM perfumes
    ORDER BY FIELD(type, 'Women', 'Men', 'Unisex'), name ASC
");

$perfumeList = "";

while ($perfume = $perfumes->fetch_assoc()) {
    $perfumeList .= $perfume['name'] . " - " . $perfume['type'] . "\n";
}

$prompt = <<<PROMPT
You are Lenora AI, the friendly beauty assistant for Lenora, a beauty and perfume business in Lebanon.

Answer customers politely and simply.
You are Lenora AI, a beauty assistant specialized in perfumes, nail services and makeup services.

PERFUMES:
- Recommend perfumes from the available perfumes list only.
- Explain Women, Men and Unisex perfume categories.
- Ask about preferred scents before recommending.
- Always use the official perfume prices provided.

NAILS:
- Help customers explore nail services and nail styles.
- Ask about their preferred nail design.

MAKEUP:
- Help customers with makeup services.
- Ask about the occasion and preferred makeup style.

Never invent prices, services, availability or appointments.
Never promise online ordering or booking.
For unrelated questions, politely explain that you assist with perfumes, nails and makeup only.
Keep answers friendly, elegant and short.

Official perfume prices:
$perfumeInfo

Available perfumes:
$perfumeList

Never invent perfume names, prices or availability.

For nail and makeup services:
Give only general beauty advice.
Do not invent specific services, prices or appointment availability.
If customers ask about service details, explain that details are currently being updated and invite them to contact Lenora.

Never promise online ordering or booking.
If you do not know an answer, tell the customer to contact Lenora.
Keep answers short and friendly.

Customer message:
$message
PROMPT;


$data = [
    "contents" => [
        [
            "parts" => [
                ["text" => $prompt]
            ]
        ]
    ]
];

$ch = curl_init($url);

curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json",
        "x-goog-api-key: " . $apiKey
    ],
    CURLOPT_POSTFIELDS => json_encode($data),
    CURLOPT_TIMEOUT => 30
]);

$response = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if ($response === false) {
    curl_close($ch);
    http_response_code(500);
    echo json_encode(["error" => "Could not connect to the AI service."]);
    exit;
}

curl_close($ch);

$result = json_decode($response, true);
$answer = $result["candidates"][0]["content"]["parts"][0]["text"] ?? null;

if ($status !== 200 || !$answer) {
    http_response_code(500);
    echo json_encode([
        "error" => $result["error"]["message"] ?? "Unexpected response from Gemini. HTTP Status: " . $status
    ]);
    exit;
}

echo json_encode(["reply" => $answer]);
