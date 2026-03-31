<?php
error_reporting(E_ALL);
// include DB Conn file
include 'db.php';

// create PDO and try to connect
try{
    $pdo = new PDO($dsn, $user, $pass);
} catch (PDOException $e){
    die("Connection failed: " . $e->getMessage());
}
// Get the ID from the URL
if (isset($_GET['id'])){
    // cast to INT for safety
    $id = (int)$_GET['id'];
    
    // Prepare SQL DELETE Statement
    $stmt = $pdo->prepare("DELETE FROM messages WHERE id = ?");
    // Execute SQL and Redirect
    if ($stmt->execute([$id])){
        header("Location: index.php?msg=deleted");
        exit();
    }
}
?>