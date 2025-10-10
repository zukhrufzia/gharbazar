<?php
include('navbar.php');
include('conn.php');

$id = $_GET['id'];
$blog = mysqli_query($conn, "SELECT * FROM blogs WHERE id=$id");
$row = mysqli_fetch_assoc($blog);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" type="text/css" href="css/normalize.css" />
  <link rel="stylesheet" type="text/css" href="icomoon/icomoon.css" />
  <link rel="stylesheet" type="text/css" href="css/vendor.css" />
  <link rel="stylesheet" type="text/css" href="css/style.css" />
    <style>

.description-content h5 {
    font-weight: 600;
    color: #222;
}

.description-content p {
    margin-left: 15px;
    color: #555;
    line-height: 1.6;
}


</style>

</head>
<body>
    


<section id="blog-details" class="leaf-pattern-overlay py-5 my-4">
    <div class="corner-pattern-overlay"></div>
    <div class="container">
        <div class="row justify-content-center">

            <div class="col-md-10">

                <!-- Blog Image -->
                <figure class="text-center mb-4">
                    <img src="images/<?php echo $row['image']; ?>" 
                         alt="<?php echo $row['title']; ?>" 
                         class="img-fluid rounded shadow-lg">
                </figure>

                <!-- Blog Content -->
                <div class="product-entry text-center">
                    <h2 class="section-title divider mb-3">
                        <?php echo $row['title']; ?>
                    </h2>

                    <div class="author-name text-muted mb-4">
                        Posted on <?php echo date("F d, Y", strtotime($row['created_at'])); ?>
                    </div>

                    <p style="line-height:1.8; text-align:justify;">
                        <?php echo nl2br($row['content']); ?>
                    </p>

                 <!-- Description as Bullet Points -->
<?php
$desc = explode("\n", $row['description']);

if (!empty($desc)) {
    echo '<div class="description-content mt-4 text-start">';
    foreach ($desc as $point) {
        $point = trim($point);
        if ($point != "") {
            // Agar line number se start hoti hai (jaise "1." , "2." etc.) 
            if (preg_match('/^[0-9]+\./', $point)) {
                echo '<h5 class="mt-3 mb-2">' . htmlspecialchars($point) . '</h5>';
            } 
            // Agar normal line hai
            else {
                echo '<p class="mb-2">✔ ' . htmlspecialchars($point) . '</p>';
            }
        }
    }
    echo '</div>';
}
?>



                    <!-- Back Button -->
                    <div class="btn-wrap mt-4">
                        <a href="blogs.php" class="btn-accent-arrow">
                            ← Back to Blogs
                        </a>
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>

<?php include('footer.php'); ?>
</body>
</html>