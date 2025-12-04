<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = htmlspecialchars($_POST['fullname']);
  $email = htmlspecialchars($_POST['email']);
  $gender = htmlspecialchars($_POST['gender']);
  $course = htmlspecialchars($_POST['course']);
  $year = htmlspecialchars($_POST['year']);
  $message = htmlspecialchars($_POST['message']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Registration Submitted</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <h1>Registration Successful 🎉</h1>
  </header>

  <section>
    <h2>Submitted Information</h2>
    <p><strong>Name:</strong> <?= $name ?></p>
    <p><strong>Email:</strong> <?= $email ?></p>
    <p><strong>Gender:</strong> <?= $gender ?></p>
    <p><strong>Course:</strong> <?= $course ?></p>
    <p><strong>Year:</strong> <?= $year ?></p>
    <p><strong>Message:</strong> <?= $message ?></p>
  </section>

  <footer>
    <p>© 2025 Appi | Data displayed successfully</p>
  </footer>
</body>
</html>
