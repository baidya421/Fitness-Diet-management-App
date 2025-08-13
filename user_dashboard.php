<?php
session_start();
if (!isset($_SESSION['userID']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "fitness_db");
$userID = $_SESSION['userID'];

// Handle Health Data submission
if (isset($_POST['submit_health'])) {
    $weight = $_POST['weight'];
    $height = $_POST['height'];
    $blood_pressure = $_POST['blood_pressure'];
    $date = $_POST['date'];
    $stmt = $conn->prepare("INSERT INTO health_data (userID, weight, height, blood_pressure, date) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iddss", $userID, $weight, $height, $blood_pressure, $date);
    $stmt->execute();
}

// Handle Workout Log submission
if (isset($_POST['submit_workout'])) {
    $type = $_POST['workout_type'];
    $duration = $_POST['duration'];
    $calories = $_POST['calories_burned'];
    $date = $_POST['date'];
    $stmt = $conn->prepare("INSERT INTO workout_logs (userID, workout_type, duration, calories_burned, date) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("isdds", $userID, $type, $duration, $calories, $date);
    $stmt->execute();
}

// Handle Meal Plan submission
if (isset($_POST['submit_meal'])) {
    $meal = $_POST['meal_name'];
    $calories = $_POST['calories'];
    $description = $_POST['meal_description'];
    $date = $_POST['date'];
    $stmt = $conn->prepare("INSERT INTO meal_plans (userID, meal_name, calories, date, meal_description) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("isiss", $userID, $meal, $calories, $date, $description);
    $stmt->execute();
}

// Fetch user data
$health_data = $conn->query("SELECT * FROM health_data WHERE userID = $userID");
$workout_logs = $conn->query("SELECT * FROM workout_logs WHERE userID = $userID");
$meal_plans = $conn->query("SELECT * FROM meal_plans WHERE userID = $userID");
?>

<h2>Welcome to Your Dashboard</h2>
<a href="logout.php">Logout</a>
<link rel="stylesheet" href="style.css">


<h3>Submit Health Data</h3>
<form method="post">
    Weight: <input type="text" name="weight" required><br>
    Height: <input type="text" name="height" required><br>
    Blood Pressure: <input type="text" name="blood_pressure" required><br>
    Date: <input type="date" name="date" required><br>
    <button type="submit" name="submit_health">Submit Health Data</button>
</form>

<h3>Your Health Data</h3>
<table border="1">
    <tr><th>Weight</th><th>Height</th><th>BP</th><th>Date</th></tr>
    <?php while($row = $health_data->fetch_assoc()): ?>
        <tr>
            <td><?= $row['weight'] ?></td>
            <td><?= $row['height'] ?></td>
            <td><?= $row['blood_pressure'] ?></td>
            <td><?= $row['date'] ?></td>
        </tr>
    <?php endwhile; ?>
</table>

<h3>Log a Workout</h3>
<form method="post">
    Type: <input type="text" name="workout_type" required><br>
    Duration (minutes): <input type="number" name="duration" required><br>
    Calories Burned: <input type="number" name="calories_burned" required><br>
    Date: <input type="date" name="date" required><br>
    <button type="submit" name="submit_workout">Log Workout</button>
</form>

<h3>Your Workout Logs</h3>
<table border="1">
    <tr><th>Type</th><th>Duration</th><th>Calories</th><th>Date</th></tr>
    <?php while($row = $workout_logs->fetch_assoc()): ?>
        <tr>
            <td><?= $row['workout_type'] ?></td>
            <td><?= $row['duration'] ?></td>
            <td><?= $row['calories_burned'] ?></td>
            <td><?= $row['date'] ?></td>
        </tr>
    <?php endwhile; ?>
</table>

<h3>Add a Meal Plan</h3>
<form method="post">
    Meal Name: <input type="text" name="meal_name" required><br>
    Calories: <input type="number" name="calories" required><br>
    Date: <input type="date" name="date" required><br>
    Description:<br><textarea name="meal_description" rows="4" cols="40" required></textarea><br>
    <button type="submit" name="submit_meal">Add Meal</button>
</form>

<h3>Your Meal Plans</h3>
<table border="1">
    <tr><th>Meal</th><th>Calories</th><th>Date</th><th>Description</th></tr>
    <?php while($row = $meal_plans->fetch_assoc()): ?>
        <tr>
            <td><?= $row['meal_name'] ?></td>
            <td><?= $row['calories'] ?></td>
            <td><?= $row['date'] ?></td>
            <td><?= $row['meal_description'] ?></td>
        </tr>
    <?php endwhile; ?>
</table>
