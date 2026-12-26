
<?php

header("Content-Type: application/json; charset=utf-8");
header("Cache-Control: no-store, no-cache, must-revalidate");

require_once __DIR__ . "/../config/database.php";

try {

    $sql = "SELECT
                id,
                device_id,
                temperature,
                moisture_raw,
                pump_status,
                water_liters,
                recorded_at
            FROM sensor_readings
            ORDER BY recorded_at DESC, id DESC
            LIMIT 100";

    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $readings = $stmt->fetchAll();

    $eventSql = "SELECT
                    id,
                    device_id,
                    event_type,
                    event_time,
                    duration_seconds,
                    water_liters
                 FROM watering_events
                 ORDER BY event_time DESC, id DESC
                 LIMIT 100";

    $eventStmt = $conn->prepare($eventSql);
    $eventStmt->execute();
    $events = $eventStmt->fetchAll();

    echo json_encode([
        "success" => true,
        "count" => count($readings),
        "event_count" => count($events),
        "data" => $readings,
        "watering_events" => $events
    ]);

} catch (PDOException $e) {

    error_log("Data retrieval error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to retrieve system data."
    ]);
}
