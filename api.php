<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

// Koneksi database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "todo_list";

$conn = new mysqli($servername, $username, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    echo json_encode(['error' => 'Connection failed: ' . $conn->connect_error]);
    exit;
}

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {

    case 'add':
        if (!isset($_POST['task']) || trim($_POST['task']) == '') {
            echo json_encode(['error' => 'Task tidak boleh kosong']);
            break;
        }

        $task = trim($_POST['task']);

        $stmt = $conn->prepare("INSERT INTO tasks (task) VALUES (?)");
        $stmt->bind_param("s", $task);

        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['error' => $stmt->error]);
        }

        $stmt->close();
        break;

    case 'get':
        $result = $conn->query("SELECT * FROM tasks ORDER BY id DESC");

        if (!$result) {
            echo json_encode(['error' => $conn->error]);
            break;
        }

        $tasks = [];
        while ($row = $result->fetch_assoc()) {
            $tasks[] = $row;
        }

        echo json_encode($tasks);
        break;

    case 'delete':
        if (!isset($_POST['id'])) {
            echo json_encode(['error' => 'ID tidak ada']);
            break;
        }

        $id = intval($_POST['id']);

        $stmt = $conn->prepare("DELETE FROM tasks WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['error' => $stmt->error]);
        }

        $stmt->close();
        break;

    default:
        echo json_encode(['error' => 'Action tidak valid']);
}

$conn->close();
?>