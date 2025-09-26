<?php
include('conn.php');

if (isset($_POST['save'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $query = "INSERT INTO `contact` (`name`, `email`, `subject`, `message`) 
              VALUES ('$name', '$email', '$subject', '$message')";

    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Your message has been sent successfully!');
                window.location.href = 'contact.php';
              </script>";
    } else {
        echo "<script>
                alert('Something went wrong. Please try again.');
                window.location.href = 'contact.php';
              </script>";
    }
}
?>