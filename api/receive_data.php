
<?php

header("Content-Type: application/json; charset=utf-8");
header("Cache-Control: no-store");

require_once __DIR__ . "/../config/database.php";

function respond($status, $message, $extra = []) {
    http_response_code($status);

    echo json_encode(array_merge([
        "success" => $status >= 200 && $status < 300,
        "message" => $message
    ], $extra));

    exit;
}

// Accept POST requests only.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Allow: POST");
    respond(405, "Only POST requests are allowed.");
}

// Read incoming JSON.
$input = json_decode(file_get_contents("php://input"), true);

if (!is_array($input)) {
    respond(400, "Invalid JSON data.");
}

// Validate required sensor fields.
foreach (["temperature", "moisture_raw", "pump_status"] as $field) {
    if (!isset($input[$field]) || !is_numeric($input[$field])) {
        respond(400, "Missing or invalid field: " . $field);
    }
}

if (!in_array((string)$input["pump_status"], ["0", "1"], true)) {
    respond(400, "pump_status must be 0 or 1.");
}

$temperature = (float)$input["temperature"];
$moisture = (float)$input["moisture_raw"];
$pump = (int)$input["pump_status"];

$device = $input["device_id"] ?? "concrete_system";

if (!is_string($device) || trim($device) === "" || strlen($device) > 50) {
    respond(400, "Invalid device_id.");
}

$waterLiters = $input["water_liters"] ?? null;

if ($waterLiters !== null && !is_numeric($waterLiters)) {
    respond(400, "Invalid water_liters value.");
}

try {

    $conn->beginTransaction();

    // Get the most recent pump state for this device.
    $previousStmt = $conn->prepare(
        "SELECT pump_status
         FROM sensor_readings
         WHERE device_id = ?
         ORDER BY id DESC
         LIMIT 1
         FOR UPDATE"
    );

    $previousStmt->execute([$device]);
    $previous = $previousStmt->fetchColumn();

    // Save the actual sensor reading.
    $sql = "INSERT INTO sensor_readings
            (device_id, temperature, moisture_raw, pump_status, water_liters)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        $device,
        $temperature,
        $moisture,
        $pump,
        $waterLiters
    ]);

    $readingId = $conn->lastInsertId();

    // Check whether the pump state changed.
    $stateChanged = (
        $previous === false
            ? $pump === 1
            : (int)$previous !== $pump
    );

    if ($stateChanged) {

        // Database ENUM accepts only ON or OFF.
        $eventType = $pump === 1 ? "ON" : "OFF";
        $duration = null;

        // When the pump stops, calculate its latest ON duration.
        if ($pump === 0) {

            $startStmt = $conn->prepare(
                "SELECT event_time
                 FROM watering_events
                 WHERE device_id = ?
                 AND event_type = 'ON'
                 ORDER BY id DESC
                 LIMIT 1"
            );

            $startStmt->execute([$device]);
            $startTime = $startStmt->fetchColumn();

            if ($startTime !== false) {
                $duration = max(
                    0,
                    time() - strtotime($startTime)
                );
            }
        }

        // Record the pump event.
        $eventSql = "INSERT INTO watering_events
                     (device_id, event_type, duration_seconds, water_liters)
                     VALUES (?, ?, ?, ?)";

        $eventStmt = $conn->prepare($eventSql);

        $eventStmt->execute([
            $device,
            $eventType,
            $duration,
            $waterLiters
        ]);
    }

    $conn->commit();

    respond(200, "Sensor reading saved successfully.", [
        "reading_id" => $readingId
    ]);

} catch (Throwable $e) {

    if ($conn->inTransaction()) {
        $conn->rollBack();
    }

    error_log("Sensor reception error: " . $e->getMessage());

    respond(500, "Unable to save sensor data.");
}
