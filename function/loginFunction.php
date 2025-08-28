<?php
$conn = mysqli_connect("localhost", "root", "Agus.2015", "simple_login");

function login($data) {
    global $conn;
    $errors = [];

    $username = strtolower(trim($data["username"] ?? ''));
    $password = trim($data["password"] ?? '');

    if (empty($username)) {
        $errors['username'] = "Username kosong";
    }
    if (empty($password)) {
        $errors['password'] = "Password kosong";
    }

    if (!empty($errors)) {
        return $errors;
    }

    $result = mysqli_query($conn, "SELECT * FROM user WHERE username = '$username'") or die(mysqli_error($conn));

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row["password"])) {
            $_SESSION["login"] = true;
            $_SESSION["username"] = $username;
            return true;
        } else {
            $errors['password'] = "Password salah";
            return $errors;
        }
    } else {
        $errors['username'] = "Username tidak ditemukan";
        return $errors;
    }
}
