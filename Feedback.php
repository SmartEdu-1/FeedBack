<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Feedback</title>
</head>



<body>

<?php
// Database connection details
$host = 'localhost';
$dbName = 'gpt';
$username = 'root';
$password = 'admin';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve input values
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $msg = $_POST['msg'] ?? '';

    $mno= $_POST['mobilenumber'] ?? '';

    $type = $_POST['type'] ?? 'Feedback'; // Default to Feedback if not specified

    // Validate inputs
    if (empty($name) || empty($email) || empty($msg)) {
        echo "All fields are required.";
        exit;
    }

    // Sanitize inputs
    $name = htmlspecialchars($name);
    $mno=htmlspecialchars($mno);
    $email = htmlspecialchars($email);
    $message = htmlspecialchars($msg);
    $type = htmlspecialchars($type);


    try {
        // Create a new PDO instance
        $pdo = new PDO("mysql:host=$host;dbname=$dbName;charset=utf8mb4", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Insert the data into the database
        $sql = "INSERT INTO feedback_complaints (name, mobilenumber,email, msg, type, submitted_at) 
                VALUES (:name,:mno, :email, :message, :type, NOW())";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':name' => $name,
            ':mno' =>$msg,
            ':email' => $email,
            ':message' => $msg,
            ':type' => $type
        ]);

        echo "Thank you for your submission!";


        $to = "thani.becse@gmail.com";
        $subject = "Test Email";
        $message = "Hello, this is a test email.";
        $headers = "From: sender@example.com" . "\r\n" .
                   "Reply-To: sender@example.com" . "\r\n" .
                   "X-Mailer: PHP/" . phpversion();
        
        if (mail($to, $subject, $message, $headers)) {
            echo "Email sent successfully.";
        } else {
            echo "Failed to send email.";
        }


                // the message
                $msg = "First line of text\nSecond line of text";

                // use wordwrap() if lines are longer than 70 characters
                $msg = wordwrap($msg,70);

                // send email
                mail("thanigesan.m@gptuthangagrai.in","My subject",$msg);







    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>

    <h1>Submit Feedback or Complaint</h1>
    <form action="" method="POST">
        <label for="name">Name:</label><br>
        <input type="text" id="name" name="name" required><br><br>

        <label for="mobilenumber">Mobile Number:</label><br>
        <input type="text" id="mobilenumber" name="mobilenumber" required><br><br>

        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" required><br><br>
        <label for="type">Type:</label><br>
        <select id="type" name="type">
            <option value="Feedback">Feedback</option>
            <option value="Complaint">Complaint</option>
        </select><br><br>

        <label for="msg">Message:</label><br>
        <textarea id="msg" name="msg" rows="5" required></textarea><br><br>

        <button type="submit">Submit</button>
    </form>
</body>
</html>
