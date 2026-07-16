<?php
require_once __DIR__ . '/classes/Book.php';
require_once __DIR__ . '/classes/BookRepository.php';

session_start();

$id = (int)($_POST['id'] ?? 0);

$repository = new BookRepository($_SESSION['books']);

$repository->delete($id);

$_SESSION['books'] = $repository->getBooks();

header('Location: books.php');
exit;

?>
