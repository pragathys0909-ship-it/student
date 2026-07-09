<?php
// Database Connection
$conn = new mysqli("localhost", "root", "", "student_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Insert Student Logic
$message = "";
if (isset($_POST['add_student'])) {
    $name = $_POST['name'];
    $roll_no = $_POST['roll_no'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    $sql = "INSERT INTO students (name, roll_no, email, course) VALUES ('$name', '$roll_no', '$email', '$course')";
    
    if ($conn->query($sql) === TRUE) {
        $message = "<div class='alert success'>Student Added Successfully!</div>";
    } else {
        $message = "<div class='alert error'>Error: " . $conn->error . "</div>";
    }
}

// Fetch All Students
$result = $conn->query("SELECT * FROM students ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; margin: 0; padding: 20px; }
        .container { max-width: 900px; margin: auto; background: white; padding: 20px; box-shadow: 0px 0px 10px rgba(0,0,0,0.1); border-radius: 8px; }
        h2 { text-align: center; color: #333; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="email"] { width: 97%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
        button { background-color: #28a745; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; width: 100%; }
        button:hover { background-color: #218838; }
        table { width: 100%; border-collapse: collapse; margin-top: 30px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #007bff; color: white; }
        tr:hover { background-color: #f1f1f1; }
        .alert { padding: 10px; margin-bottom: 15px; border-radius: 4px; font-weight: bold; }
        .success { background-color: #d4edda; color: #155724; }
        .error { background-color: #f8d7da; color: #721c24; }
    </style>
</head>
<body>

<div class="container">
    <h2>Student Management System</h2>
    
    <?php echo $message; ?>

    <!-- Add Student Form -->
    <form action="index.php" method="POST" onsubmit="return validateForm()">
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" id="name" name="name" required>
        </div>
        <div class="form-group">
            <label>Roll Number</label>
            <input type="text" id="roll_no" name="roll_no" required>
        </div>
        <div class="form-group">
            <label>Email ID</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Course / Department</label>
            <input type="text" id="course" name="course" required>
        </div>
        <button type="submit" name="add_student">Register Student</button>
    </form>

    <!-- Student List Table -->
    <h3>Registered Students List</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Roll No</th>
                <th>Email</th>
                <th>Course</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['roll_no']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['course']; ?></td>
                    </tr>
                <?php } 
            } else { ?>
                <tr><td colspan="5" style="text-align:center;">No students found</td></tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<!-- Client-Side JavaScript Validation -->
<script>
function validateForm() {
    let name = document.getElementById("name").value;
    let roll = document.getElementById("roll_no").value;
    
    if (name.trim() === "" || roll.trim() === "") {
        alert("All fields must be filled out correctly!");
        return false;
    }
    return true;
}
</script>

</body>
</html>