<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    function sanitize($v) { return htmlspecialchars(trim($v ?? ''), ENT_QUOTES, 'UTF-8'); }
    $name = sanitize($_POST["name"] ?? '');
    $email = sanitize($_POST["email"] ?? '');
    $message = sanitize($_POST["message"] ?? '');
    $timestamp = date('Y-m-d H:i:s');

    // Save to data/messages.csv so you can prove it worked even if email fails
    $dir = __DIR__ . '/data';
    if (!is_dir($dir)) { mkdir($dir, 0777, true); }
    $file = $dir . '/messages.csv';
    $row = sprintf('"%s","%s","%s","%s"%s', $timestamp, $name, $email, str_replace('"','""',$message), PHP_EOL);
    file_put_contents($file, $row, FILE_APPEND | LOCK_EX);

    // Try to send email (often blocked on localhost)
    $to = 'your@email.com'; // <-- change this to your email address
    $subject = "Contact Form Submission from $name";
    $body = "Time: $timestamp\nName: $name\nEmail: $email\nMessage:\n$message";
    $headers = "From: $email\r\nReply-To: $email";
    $mailed = @mail($to, $subject, $body, $headers);

    // Simple thank-you page
    echo "<!doctype html><html><head><meta charset='utf-8'><meta name='viewport' content='width=device-width, initial-scale=1'><title>Thanks</title>";
    echo "<style>body{font-family:Arial,sans-serif;background:#fff8f5;padding:2rem}a{color:#e75480}</style></head><body>";
    echo "<h1>Thanks, " . $name . "!</h1>";
    echo "<p>Your message was received.</p>";
    if ($mailed) {
        echo "<p>We also sent an email notification.</p>";
    } else {
        echo "<p>Email could not be sent on this server, but your message was saved to <code>data/messages.csv</code>.</p>";
    }
    echo "<p><a href='index.html'>&larr; Back to Home</a></p>";
    echo "</body></html>";
    exit;
} else {
    header('Location: index.html');
    exit;
}
?>
