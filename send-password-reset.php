<?php

$email = $_POST["email"];

$token = bin2hex(random_bytes(16));

$token_hash = hash("sha256", $token);

$expiry = date("Y-m-d H:i:s", time() + 60 * 30);

$mysqli = require __DIR__ . "/database.php";

$sql = "UPDATE user
        SET reset_token_hash = ?,
            reset_token_expires_at = ?
        WHERE email = ?";

$stmt = $mysqli->prepare($sql);

$stmt->bind_param("sss", $token_hash, $expiry, $email);

$stmt->execute();

if ($mysqli->affected_rows) {

    $mail = require __DIR__ . "/mailer.php";

    $mail->setFrom("weryfikacja.b2bplatform@gmail.com");
    $mail->addAddress($email);
    $mail->Subject = "Reset hasła";
    $mail->Body = <<<END

    Naciśnij <a href="http://localhost/reset-password.php?token=$token">tutaj</a> 
    aby zresetować hasło.

    END;

    try {

        $mail->send();

    } catch (Exception $e) {

        echo "Wiadomość nie mogła być wysłana. Błąd: {$mail->ErrorInfo}";

    }

}

echo "Wiadomość wysłana, sprawdź skrzynkę pocztową.";