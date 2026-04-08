<?php
// CODE HERE

$conn = new mysqli("localhost", "root", "", "books_db");

if ($conn->connect_error) die("Error connexio");

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  echo json_encode(["status" => "KO"]);
  exit;
}

$id = $_POST["id"];

$sql = "DELETE FROM books WHERE id = $id";

if ($conn->query($sql)) {
  echo json_encode(["status" => "OK"]);
} else {
  echo json_encode(["status" => "KO"]);
}

$conn->close();

?>
