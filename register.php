<?php
include 'db.php';

if (isset($_POST['submit'])) {

    // ======================
    // Parent data
    // ======================
    $parent_name = $_POST['parent_name'];
    $email       = $_POST['email'];
    $phone       = $_POST['phone'];
    $password    = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $gender      = $_POST['gender_parent'];

    // ======================
    // Learner data
    // ======================
    $learner_name = $_POST['learner_name'];
    $age          = $_POST['age'];
    $grade        = $_POST['grade'];
    $occupation   = $_POST['occupation'];

    // ======================
    // Insert parent
    // ======================
    $parent_sql = "
        INSERT INTO parents (full_name, email, phone, password, gender)
        VALUES ('$parent_name', '$email', '$phone', '$password', '$gender')
    ";

    if (mysqli_query($conn, $parent_sql)) {

        $parent_id = mysqli_insert_id($conn);

        // ======================
        // Insert learner
        // ======================
        $learner_sql = "
            INSERT INTO learners (parent_id, learner_name, age, grade, Occupation)
            VALUES ('$parent_id', '$learner_name', '$age', '$grade', '$occupation')
        ";

        if (mysqli_query($conn, $learner_sql)) {
            echo "<h3 style='color:green; text-align:center;'>Registration successful!</h3>";
        } else {
            echo "Error inserting learner: " . mysqli_error($conn);
        }

    } else {
        echo "Error inserting parent: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Parent & Learner Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2 style="text-align:center;">Parent & Learner Registration</h2>

<form method="POST" action="">
    <h3>Parent Details</h3>
    <input type="text" name="parent_name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="phone" placeholder="Phone Number" required>
    <input type="password" name="password" placeholder="Password" required>

    <select name="gender_parent" required>
        <option value="">Select Gender</option>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
    </select>

    <h3>Learner Details</h3>
    <input type="text" name="learner_name" placeholder="Learner Name" required>
    <input type="number" name="age" placeholder="Age" required>
    <input type="text" name="grade" placeholder="Grade" required>
    <input type="text" name="occupation" placeholder="Parent Occupation" required>

    <button type="submit" name="submit">Register</button>
</form>

</body>
</html>
