<?php
// register.php
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usertype = $_POST['usertype'];

    if ($usertype == "individual") {
        $fullname = $_POST['fullname'];
        $email = $_POST['email'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $gender = $_POST['gender'];
        $blood_type = $_POST['blood_type'];

        $sql = "INSERT INTO individuals (fullname, email, password, gender, blood_type) 
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $fullname, $email, $password, $gender, $blood_type);

        if ($stmt->execute()) {
            echo "<script>alert('Individual registered successfully!'); window.location='login.php';</script>";
        } else {
            echo "Error: " . $conn->error;
        }
        $stmt->close();
    } 
    elseif ($usertype == "hospital") {
        $hospital_name = $_POST['hospital_name'];
        $email = $_POST['email'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $city = $_POST['city'];

        $sql = "INSERT INTO hospitals (hospital_name, email, password, city) 
                VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $hospital_name, $email, $password, $city);

        if ($stmt->execute()) {
            echo "<script>alert('Hospital registered successfully!'); window.location='login.php';</script>";
        } else {
            echo "Error: " . $conn->error;
        }
        $stmt->close();
    }
}
$conn->close();
?>
