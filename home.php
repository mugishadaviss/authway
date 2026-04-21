<?php
include 'conn.php';

// Protect page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_SESSION['user_id'];

// Handle update
if (isset($_POST['update'])) {
    $name  = $_POST['name'];
    $email = $_POST['email'];

    $sql = "UPDATE users SET username='$name', useremail='$email' WHERE id=$id";
    if ($conn->query($sql)) {
        $_SESSION['username'] = $name;
        $success = "Profile updated!";
    } else {
        $error = "Update failed: " . $conn->error;
    }
}

// Handle delete
if (isset($_POST['delete'])) {
    $conn->query("DELETE FROM users WHERE id=$id");
    session_destroy();
    header("Location: register.php");
    exit;
}

// Fetch user info
$result = $conn->query("SELECT * FROM users WHERE id=$id");
$user   = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head><title>Home</title><link rel="stylesheet" href="style.css"></head>
<body>
    <div class="container">
        <h2>Welcome, <?= $_SESSION['username'] ?></h2>
        <a href="logout.php">Logout</a>

        <?php if (isset($success)) echo "<p class='success'>$success</p>"; ?>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

        <div class="card">
            <h3>User Profile</h3>
            <p><strong>Name:</strong> <?= $user['username'] ?></p>
            <p><strong>Email:</strong> <?= $user['useremail'] ?></p>
            <button class="btn-update" onclick="openModal()">Update Profile</button>
        </div>

        <h3>Delete Account</h3>
        <form method="POST" onsubmit="return confirm('Are you sure?');">
            <button type="submit" name="delete" style="color:red;">Delete My Account</button>
        </form>
    </div>

    <!-- Update Modal -->
    <div id="updateModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h3>Update Profile</h3>
            <form method="POST">
                <input type="text" name="name" value="<?= $user['username'] ?>" required><br><br>
                <input type="email" name="email" value="<?= $user['useremail'] ?>" required><br><br>
                <button type="submit" name="update">Update</button>
            </form>
        </div>
    </div>

    <script>
        function openModal() {
            document.getElementById('updateModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('updateModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            var modal = document.getElementById('updateModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>
