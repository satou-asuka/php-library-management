<?php

require_once __DIR__ . '/../classes/Book.php';
require_once __DIR__ . '/../classes/BookRepository.php';

session_start();

$repository = new BookRepository($_SESSION['books'] ?? []);

$books = $repository->getBooks();

$response = [];

foreach ($books as $book) {
    $response[] = [
        'id' => $book->getId(),
        'title' => $book->getTitle(),
        'author' => $book->getAuthor(),
        'isBorrowed' => $book->getBorrowed(),
    ];
}

// ここでJSONを返す
header('Content-Type: application/json; charaset=UTF-8');

echo json_encode($response, JSON_UNESCAPED_UNICODE);

?>