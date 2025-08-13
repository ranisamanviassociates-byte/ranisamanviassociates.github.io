<?php
// contact.php - Form-only PHP mail handler
// IMPORTANT: Update $recipient to your real email before deploying.
$recipient = 'youremail@example.com';

// Basic helper to sanitize input
function clean($s){
    return htmlspecialchars(trim($s), ENT_QUOTES, 'UTF-8');
}

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header('Location: index.html');
    exit;
}

// Honeypot
if(!empty($_POST['hp'])){
    // likely spam
    header('Location: index.html');
    exit;
}

$form_type = isset($_POST['form_type']) ? clean($_POST['form_type']) : 'contact';

$name = isset($_POST['name']) ? clean($_POST['name']) : '';
$email = isset($_POST['email']) ? clean($_POST['email']) : '';
$phone = isset($_POST['phone']) ? clean($_POST['phone']) : '';
$city = isset($_POST['city']) ? clean($_POST['city']) : '';
$occupation = isset($_POST['occupation']) ? clean($_POST['occupation']) : '';
$message = '';

if($form_type === 'advisor'){
    $subject = "Advisor Application from $name";
    $message = "Name: $name\nPhone: $phone\nEmail: $email\nCity: $city\nOccupation: $occupation\n";
} else {
    $subject = "Website Inquiry from $name";
    $message = "Name: $name\nEmail: $email\nPhone: $phone\nMessage: " . (isset($_POST['message']) ? clean($_POST['message']) : '') . "\n";
}

// Add reference info
$message .= "\nSubmitted from: " . $_SERVER['HTTP_HOST'] . " - " . $_SERVER['REQUEST_URI'];

// Basic validation
if(empty($name) || empty($phone) || empty($recipient)){
    // missing required fields or not configured
    header('Location: contact.html?error=1');
    exit;
}

// Build headers
$headers = "From: " . ($email ? $email : 'no-reply@' . $_SERVER['SERVER_NAME']) . "\r\n";
$headers .= "Reply-To: " . ($email ? $email : $recipient) . "\r\n";
$headers .= "X-Mailer: PHP/" . phpversion();

// Send mail
$sent = @mail($recipient, $subject, $message, $headers);

if($sent){
    header('Location: contact.html?success=1');
} else {
    header('Location: contact.html?error=2');
}
exit;
?>