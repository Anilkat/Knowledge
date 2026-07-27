<?php
$pdo = new PDO('sqlite:' . __DIR__ . '/../database/database.sqlite');
$stmt = $pdo->query("SELECT id, title, isbn, description FROM books WHERE title LIKE '%Clean Code%'");
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($books);
