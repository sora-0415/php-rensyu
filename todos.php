<?php
try {
    $pdo = new PDO(
        'mysql:host=mysql;dbname=mydb;charset=utf8mb4',
        'dbuser',
        'dbpass',
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
    
    // プリペアドステートメントでSELECT
    $stmt = $pdo->prepare('SELECT * FROM todos WHERE status = :status');
    $stmt->bindValue(':status', 0, PDO::PARAM_INT);
    $stmt->execute();
    
    $todos = $stmt->fetchAll();
    
    echo "<h1>未完了のTODO</h1>";
    echo "<ul>";
    foreach ($todos as $todo) {
        echo "<li>ID: {$todo['id']}, Title: {$todo['title']}</li>";
    }
    echo "</ul>";
    
} catch (PDOException $e) {
    echo "❌ エラー: " . $e->getMessage();
}
?>