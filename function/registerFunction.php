<?php

$conn = mysqli_connect("localhost", "root", "Agus.2015", "simple_login");


function register($data) {
    global $conn;
    $username = strtolower(stripslashes($data["username"]));
    $email = strtolower(stripslashes($data["email"]));
    $password = mysqli_real_escape_string($conn, $data["password"]);

    if (empty($username)) {
        $errors['username'] = "Username tidak boleh kosong";
    }
    if (empty($email)) {
        $errors['email'] = "Email tidak boleh kosong";
    }
        if(strlen($password) <= 5) {
        $errors['password'] = "Password harus lebih dari 5 karakter";
    }
    if (empty($password)) {
        $errors['password'] = "Password tidak boleh kosong";
    }

    if (!empty($errors)) {
        return $errors;
    }

    $password = password_hash($password, PASSWORD_DEFAULT);

    $query = "INSERT INTO user (username, email, password) VALUES ('$username', '$email', '$password')";
    mysqli_query($conn, $query) or die (mysqli_error($conn));
    return mysqli_affected_rows($conn);
}

?>