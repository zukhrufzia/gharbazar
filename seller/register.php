<?php 
include('header.php');
include('../conn.php');

if (isset($_POST['register'])) {
    // Collect form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role =strtolower( $_POST['role']);
    // If role is seller, status should be pending
    $status=($role==='seller')?'pending':'approved';

    $sql =("INSERT INTO `users` (`name`, `email`, `role`, `password`,`status`) VALUES (?, ?, ?, ?,?)");
 $result= $conn->prepare($sql);
    // Bind parameters
    $result->bind_param("sssss", $name, $email, $role, $password,$status);
$result->execute();
if($role==='seller')
{

    echo "<script>
                alert('Registration successful. Please wait for admin approval.');
                window.location.href='login.php';
            </script>";
    
}
    else {
        echo "Registration successful. You can log in now.";
    }
}
?>







<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Contact Us</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" type="text/css" href="../css/normalize.css">
  <link rel="stylesheet" type="text/css" href="../icomoon/icomoon.css">
  <link rel="stylesheet" type="text/css" href="../css/vendor.css">
  <link rel="stylesheet" type="text/css" href="../css/style.css">

  <style>
    #contact {
      padding-top: 80px;
      padding-bottom: 80px;
      background-color: #F3F2EC;
    }

    .contact-info {
      background-color: #fff;
      padding: 30px;
      border-left: 4px solid #000;
    }

    .contact-info h3 {
      font-size: 24px;
      margin-bottom: 20px;
      font-weight: 600;
    }

    .contact-info ul {
      padding-left: 0;
      list-style: none;
    }

    .contact-info li {
      margin-bottom: 10px;
      font-size: 15px;
    }

    form h2 {
      font-size: 26px;
      font-weight: 600;
      margin-bottom: 30px;
    }

    .form-control {
      border-radius: 0;
      box-shadow: none;
    }

    .btn-dark {
      border-radius: 0;
      font-weight: 500;
      text-transform: uppercase;
    }

    @media (max-width: 768px) {
      #contact {
        padding-top: 40px;
        padding-bottom: 40px;
      }
    }
  </style>
</head>

<body>

<section id="contact">
  <div class="container">
    <div class="row align-items-center justify-content-center mb-5 text-center">
      <div class="col-lg-8">
        <h2 class="fw-bold mt-2">register Here</h2>
        
      </div>
    </div>

    <div class="row align-items-center justify-content-center">
      <!-- Left info -->
 
      <!-- Right form -->
      <div class="col-md-7">
        <form  method="POST" class="p-4 bg-white rounded shadow-sm">
          <div class="mb-3">
            <label for="name" class="form-label">Full Name</label>
            <input type="text" id="name" name="name" class="form-control" required />
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Email Address</label>
            <input type="email" id="email" name="email" class="form-control" required />
          </div>
            <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" id="password" name="password" class="form-control" />
          </div>
            <div class="mb-3">
            <label for="Select Role" class="form-label">Select Role</label>
  <select name="role" class="form-control" required="" >
                        <option value="">Register As</option>
                        <option value="buyer">Buyer</option>
                        <option value="seller">Seller</option>
                       </select>
          
          </div>
            

          <button type="submit"  name="register" class="btn btn-dark px-4">Register</button>
          <p class="mt-3 text-dark">
    Already registered? 
    <a href="login.php" class="fw-bold text-decoration-none">Login here</a>
</p>
        </form>
      </div>
    </div>
  </div>
</section>
<?php
include('footer.php');
?>
</body>
</html>
