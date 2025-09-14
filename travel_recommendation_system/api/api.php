<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");

include_once "../config/database.php";
include_once "travel.php";

$database = new Database();
$db = $database->getConnection();
echo json_encode([["name" => "Test Package", "price" => 1000]]);


$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $travelAPI->getRecommendations();
        break;
    case 'POST':
        $travelAPI->addPreference();
        break;
    case 'PUT':
        $travelAPI->updatePreference();
        break;
    case 'DELETE':
        $travelAPI->deletePreference();
        break;
    default:
        http_response_code(405);
        echo json_encode(["message" => "Method Not Allowed"]);
}
?>
