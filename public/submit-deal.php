<?php
require_once '../config/database.php';
require_once '../templates/header.php';

// If the user is not logged in, redirect to the login page
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

$title = $description = $price = $link = $category_id = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die('CSRF token validation failed.');
    }

    // Basic validation
    if (empty(trim($_POST["title"]))) {
        $errors[] = "Title is required.";
    } else {
        $title = trim($_POST["title"]);
    }

    if (empty(trim($_POST["description"]))) {
        $errors[] = "Description is required.";
    } else {
        $description = trim($_POST["description"]);
    }

    if (empty(trim($_POST["price"]))) {
        $errors[] = "Price is required.";
    } elseif (!is_numeric($_POST["price"])) {
        $errors[] = "Price must be a number.";
    } else {
        $price = trim($_POST["price"]);
    }

    if (empty(trim($_POST["link"]))) {
        $errors[] = "Link is required.";
    } else {
        $link = trim($_POST["link"]);
    }

    if (empty($_POST["category_id"])) {
        $errors[] = "Category is required.";
    } else {
        $category_id = $_POST["category_id"];
    }

    if (empty($errors)) {
        $sql = "INSERT INTO deals (title, description, price, link, category_id) VALUES (?, ?, ?, ?, ?)";

        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("ssdsi", $param_title, $param_description, $param_price, $param_link, $param_category_id);

            $param_title = $title;
            $param_description = $description;
            $param_price = $price;
            $param_link = $link;
            $param_category_id = $category_id;

            if ($stmt->execute()) {
                // Redirect to homepage to see the new deal
                header("location: index.php");
                exit;
            } else {
                echo "<p>Something went wrong. Please try again later.</p>";
            }
            $stmt->close();
        }
    } else {
        foreach ($errors as $error) {
            echo "<p style='color:red;'>$error</p>";
        }
    }
}

// Fetch categories for the dropdown
$category_sql = "SELECT id, name FROM categories ORDER BY name";
$category_result = $conn->query($category_sql);

// Generate CSRF token
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

?>

<h2>Submit a New Deal</h2>
<form action="submit-deal.php" method="post">
    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
    <div>
        <label>Title</label>
        <input type="text" name="title" value="<?php echo htmlspecialchars($title); ?>">
    </div>
    <div>
        <label>Description</label>
        <textarea name="description"><?php echo htmlspecialchars($description); ?></textarea>
    </div>
    <div>
        <label>Price</label>
        <input type="text" name="price" value="<?php echo htmlspecialchars($price); ?>">
    </div>
    <div>
        <label>Link</label>
        <input type="text" name="link" value="<?php echo htmlspecialchars($link); ?>">
    </div>
    <div>
        <label>Category</label>
        <select name="category_id">
            <option value="">Select a category</option>
            <?php
            if ($category_result->num_rows > 0) {
                while($row = $category_result->fetch_assoc()) {
                    $selected = ($category_id == $row['id']) ? 'selected' : '';
                    echo "<option value='" . $row['id'] . "' $selected>" . htmlspecialchars($row['name']) . "</option>";
                }
            }
            ?>
        </select>
    </div>
    <div>
        <input type="submit" value="Submit Deal">
    </div>
</form>

<?php
$conn->close();
require_once '../templates/footer.php';
?>
