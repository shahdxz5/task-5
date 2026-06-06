<?php
// routes/assign-route.php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/RoutesController.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method == "POST") {

    AssignAircraftToRoute($connection);

} else {
    response(405, "Method not allowed");
}
