<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include('db.php');

if (!isset($_SESSION['username'])) {
    header("location: login.php");
    exit();
}

$username = $_SESSION['username'];
$selectedUser = '';

if (isset($_GET['user'])) {
    $selectedUser = $_GET['user'];
    $selectedUser = mysqli_real_escape_string($conn, $selectedUser);
    $showChatBox = true;
} else {
    $showChatBox = false;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Chat</title>
    <link href="style.css" rel="stylesheet" />
</head>
<body>
<div class="container">
    <div class="header">
        <h1>MY Account</h1>
        <a href="logout.php" class="logout">logout</a>
    </div>

    <div class="account-info">
        <div class="welcome">
            <h2>Welcome, <?php echo ucfirst($username); ?>!</h2>
        </div>
        <div class="user-list">
            <h2>pilih user untuk chat bersama:</h2>
            <ul>
                <?php
                $sql = "SELECT username FROM user WHERE username != '$username'";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        // Tampilkan username aslinya untuk link, gunakan ucfirst hanya saat output teks saja
                        $user = $row['username'];
                        echo "<li><a href='chat.php?user=$user'>" . ucfirst($user) . "</a></li>";
                    }
                }
                ?>
            </ul>
        </div>
    </div>

    <?php if ($showChatBox): ?>
    <div class="chat-box" id="chat-box">
        <div class="chat-box-header">
            <h2><?php echo ucfirst($selectedUser); ?></h2>
            <button class="close-btn" onclick="closeChat()">x</button>
        </div>
        <div class="chat-box-body" id="chat-box-body"></div>
        <form class="chat-form" id="chat-form">
            <input type="hidden" id="sender" value="<?php echo $username; ?>">
            <input type="hidden" id="receiver" value="<?php echo $selectedUser; ?>">
            <input type="text" id="message" placeholder="tulis pesan" required>
            <button type="submit">kirim</button>
        </form>
    </div>
    <?php endif; ?>
</div>

<!-- JQuery & JavaScript -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
// Fungsi tutup chatbox
function closeChat() {
    document.getElementById("chat-box").style.display = "none";
}

// Fungsi untuk fetch pesan dan update chatbox
function fetchMessages() {
    var sender = $('#sender').val();
    var receiver = $('#receiver').val();

    $.ajax({
        url: 'fetch_messages.php',
        type: 'POST',
        data: { sender: sender, receiver: receiver },
        success: function(data) {
            $('#chat-box-body').html(data);
            scrollChatBottom();
        }
    });
}

function scrollChatBottom() {
    var chatBox = $('#chat-box-body');
    chatBox.scrollTop(chatBox.prop("scrollHeight"));
}

// Dokument siap
$(document).ready(function() {
    fetchMessages();
    setInterval(fetchMessages, 3000); // refresh pesan tiap 3 detik
});

// Submit pesan dengan validasi dan AJAX
$('#chat-form').submit(function(e) {
    e.preventDefault();
    var sender = $('#sender').val();
    var receiver = $('#receiver').val();
    var message = $('#message').val();

    // Validasi pesan tidak boleh kosong
    if (!message.trim()) {
        alert("Pesan tidak boleh kosong!");
        return;
    }

    $.ajax({
        url: 'submit_messages.php',
        type: 'POST',
        data: { sender: sender, receiver: receiver, message: message },
        success: function(response) {
            console.log(response);
            $('#message').val(''); // kosongkan input pesan
            fetchMessages();       // fetch ulang pesan
        },
        error: function(xhr, status, error) {
            console.error('Error:', error);
        }
    });
});
</script>

</body>
</html>
