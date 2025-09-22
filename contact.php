<?php
// Adres email, na który mają być wysyłane wiadomości
$to_email = "lawendowabarcpodlasem@gmail.com";

// Sprawdzenie, czy formularz został wysłany
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Pobranie danych z formularza
    $name = strip_tags(trim($_POST["name"]));
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $subject = strip_tags(trim($_POST["subject"]));
    $message = trim($_POST["message"]);
    
    // Sprawdzenie poprawności danych
    if (empty($name) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Ustawienie komunikatu o błędzie
        http_response_code(400);
        echo "Proszę wypełnić wszystkie pola formularza poprawnie.";
        exit;
    }
    
    // Tworzenie treści wiadomości
    $email_content = "Imię i nazwisko: $name\n";
    $email_content .= "Email: $email\n\n";
    $email_content .= "Wiadomość:\n$message\n";
    
    // Nagłówki emaila
    $headers = "From: $name <$email>";
    
    // Wysłanie emaila
    if (mail($to_email, $subject, $email_content, $headers)) {
        // Sukces - przekierowanie na stronę z potwierdzeniem
        header("Location: kontakt.html?status=success");
        exit;
    } else {
        // Błąd przy wysyłaniu
        http_response_code(500);
        echo "Wystąpił problem z wysłaniem wiadomości. Proszę spróbować ponownie.";
    }
} else {
    // Jeśli formularz nie został wysłany metodą POST
    http_response_code(403);
    echo "Wystąpił problem z przetworzeniem formularza. Proszę spróbować ponownie.";
}
?>