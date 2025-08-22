<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    // Sanitize inputs
    $firstname = mysqli_real_escape_string($con, $_POST['fname']);
    $lastname = mysqli_real_escape_string($con, $_POST['lname']);
    $gender = mysqli_real_escape_string($con, $_POST['gender']);
    $num = mysqli_real_escape_string($con, $_POST['number']);
    $address = mysqli_real_escape_string($con, $_POST['add']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password_plain = $_POST['pass'];
    
    // Validate
    if (!empty($email) && !empty($password_plain) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $password = password_hash($password_plain, PASSWORD_DEFAULT); // Secure hash

        // Use prepared statement
        $stmt = $con->prepare("INSERT INTO users (fname, lname, gender, cnum, address, email, password) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $firstname, $lastname, $gender, $num, $address, $email, $password);

        if ($stmt->execute()) {
            $_SESSION['message'] = "Successfully Registered!";
            header("Location: Login.php");
            exit();
        } else {
            echo "<script>alert('Error: " . $stmt->error . "');</script>";
        }
    } else {
        echo "<script>alert('Please enter valid email and password.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Saral Yatri</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="signup">
    <h1>Sign Up</h1>
    <h4>It's free and only takes a minute</h4>
    <form method="POST">
        <label>First Name</label>
        <input type="text" name="fname" required>
        <label>Last Name</label>
        <input type="text" name="lname" required>
        <label>Gender</label>
        <select name="gender" required>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
        </select>
        <label>Contact Number</label>
        <input type="tel" name="number" required>
        <label>Address</label>
        <input type="text" name="add" required>
        <label>Email</label>
        <input type="email" name="email" required>
        <label>Password</label>
        <input type="password" name="pass" required>
        <input type="submit" value="Submit">
    </form>
    <p>By clicking the Sign Up button, you agree to our <a href="terms.html">Terms and Conditions</a> and <a href="privacy.html">Privacy Policy</a>.</p>
    <p>Already have an account? <a href="Login.php">Login Here</a></p>
</div>
</body>
</html>
