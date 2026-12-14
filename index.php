<?php
require_once 'db.inc';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Sakila Explorer - CS Principles</title>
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
            width: 50%;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f4f4f4;
        }
    </style>
</head>

<body>
    <h1>Sakila Film Database Explorer</h1>
    <nav>
        <a href=" index.php?page=report">Report - Categories</a> |
        <a href="search.php">Search Movie Title</a>
    </nav>
    <hr>
    <?php
    $page = isset($_GET['page']) ? $_GET['page'] : 'report';
    if ($page === 'report') {
        echo "<h2>Report: Movie Count by Category</h2>";
        $sql = "SELECT c.name AS category_name, COUNT(fc.film_id) AS movie_count
            FROM category c
            JOIN film_category fc ON c.category_id = fc.category_id
            GROUP BY c.name
            ORDER BY ASC";
        $result = $conn->query($sql);
        if ($result && $result->num_rows > 0) {
            echo "<table>";
            echo "<tr><th>Category Name</th><th>Total Movies</th></tr>";
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['category_name']) . "</td>";
                echo "<td>" . htmlspecialchars($row["movie_count"]) . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No categories found.</p>";
        }
    }
    ?>
</body>

</html>