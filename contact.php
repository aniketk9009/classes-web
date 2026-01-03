<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = htmlspecialchars(trim($_POST['name']));
  $email = htmlspecialchars(trim($_POST['email']));
  $message = htmlspecialchars(trim($_POST['message']));

  // DB Connection
  $host = "localhost";
  $dbname = "job_portal";
  $username = "root";
  $password = "";

  try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
    $stmt->execute([$name, $email, $message]);

    $success = "Thank you! Your message has been received.";
  } catch (PDOException $e) {
    $error = "Error: " . $e->getMessage();
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Contact - TechnoBrothers</title>
  <link rel="stylesheet" href="contact.css" />
</head>
<body>

  <img src="WhatsApp Image 2025-08-04 at 11.43.41 AM.jpeg" alt="TechnoBrothers Logo" class="logo-corner" />
  
  <header>
    <div class="logo">Techno<span>Brothers</span>Solu<span>tion</span></div>
    <nav>
      <ul>
        <li><a href="Home.html">Home</a></li>
        <li><a href="contact.php" class="active">Contact</a></li>
        <li><a href="about.html">About</a></li>
      </ul>
    </nav>
  </header>

  <section class="contact">
    <h2>Contact Us</h2>
    <p>Email: TechnoBrothers1111@gamil.com</p>
    <p>Phone: +91 9529191967</p>

    <?php if (!empty($success)) echo "<p class='success'>$success</p>"; ?>
    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="POST" class="contact-form">
      <input type="text" name="name" placeholder="Your Name" required />
      <input type="email" name="email" placeholder="Your Email" required />
      <textarea name="message" placeholder="Your Message..." required></textarea>
      <button type="submit">Send Message</button>
    </form>
  </section>

</body>
</html>
