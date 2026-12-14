<?php
require_once 'db.inc';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Search Movies</title>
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

        table {
            border-collapse: collapse;
            width: 80%;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #fefefe;
        }

        .btn {
            background: #28a745;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 3px;
        }
    </style>
</head>

<body>
    <nav>
        <a href="index.php">Back to Main Page</a> |
        <a href="search.php">Search Movie Title</a>
    </nav>
    <hr>
    <h2>Search for a Movie Title</h2>
    <form method="GET" action="search.php">
        <label for="title">Enter Partial Title:</label>
        <input type="text" id="title" name="search_title" required
            value="<?php echo isset($_GET['search_title']); ?> ">
        <button type="submit">Search</button>
    </form>
    <?php
    if (isset($_GET['search_title']) && !empty($_GET['search_title'])) {
        $search = $conn->real_escape_string($_GET['search_title']);
        $sql = "SELECT f.film_id, f.title, c.name AS category_name, f.release_year
            FROM film f
            LEFT JOIN film_category fc ON f.film_id = fc.film_id
            LEFT JOIN category c ON fc.category_id = c.category_id
            WHERE f.title LIKE '%$search%'
            ORDER BY f.title ASC";
        $result = $conn->query($sql);
        echo "<h3>Search Results</h3>";
        if ($result && $result->num_rows > 0) {
            echo "<table>";
            echo "<tr><th>Title</th><th>Category</th><th>Release Year</th><th>Action</th></tr>";
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['title']) . "</td>";
                echo "<td>" . htmlspecialchars($row['category_name'] ?? 'N/A') . "</td>";
                echo "<td>" . htmlspecialchars($row["release_year"]) . "</td>";
                echo "<td><a class='btn' href='update.php?film_id=" . $row['film_id'] . "'>Update</a></td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No movies matched your search criteria.</p>";
        }
    }
    ?>
</body>

</html>