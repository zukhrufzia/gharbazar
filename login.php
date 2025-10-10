<?php
session_start();
include('conn.php');
include('navbar.php');

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password_entered = $_POST['password'];

    // Prepare statement
    $sql = $conn->prepare("SELECT * FROM `users` WHERE email = ?");
    $sql->bind_param("s", $email);
    $sql->execute();
    $result = $sql->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Verify password (hashed)
        if (password_verify($password_entered, $row['password'])) {

            // Set session variables
            $_SESSION['id'] = $row['id'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['email'] = $row['email'];
            $_SESSION['role'] = $row['role'];
            $_SESSION['shop_name'] = $row['shop_name'];
            $_SESSION['logged_in'] = true;
$role = $row['role'];
$status = strtolower(trim($row['status'])); // trim and lowercase
            // Role-based redirection
       if ($role === 'seller') {
    if ($status === 'approved') {
        echo "<script>
            alert('Login Successful as Seller');
            window.location.href='seller/dashboard.php';
        </script>";
    } else {
        echo "<script>
            alert('Your Seller Account is pending Admin approval');
            window.location.href='login.php';
        </script>";
    }
}
elseif ($row['role'] === 'buyer') {
                echo "<script>
                    alert('Login Successful as Buyer');
                    window.location.href='user/products.php';
                </script>";
            } elseif ($row['role'] === 'admin') {
                echo "<script>
                    alert('Login Successful as Admin');
                    window.location.href='admin/dashboard.php';
                </script>";
            } else {
                echo "<script>
                    alert('Invalid Role!');
                </script>";
            }

        } else {
            echo "<script>
                alert('Invalid Email or Password');
            </script>";
        }
    } else {
        echo "<script>
            alert('Invalid Email or Password');
        </script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>About Us - GharBazaar</title>

 
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" type="text/css" href="css/normalize.css" />
  <link rel="stylesheet" type="text/css" href="icomoon/icomoon.css" />
  <link rel="stylesheet" type="text/css" href="css/vendor.css" />
  <link rel="stylesheet" type="text/css" href="css/style.css" />
  <style>

 body {
      background-color: #f7f5f0;
  
    }
    #contact {
      padding-top: 90px;
      padding-bottom: 90px;
     
    }

    form.p-4 {
      background-color: #fff;
      padding: 40px 30px;
      border-radius: 12px;
      box-shadow: 0 6px 15px rgba(109, 82, 0, 0.15);
      max-width: 500px;
      margin: 0 auto;
    }

  
       form h2 {
            text-align: center;
            font-size: 1.8rem;
            font-weight: 700;
            color: #222;
            margin-bottom: 30px;
            /* border-bottom: 2px solid #e0dcdc; */
            padding-bottom: 10px;
        }

    label.form-label {
      font-weight: 600;
      color: #222;
    }

    .form-control {
      border-radius: 6px;
      border: 1.5px solid #d2a100;
      box-shadow: none;
      transition: border-color 0.3s ease;
    }

    .form-control:focus {
      border-color: #6d5200;
      box-shadow: 0 0 8px rgba(109, 82, 0, 0.3);
      outline: none;
    }

    .btn-outline-coffee{
     background-color: #C5A992 !important;   /* light coffee background */
    color: #fff !important;    
      border: none;
      border-radius: 25px;
      font-weight: 600;
      padding: 10px 25px;
      width: 100%;
      transition: background-color 0.3s ease;
    }
    
.btn-outline-coffee:hover,
.btn-outline-coffee:focus {
    background-color:#6d5200 !important;   /* darker coffee on hover */
    color: #fff !important;
    border-color:#6d5200 !important;
    transform: translateY(-2px);            /* smooth hover lift */
}

     /* .btn-dark:hover {
       background-color: #856404;
           border-color:#856404;
    }  */

    p.mt-3.text-dark {
      text-align: center;
      font-weight: 500;
      color: #6d5200;
      margin-top: 20px;
    }

    p.mt-3.text-dark a {
      color: #6d5200;
      font-weight: 700;
      text-decoration: none;
      transition: color 0.3s ease;
    }

    p.mt-3.text-dark a:hover {
      color: #6d5200;
      text-decoration: underline;
    }

    @media (max-width: 576px) {
      form.p-4 {
        padding: 30px 20px;
      }
    }
  </style>
</head>

<body>
<section id="contact">
  <div class="container">
    <div class="row justify-content-center mb-5">
      <div class="col-md-8 col-lg-6">
        <form method="POST" class="p-4 rounded shadow-sm">
          <h2>Login Here</h2>

          <div class="mb-4">
            <label for="email" class="form-label">Email Address</label>
            <input type="email" id="email" name="email" class="form-control" required />
          </div>

          <div class="mb-4">
            <label for="password" class="form-label">Password</label>
            <input type="password" id="password" name="password" class="form-control" required />
          </div>

          <button type="submit" name="login" class="btn-outline-coffee">Login</button>

          <p class="mt-3 text-dark">
            Not registered yet? 
            <a href="register.php">Register here</a>
          </p>
        </form>
      </div>
    </div>
  </div>
</section>

<?php include('footer.php'); ?>
</body>
</html>
