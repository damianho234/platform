<?php

$token = $_POST["token"];

$token_hash = hash("sha256", $token);

$mysqli = require __DIR__ . "/database.php";

$sql = "SELECT * FROM user
        WHERE reset_token_hash = ?";

$stmt = $mysqli->prepare($sql);

$stmt->bind_param("s", $token_hash);

$stmt->execute();

$result = $stmt->get_result();

$user = $result->fetch_assoc();

if ($user === null) {
    die("token not found");
}

if (strtotime($user["reset_token_expires_at"]) <= time()) {
    die("Token wygasł");
}

if (strlen($_POST["password"]) < 8) {
    die("Hasło musi zawierać conajmniej 8 znaków");
}

if ( ! preg_match("/[a-z]/i", $_POST["password"])) {
    die("Hasło musi zawierać conajmniej jedną literę");
}

if ( ! preg_match("/[0-9]/", $_POST["password"])) {
    die("Hasło musi zawierać conajmniej jedną cyfrę");
}

if ($_POST["password"] !== $_POST["password_confirmation"]) {
    die("Hasła muszą być takie same");
}

$password_hash = password_hash($_POST["password"], PASSWORD_DEFAULT);

$sql = "UPDATE user
        SET password_hash = ?,
            reset_token_hash = NULL,
            reset_token_expires_at = NULL
        WHERE id = ?";

$stmt = $mysqli->prepare($sql);

$stmt->bind_param("ss", $password_hash, $user["id"]);

$stmt->execute();

echo "Password updated. You can now login.";