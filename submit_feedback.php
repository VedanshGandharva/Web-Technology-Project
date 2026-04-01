<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "edupulse_db");

if ($conn->connect_error) {
    echo json_encode(["success" => false, "error" => "Database connection failed"]);
    exit;
}

// Get POST data
$student_name = $_POST['student_name'] ?? '';
$teacher_name = $_POST['teacher_name'] ?? '';
$subject = $_POST['subject'] ?? '';
$teaching_quality = $_POST['teaching_quality'] ?? 0;
$communication = $_POST['communication'] ?? 0;
$punctuality = $_POST['punctuality'] ?? 0;
$knowledge = $_POST['knowledge'] ?? 0;
$engagement = $_POST['engagement'] ?? 0;
$comments = $_POST['comments'] ?? '';

// Prepare query
$sql = "INSERT INTO feedback 
(student_name, teacher_name, subject, teaching_quality, communication, punctuality, knowledge, engagement, comments)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "sssiiiiis",
    $student_name,
    $teacher_name,
    $subject,
    $teaching_quality,
    $communication,
    $punctuality,
    $knowledge,
    $engagement,
    $comments
);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode([
        "success" => false,
        "error" => $stmt->error
    ]);
}