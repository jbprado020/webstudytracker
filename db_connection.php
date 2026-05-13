<?php
// Database connection - reusable across the app
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "study_db";

// Create MySQLi connection
$mysqli = new mysqli($servername, $username, $password, $dbname);
if ($mysqli->connect_errno) {
	http_response_code(500);
	die("Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error);
}
$mysqli->set_charset('utf8mb4');

function getDB()
{
	global $mysqli;
	return $mysqli;
}

