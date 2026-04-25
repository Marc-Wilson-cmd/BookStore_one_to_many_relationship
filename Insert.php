<?php
include_once 'config/config_db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add New Author & Book</title>
    <style>
        :root {
            --bg: #0f1114; --primary: #b1bac7; --secondary: #674b4e;
            --accent: #9f927b; --text: #e5e8ec;
        }
        body {
            background-color: var(--bg); color: var(--text);
            font-family: sans-serif; display: flex;
            justify-content: center; align-items: center;
            height: 100vh; margin: 0;
        }
        .container {
            display: flex; flex-direction: column;
            background: #1a1d23; padding: 30px;
            border-radius: 8px; border: 1px solid var(--accent);
            width: 100%; max-width: 400px;
        }
        form { display: flex; flex-direction: column; gap: 15px; }
        input {
            padding: 12px; background: #252a31; color: var(--text);
            border: 1px solid var(--primary); border-radius: 4px;
        }
        button {
            background-color: var(--secondary); color: white;
            padding: 12px; border: none; border-radius: 4px;
            cursor: pointer; font-weight: bold;
        }
        button:hover { background-color: var(--accent); }
        a { color: var(--primary); text-align: center; margin-top: 10px; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <h2 style="color: var(--primary); text-align: center;">Register Entry</h2>
        <form method="POST" action="Insert.php">
            <input type="text" name="author_name" placeholder="Author Name" required>
            <input type="text" name="title" placeholder="Book Title" required>
            <input type="number" name="price" step="0.01" placeholder="Price (e.g. 19.99)" required>
            <button type="submit" name="submit">Save Record</button>
            <a href="index.php">View All Records</a>
        </form>
    </div>
</body>
</html>

<?php
if(isset($_POST['submit'])) {
    // 1. Insert Author
    $stmt1 = $pdo->prepare("INSERT INTO authors (name) VALUES (?)");
    $stmt1->execute([$_POST['author_name']]);
    $author_id = $pdo->lastInsertId();

    // 2. Insert Book linked to that Author (One-to-Many)
    $stmt2 = $pdo->prepare("INSERT INTO books (title, price, author_id) VALUES (?, ?, ?)");
    $stmt2->execute([$_POST['title'], $_POST['price'], $author_id]);
    
    header("Location: index.php");
}
?>
