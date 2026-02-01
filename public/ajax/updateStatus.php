<?php
session_start();
require_once '../../app/models/Ticket.php';

if ($_SESSION['user_role'] !== 'admin') {
    http_response_code(403);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$ticket = new Ticket();
$ticket->updateStatus($data['id'], $data['status']);
