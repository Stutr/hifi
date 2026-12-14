<?php
require_once 'db.inc';
$message = "";
if ($_SERVER["REQUEST_METHOD"] === 'POST' && isset($_POST['film_id'], $_POST['release_year'])) {
    $film_id = (int) $_POST['film_id'];
    $new_year = (int) $_POST['release_year'];
    $update_sql = "UPDATE film SET release_year = $new_year WHERE film_id = $film_id";
    if ($conn->query($update_sql) === TRUE) {
        $message = "<p style='color:green; font-weight: bold;'>Release year updated successfully!</p>";
    } else {
        $message = "<p style='color: red;'>Error updating record: " . $conn->error . "</p>";
    }
}
$film_id = isset($_REQUEST['film_id']) ? (int) $_REQUEST['film_id'] : 0;
if ($film_id === 0) {
    die("Invalid Film ID. <a href='search.php'>Go back to search</a>");
}
$sql = "SELECT f.film_id, f.title, f.release_year, c.name AS category_name,
        GROUP_CONCAT(CONCAT(a.first_name, '', a.last_name) SEPERATOR', ') AS actor_list
    FROM film f
    LEFT JOIN film_category fc ON f.film_id=fc.film_id
    LEFT JOIN category c ON fc.category_id=c.category_id
    LEFT JOIN film_actor fa ON f.film_id=fa.film_id
    LEFT JOIN actor a ON fa.actor_id=a.actor_id
    WHERE f.film_id = $film_id
    GROUP BY f.film_id";
$result = $conn->query($sql);
$film_data = $result ? $result->fetch_assoc() : null;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Film - <?php echo htmlspecialchars($film_data['title']); ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            line-height: 1.6;
        }

        nav a {
            margin-right: 15px;
            text-decoration: none;
            font-weight: bold;
            color: #0066cc;
        }

        .card {
            border: 1px solid #ccc;
            padding: 20px;
            width: 60%;
            background: #fdfdfd;
            border-radius: 5px;
        }

        .field {
            margin-bottom: 15px;
        }

        label {
            font-weight: bold;
            display: block;
        }
    </style>
</head>

<body>
    <nav>
        <a href="index.php">Main Page</a> |
        <a href="search.php">Back to Search</a>
    </nav>
    <hr>
    <h2>Film Details & Update</h2>
    <?php echo $message; ?>
    <?php if ($film_data): ?>
        <div class="card">
            <div class="field">
                <label>Move Title:</label>
                <span><?php echo htmlspecialchars($film_data['title']); ?></span>
            </div>
            <div class="field">
                <label>Category:</label>
                <span><?php echo htmlspecialchars($film_data['category_name'] ?? 'N/A'); ?></span>
            </div>
            <div class="field">
                <label>Cast Members (SQL JOIN Example):</label>
                <span><?php echo htmlspecialchars($film_data['actor_list'] ?? 'No actors listed'); ?></span>
            </div>
            <form method="POST" action="update.php">
                <input type="hidden" name="film_id" value="<?php echo $film_data['film_id']; ?>">
                <div class="field">
                    <label for="release_year">Release Year (Editable):</label>
                    <input type="number" id="release_year" name="release_year"
                        value="<?php echo htmlspecialchars($film_data['release_year']); ?>" required min="1900" max="2100">
                </div>
                <button type="submit">Save Changes</button>
            </form>
        </div>
        <?php else: ?>
        <p> Film record not found. </p>
        <?php endif; ?>
</body>

</html>