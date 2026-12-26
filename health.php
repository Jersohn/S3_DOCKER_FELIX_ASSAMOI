<?php
header("Content-Type: application/json");
echo json_encode([
    "status" => "ok",
    "version" => getenv("APP_VERSION") ?: "1.0.0",
    "time" => date(DATE_ATOM),
]);
