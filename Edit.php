<?php
include_once 'config/config_db.php';
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM books WHERE book_id = ?");
$stmt->execute([$id]);
$book = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Book</title>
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
        <h2 style="color: var(--primary); text-align: center;">Update Book Details</h2>
        <form method="POST">
            <label>Title:</label>
            <input type="text" name="title" value="<?= htmlspecialchars($book['title']) ?>" required>
            <label>Price:</label>
            <input type="number" name="price" step="0.01" value="<?= htmlspecialchars($book['price']) ?>" required>
            <button type="submit" name="update">Update Changes</button>
            <a href="index.php">Cancel</a>
        </form>
    </div>
</body>
</html>

<?php
if(isset($_POST['update'])) {
    $stmt = $pdo->prepare("UPDATE books SET title = ?, price = ? WHERE book_id = ?");
    $stmt->execute([$_POST['title'], $_POST['price'], $id]);
    header("Location: index.php");
}
?>
