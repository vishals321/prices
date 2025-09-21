<?php
require_once '../config/database.php';
require_once '../templates/header.php';

$sql = "SELECT d.id, d.title, d.description, d.price, d.link, c.name AS category_name
        FROM deals d
        JOIN categories c ON d.category_id = c.id
        ORDER BY d.created_at DESC";
$result = $conn->query($sql);
?>

<h1>Latest Deals</h1>

<div class="deals-container">
    <?php if ($result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
            <div class="deal-card">
                <h2><?php echo htmlspecialchars($row['title']); ?></h2>
                <p class="category"><?php echo htmlspecialchars($row['category_name']); ?></p>
                <p><?php echo htmlspecialchars($row['description']); ?></p>
                <p class="price">$<?php echo htmlspecialchars($row['price']); ?></p>
                <a href="<?php echo htmlspecialchars($row['link']); ?>" target="_blank" class="deal-link">Get Deal</a>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No deals found.</p>
    <?php endif; ?>
</div>

<?php
$conn->close();
require_once '../templates/footer.php';
?>
