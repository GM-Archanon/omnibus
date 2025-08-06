<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once '../config/db_connect.php';
require_once '../classes/Property.php';

$pdo = new Database();
$db = $pdo->getConnection();

$property = new Property($db);

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            echo json_encode($property->readOne($_GET['id']));
        } elseif (isset($_GET['featured']) && $_GET['featured'] == 'true') {
            echo json_encode($property->readFeatured());
        } else {
            $stmt = $property->read();
            $num = $stmt->rowCount();

            if($num > 0) {
                $properties_arr = array();
                $properties_arr["data"] = array();

                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    extract($row);
                    $property_item = array(
                        "id" => $id,
                        "slug" => $slug,
                        "name" => $name,
                        "location" => $location,
                        "price" => $price,
                        "priceNumeric" => $price_numeric,
                        "type" => $type,
                        "status" => $status,
                        "image" => $image,
                        "developer" => $developer,
                        "description" => html_entity_decode($description),
                        "isFeatured" => (bool)$is_featured,
                        "gallery" => json_decode($gallery),
                        "amenities" => json_decode($amenities),
                        "floorPlans" => json_decode($floor_plans),
                        "masterPlan" => $master_plan,
                        "coordinates" => json_decode($coordinates)
                    );
                    array_push($properties_arr["data"], $property_item);
                }
                http_response_code(200);
                echo json_encode($properties_arr);
            } else {
                http_response_code(404);
                echo json_encode(array("message" => "No properties found."));
            }
        }
        break;
    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        echo json_encode($property->create($data));
        break;
    case 'PUT':
        $data = json_decode(file_get_contents("php://input"));
        echo json_encode($property->update($data));
        break;
    case 'DELETE':
        if (isset($_GET['id'])) {
            echo json_encode($property->delete($_GET['id']));
        } else {
            http_response_code(400);
            echo json_encode(["message" => "No ID provided for deletion."]);
        }
        break;
    default:
        http_response_code(405);
        echo json_encode(["message" => "Method not allowed."]);
        break;
}
?>
