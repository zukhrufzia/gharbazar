
<?php
session_start();
include('../conn.php'); 
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'buyer') {
    header("Location: ../login.php");
    exit();
}

include('navbar.php');
include('navtop.php');


$buyer_id = $_SESSION['id'];

if (isset($_POST['submit_feedback'])) {
    $customer_name = trim($_POST['customer_name']);
    $review = trim($_POST['review']);

    // Image upload
    $image_name = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $tmp_name = $_FILES['image']['tmp_name'];
        $image_name = time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($tmp_name, "../images/" . $image_name);
    }

    if ($customer_name && $review) {
        $sql = "INSERT INTO testimonial(customer_name, review, image, created_at) 
                VALUES (?, ?, ?, NOW())";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $customer_name, $review, $image_name); // <-- use $image_name
        if ($stmt->execute()) {
            echo "<script>alert('Thank you! Your feedback has been submitted.');
                  window.location.href='feedback.php';</script>";
        } else {
            echo "<script>alert('Failed to submit feedback. Please try again.');
                  window.location.href='feedback.php';</script>";
        }
        $stmt->close();
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Feedback - GharBazaar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
    <link rel="stylesheet" href="../css/normalize.css" />
    <link rel="stylesheet" href="../icomoon/icomoon.css" />
    <link rel="stylesheet" href="../css/vendor.css" />
    <link rel="stylesheet" href="../css/style.css" />
<style>
body { background-color: #f7f5f0; }
#contact { padding-top: 90px; padding-bottom: 90px; }
form.p-4 { background-color: #fff; padding: 40px 30px; border-radius: 12px; box-shadow: 0 6px 15px rgba(109, 82, 0, 0.15); max-width: 500px; margin: 0 auto; }
form h2 { text-align: center; font-size: 1.8rem; font-weight: 700; color: #222; margin-bottom: 30px; }
.form-control { border-radius: 6px; border: 1.5px solid #d2a100; box-shadow: none; }
.form-control:focus { border-color: #6d5200; box-shadow: 0 0 8px rgba(109,82,0,0.3); outline:none; }
 .btn-outline-dark{
     background-color: #C5A992 !important;   /* light coffee background */
    color: #fff !important;    
      border: none;
      border-radius: 25px;
      font-weight: 600;
      padding: 10px 25px;
      width: 100%;
      transition: background-color 0.3s ease;
    }
    
.btn-outline-dark:hover,
.btn-outline-dark:focus {
    background-color:#6d5200 !important;   /* darker coffee on hover */
    color: #fff !important;
    border-color:#6d5200 !important;
    transform: translateY(-2px);            /* smooth hover lift */
}

.alert { border-radius:6px; }
</style>
</head>
<body>

<section id="contact">
<div class="container">
    <div class="row justify-content-center mb-5">
        <div class="col-md-8 col-lg-6">
           
            <form method="POST" enctype="multipart/form-data" class="p-4 rounded shadow-sm">
                <h2>Feedback Form</h2>

                <div class="mb-4">
                    <label for="customer_name" class="form-label">Full Name</label>
                    <input type="text" id="customer_name" name="customer_name" class="form-control" required>
                </div>

                <div class="mb-4">
                    <label for="review" class="form-label">Review</label>
                    <textarea id="review" name="review" class="form-control" rows="5" required></textarea>
                </div>

                <div class="mb-4">
                    <label for="image" class="form-label">Upload Image (optional)</label>
                    <input type="file" id="image" name="image" class="form-control">
                </div>

                <button type="submit" name="submit_feedback" class="btn-outline-dark">Submit Feedback</button>
            </form>
        </div>
    </div>
</div>
</section>

<?php include('footer.php'); ?>
</body>
</html>
