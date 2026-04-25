<?php
include_once 'config/config_db.php';
$stmt = $pdo->query("SELECT authors.name, books.title, books.price, books.book_id
                     FROM authors
                     JOIN books ON authors.author_id = books.author_id");
$records = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Book Store Inventory</title>
    <style>
    :root {
        --bg: #0f1114;
        --primary: #b1bac7;
        --secondary: #674b4e;
        --accent: #9f927b;
        --text: #e5e8ec;
    }

    body {
        background-color: var(--bg);
        color: var(--text);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
        display: flex; /* Flexbox to center content */
        flex-direction: column;
        align-items: center;
        min-height: 100vh;
        padding: 20px;
    }

    h2 { color: var(--primary); border-bottom: 2px solid var(--secondary); }

    /* Flex Container for Forms and Buttons */
    .container {
        display: flex;
        flex-direction: column;
        gap: 15px;
        width: 100%;
        max-width: 600px;
        background: #1a1d23;
        padding: 20px;
        border-radius: 8px;
        border: 1px solid var(--accent);
    }

    input, select, button {
        padding: 10px;
        border-radius: 4px;
        border: 1px solid var(--primary);
        background: #252a31;
        color: var(--text);
    }

    button {
        background-color: var(--secondary);
        color: white;
        border: none;
        cursor: pointer;
        transition: 0.3s;
    }

    button:hover { background-color: var(--accent); }

    table {
        width: 100%;
        max-width: 800px;
        margin-top: 20px;
        border-collapse: collapse;
        background: #1a1d23;
    }

    th { background-color: var(--secondary); color: var(--text); padding: 12px; }
    td { border: 1px solid var(--accent); padding: 10px; text-align: center; }
    
    a { color: var(--primary); text-decoration: none; font-weight: bold; }
    a:hover { color: var(--accent); }
</style>
</head>
<body>
    <h2>📚 Book Store Management</h2>
    
    <div class="container">
        <a href="Insert.php">➕ Add New Entry</a>
        <table>
            <thead>
                <tr>
                    <th>Author</th>
                    <th>Book Title</th>
                    <th>Price</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT authors.name, books.title, books.price, books.book_id
                                     FROM authors
                                     JOIN books ON authors.author_id = books.author_id");
                while ($row = $stmt->fetch()) {
                    echo "<tr>
                            <td>{$row['name']}</td>
                            <td>{$row['title']}</td>
                            <td>\${$row['price']}</td>
                            <td>
                                <a href='Edit.php?id={$row['book_id']}'>Edit</a> |
                                <a href='Delete.php?id={$row['book_id']}' style='color:var(--secondary)'>Delete</a>
                            </td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
