<?php
// Database connection settings
$host = "localhost";
$dbname = "attendance_db";
$username = "root";
$password = "";

// Create a connection to the database
$conn = new mysqli($host, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Database connection failed']));
}

$action = $_POST['action'] ?? '';

if ($action === 'register') {
    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';
    $role = 'Admin'; // Always Admin

    if (!$user || !$pass) {
        echo json_encode(['success' => false, 'message' => 'Username and password required']);
        exit;
    }

    $hash = password_hash($pass, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO accounts (username, password, role) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $user, $hash, $role);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Registration successful']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Username already exists']);
    }
    $stmt->close();
} elseif ($action === 'login') {
    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT password, role FROM accounts WHERE username=?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows === 1) {
        $stmt->bind_result($hash, $role);
        $stmt->fetch();
        if (password_verify($pass, $hash)) {
            echo json_encode(['success' => true, 'role' => $role]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Incorrect password']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'User not found']);
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

// Only allow admin registration
document.getElementById('signup-form').onsubmit = function(e) {
    e.preventDefault();
    const username = document.getElementById('signup-username').value;
    const password = document.getElementById('signup-password').value;
    const role = "Admin"; // Always Admin

    fetch('account.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'action=register&username=' + encodeURIComponent(username) + '&password=' + encodeURIComponent(password) + '&role=' + encodeURIComponent(role)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert('Admin registration successful! You can now login.');
            hideSignup();
        } else {
            alert(data.message);
        }
    });
};

<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "your_database_name";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully";
?>

<?php
if ($user == "admin") { // RIGHT: double == compares

