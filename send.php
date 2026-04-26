<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $meno = $_POST["meno"];
    $email = $_POST["email"];
    $sprava = $_POST["sprava"];

    $to = "seben.michal@gmail.com";
    $subject = "Správa z webu Ett Plus EU";
    $message = "Meno: $meno\nEmail: $email\n\nSpráva:\n$sprava";
    $headers = "From: $email";

    mail($to, $subject, $message, $headers);
    header("Location: ./kontakty.html?odoslane=1");
}
?>