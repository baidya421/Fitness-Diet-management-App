<?php
session_start();
if (!isset($_SESSION['userID']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "fitness_db");

// Handle user deletion
if (isset($_GET['delete_user'])) {
    $userID = $_GET['delete_user'];

    // Begin transaction to delete user and related data
    $conn->begin_transaction();

    try {
        // Delete associated health data, workout logs, and meal plans
        $conn->query("DELETE FROM health_data WHERE userID = $userID");
        $conn->query("DELETE FROM workout_logs WHERE userID = $userID");
        $conn->query("DELETE FROM meal_plans WHERE userID = $userID");

        // Delete user from the users table
        $conn->query("DELETE FROM users WHERE userID = $userID");

        // Commit transaction
        $conn->commit();

        // Redirect to refresh the page
        header("Location: admin_dashboard.php");
        exit();

    } catch (Exception $e) {
        // Rollback transaction in case of an error
        $conn->rollback();
        echo "Error deleting user: " . $e->getMessage();
    }
}

// Fetch all users
$users = $conn->query("SELECT * FROM users");

// Fetch all health data
$health_data = $conn->query("SELECT * FROM health_data JOIN users ON health_data.userID = users.userID");

// Fetch all workout logs
$workout_logs = $conn->query("SELECT * FROM workout_logs JOIN users ON workout_logs.userID = users.userID");

// Fetch all meal plans
$meal_plans = $conn->query("SELECT * FROM meal_plans JOIN users ON meal_plans.userID = users.userID");
?>

<h2>Welcome Admin</h2>
<link rel="stylesheet" href="style.css">
<a href="logout.php">Logout</a>

<h3>All Users</h3>
<table border="1">
    <tr><th>Username</th><th>Email</th><th>Role</th><th>Action</th></tr>
    <?php while($row = $users->fetch_assoc()): ?>
        <tr>
            <td><?= $row['username'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['role'] ?></td>
            <td>
                <!-- Delete Button -->
                <a href="admin_dashboard.php?delete_user=<?= $row['userID'] ?>">Delete</a>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

<h3>Health Data</h3>
<table border="1">
    <tr><th>User</th><th>Weight</th><th>Height</th><th>Blood Pressure</th><th>Date</th></tr>
    <?php while($row = $health_data->fetch_assoc()): ?>
        <tr>
            <td><?= $row['username'] ?></td>
            <td><?= $row['weight'] ?></td>
            <td><?= $row['height'] ?></td>
            <td><?= $row['blood_pressure'] ?></td>
            <td><?= $row['date'] ?></td>
        </tr>
    <?php endwhile; ?>
</table>

<h3>Workout Logs</h3>
<table border="1">
    <tr><th>User</th><th>Type</th><th>Duration</th><th>Calories Burned</th><th>Date</th></tr>
    <?php while($row = $workout_logs->fetch_assoc()): ?>
        <tr>
            <td><?= $row['username'] ?></td>
            <td><?= $row['workout_type'] ?></td>
            <td><?= $row['duration'] ?> min</td>
            <td><?= $row['calories_burned'] ?></td>
            <td><?= $row['date'] ?></td>
        </tr>
    <?php endwhile; ?>
</table>

<h3>Meal Plans</h3>
<table border="1">
    <tr><th>User</th><th>Meal</th><th>Calories</th><th>Date</th><th>Description</th></tr>
    <?php while($row = $meal_plans->fetch_assoc()): ?>
        <tr>
            <td><?= $row['username'] ?></td>
            <td><?= $row['meal_name'] ?></td>
            <td><?= $row['calories'] ?></td>
            <td><?= $row['date'] ?></td>
            <td><?= $row['meal_description'] ?></td>
        </tr>
    <?php endwhile; ?>
</table>
