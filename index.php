<?php
// require the DB connect file
require 'db.php';
// get current date and time (2016-01-16 09:58:23)
// $created_at = date('Y-m-d H:i:s');

try{
    $pdo = new PDO($dsn, $user, $pass);
} catch (PDOException $e){
    die("Connection failed: " . $e->getMessage());
}
// Handle POST request (Save data)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['msg'])){
    $username = $_POST['user'];
    $content = $_POST['msg'];

    // Prepare the SQL
    $sql = "INSERT INTO messages (user, msg) VALUES (?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$username, $content]);

    // Redirect to prevent submission on refresh
    header("Location: index.php");
    exit();
}
// fetch all messages
$stmt = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC");
$messages = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Message Board</title>
</head>
<body>
    <h3>Message Board</h3>
    <form method="POST">
        <input type="text" name="user" placeholder="Name" required /><br />
        <textarea name="msg" placeholder="Your message..." required></textarea><br />
        <button type="submit">Post</button>
    </form>
    <hr />
    <?php foreach ($messages as $row): ?>
        <p>
            <strong><?php echo htmlspecialchars($row['user']); ?>:</strong>
            <?php echo htmlspecialchars($row['msg']); ?>
            <small>(<?php echo $row['created_at']; ?>)</small> 
            <a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?');" style="color:red;" title="Delete">Delete</a>
    </p>
    <?php endforeach; ?>
    
</body>
</html>