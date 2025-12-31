<?php
include 'db.php';

// Get student ID from URL
$id = $_GET['id'];

// Fetch student data
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

// Update student data
if (isset($_POST['update'])) {
    $stmt = $conn->prepare(
        "UPDATE students SET name = ?, email = ?, course = ? WHERE id = ?"
    );
    $stmt->execute([
        $_POST['name'],
        $_POST['email'],
        $_POST['course'],
        $id
    ]);

    // Redirect back to main page
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <!-- 🌸 Link cute pink CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>🌸 Edit Student Details 🌸</h2>

<form method="POST">
    <label>Name</label><br>
    <input type="text" name="name"
           value="<?= htmlspecialchars($student['name']) ?>" required><br><br>

    <label>Email</label><br>
    <input type="email" name="email"
           value="<?= htmlspecialchars($student['email']) ?>" required><br><br>

    <label>Course</label><br>
    <input type="text" name="course"
           value="<?= htmlspecialchars($student['course']) ?>" required><br><br>

    <button type="submit" name="update">💗 Update Student</button>
</form>

</body>
</html>