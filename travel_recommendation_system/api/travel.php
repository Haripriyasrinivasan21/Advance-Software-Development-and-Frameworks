<?php
class TravelAPI {
    private $conn;
    private $table_name = "travel_packages";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getRecommendations() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY rating DESC LIMIT 5";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($results);
    }

    public function addPreference() {
        $data = json_decode(file_get_contents("php://input"));
        if (!empty($data->user_id) && !empty($data->preference)) {
            $query = "INSERT INTO preferences (user_id, preference) VALUES (:user_id, :preference)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":user_id", $data->user_id);
            $stmt->bindParam(":preference", $data->preference);
            if ($stmt->execute()) {
                echo json_encode(["message" => "Preference added successfully"]);
            } else {
                echo json_encode(["message" => "Failed to add preference"]);
            }
        } else {
            echo json_encode(["message" => "Invalid data"]);
        }
    }

    public function updatePreference() {
        $data = json_decode(file_get_contents("php://input"));
        if (!empty($data->user_id) && !empty($data->preference)) {
            $query = "UPDATE preferences SET preference = :preference WHERE user_id = :user_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":user_id", $data->user_id);
            $stmt->bindParam(":preference", $data->preference);
            if ($stmt->execute()) {
                echo json_encode(["message" => "Preference updated"]);
            } else {
                echo json_encode(["message" => "Update failed"]);
            }
        }
    }

    public function deletePreference() {
        $data = json_decode(file_get_contents("php://input"));
        if (!empty($data->user_id)) {
            $query = "DELETE FROM preferences WHERE user_id = :user_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":user_id", $data->user_id);
            if ($stmt->execute()) {
                echo json_encode(["message" => "Preference deleted"]);
            } else {
                echo json_encode(["message" => "Delete failed"]);
            }
        }
    }
}
?>
