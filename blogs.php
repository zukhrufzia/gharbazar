<?php
include('conn.php');    

// Fetch latest 3 blogs
$blogs = mysqli_query($conn, "
    SELECT b.*, c.category_name
    FROM blogs b
    LEFT JOIN categories c ON b.category_id = c.id
    ORDER BY b.created_at DESC
    LIMIT 3
");
include('navbar.php'); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title></title>

 
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" type="text/css" href="css/normalize.css" />
  <link rel="stylesheet" type="text/css" href="icomoon/icomoon.css" />
  <link rel="stylesheet" type="text/css" href="css/vendor.css" />
  <link rel="stylesheet" type="text/css" href="css/style.css" />
  <link rel="stylesheet" type="text/css" href="style.css" />
  <style>
     body {
      background-color: #f7f5f0;
  
    }
.btn-outline-coffee {
    color: #6c757d;               /* grey text */
    border: 2px solid #6c757d;   /* grey border */
    border-radius: 30px;         /* rounded button */
    font-weight: 500;
    padding: 8px 20px;
    transition: all 0.3s ease;
    background-color: transparent;
}

.btn-outline-coffee:hover,
.btn-outline-coffee:focus {
    background-color: #6d5200;   /* coffee background */
    color: #fff;                 /* white text */
    border-color: #6d5200;
}


  </style>
</head>
<body>
<section id="latest-blog" class="py-5 my-5">
    <div class="container">
        <!-- Section Header -->
        <div class="section-header text-center mb-5">
            <div class="title"><span>Read our articles</span></div>
            <h2 class="section-title">Latest Articles</h2>
        </div>

        <div class="row g-4">
            <?php while($row = mysqli_fetch_assoc($blogs)) { ?>
                <div class="col-md-4">
                    <article class="blog-article card h-100 border-0 shadow-sm">
                        <figure class="m-0">
                            <img src="images/<?php echo $row['image']; ?>" 
                                 alt="Article Image" 
                                 class="img-fluid rounded-top" style="height:220px; object-fit:cover; width:100%;">
                        </figure>
                        <div class="post-item card-body d-flex flex-column">
                            <div class="meta-date text-muted mb-2" style="font-size:0.85rem;">
                                <?php echo date("M d, Y", strtotime($row['created_at'])); ?>
                            </div>
                            <h5 class="card-title mb-3">
                                <a href="blog_details.php?id=<?php echo $row['id']; ?>" class="text-decoration-none text-dark">
                                    <?php echo $row['title']; ?>
                                </a>
                            </h5>
                            <div class="mt-auto text-center">
                                <a href="blog_details.php?id=<?php echo $row['id']; ?>" 
                                   class="btn btn-outline-coffee btn-sm">
                                   Read More
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
            <?php } ?>
        </div>

        <!-- View All Articles Button -->
        
    </div>
</section>


<?php include('footer.php'); ?>
  </body>
    </html>
