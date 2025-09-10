<?php
<?php
$host = 'localhost';
$dbname = 'attendance_db';
$username = 'root';
$password = '';

$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Database connection failed']));
}

$user = $_POST['username'] ?? '';
$pass = $_POST['password'] ?? '';

$stmt = $conn->prepare("SELECT password, role FROM accounts WHERE username=?");
$stmt->bind_param("s", $user);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 1) {
    $stmt->bind_result($hashed, $role);
    $stmt->fetch();
    if (password_verify($pass, $hashed)) {
        // Log the login
        $log = $conn->prepare("INSERT INTO login_logs (username, login_time) VALUES (?, NOW())");
        $log->bind_param("s", $user);
        $log->execute();
        $log->close();

        echo json_encode(['success' => true, 'role' => $role]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Incorrect password']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'User not found']);
}

$stmt->close();
$conn->close();
?>


