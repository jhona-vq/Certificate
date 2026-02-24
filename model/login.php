<?php
session_start();
include '../config.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){

    // ====== RECAPTCHA CHECK ======
    if(isset($_POST['g-recaptcha-response'])){
        $recaptchaResponse = $_POST['g-recaptcha-response'];
        $secretKey = '6Lf-BnIsAAAAAKLcyiot26M5j2kMeYuMz2ulTnO5'; // palitan ng Secret Key mo
        $verify = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$secretKey&response=$recaptchaResponse");
        $responseData = json_decode($verify);

        if(!$responseData->success){
            echo "<script>
                swal('Error', 'Please verify you are not a robot!', 'error').then(() => {
                    window.location='../login.php';
                });
            </script>";
            exit;
        }
    } else {
        echo "<script>
            swal('Error', 'Please verify you are not a robot!', 'error').then(() => {
                window.location='../login.php';
            });
        </script>";
        exit;
    }
    // ====== END RECAPTCHA CHECK ======

    // Username/password login
    $username = $_POST['username'];
    $password = $_POST['password'];

     // ===== Check admin table first =====
    $stmt = $conn->prepare("SELECT id, password FROM admins WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if($stmt->num_rows > 0){
        $stmt->bind_result($id, $hashed_password);
        $stmt->fetch();

        if(password_verify($password, $hashed_password)){
            $_SESSION['admin_id'] = $id;
            $_SESSION['username'] = $username;
            header("Location: ../admin/dashboard.php");
            exit();
        } else {
            echo "<script>alert('Incorrect Password!'); window.location='../login.php';</script>";
            exit();
        }
    }
    $stmt->close();

    $stmt = $conn->prepare("SELECT id, password FROM residents WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if($stmt->num_rows > 0){
        $stmt->bind_result($id, $hashed_password);
        $stmt->fetch();

        if(password_verify($password, $hashed_password)){
            $_SESSION['resident_id'] = $id;
            $_SESSION['username'] = $username;

            header("Location: ../dashboard.php");
            exit();
        } else {
            echo "<script>alert('Incorrect Password!'); window.location='../login.php';</script>";
        }
    } else {
        echo "<script>alert('User not found!'); window.location='../login.php';</script>";
    }

    $stmt->close();
}
?>