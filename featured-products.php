<?php
include('conn.php');
?>
<h2 class="text-center mb-4">Featured Products</h2>
<div class="row">
<?php
$featured = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC LIMIT 6"); // latest 6 products
while($row = mysqli_fetch_assoc($featured)): ?>
    <div class="col-md-4 mb-4 d-flex align-items-stretch">
        <div class="product-card p-3 shadow-sm">
            <img src="images/<?php echo $row['image']; ?>" alt="Product" class="img-fluid">
            <div class="mt-3 d-flex flex-column flex-grow-1">
                <h5><?php echo $row['name']; ?></h5>
                <p><?php echo $row['description']; ?></p>
                <div class="price">Rs. <?php echo number_format($row['price']); ?></div>
                <div class="product-actions mt-auto">
                    <a href="product-detail.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">View Details</a>
                    <?php if($is_logged_in): ?>
                    <form method="POST" action="add-to-cart.php" class="d-inline">
                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                        <button type="submit" class="btn btn-success btn-sm">Add to Cart</button>
                    </form>
                    <?php else: ?>
                    <a href="auth/login.php" class="btn btn-success btn-sm">Add to Cart</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php endwhile; ?>
</div>
