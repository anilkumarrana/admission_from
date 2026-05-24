<?php
header('Content-Type: application/json');

// This simulates fetching dynamic course data from a database
$courses = [
    ["id" => "cs", "name" => "B.Sc. Computer Science"],
    ["id" => "ba", "name" => "Business Administration"],
    ["id" => "eng", "name" => "Mechanical Engineering"],
    ["id" => "art", "name" => "Fine Arts & Design"]
];

echo json_encode($courses);
?>