<?php
$conn = new mysqli("localhost", "root", "", "school_db");

if (isset($_POST['delete'])) {
    $id = (int) $_POST['id'];
    $conn->query("DELETE FROM student WHERE id=$id");
    echo "Student deleted!";
}
?>

<form method="post">
    <input type="number" name="id" min="1" placeholder="Student ID" required>
    <input type="submit" name="delete" value="Delete">
</form>
<button onclick="window.location.href='view.php'">View Students</button>