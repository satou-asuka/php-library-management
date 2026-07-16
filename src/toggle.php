<?php
require_once __DIR__ . '/classes/Book.php';
require_once __DIR__ . '/classes/BookRepository.php';

session_start();

//POSTで送られた値は基本的に文字列になるので、整数変換が必要
$id = (int)$_POST['id'];

//毎回BookRepositoryのインスタンスを新しく作っている
$repository = new BookRepository($_SESSION['books']);

$repository->toggle($id);

$_SESSION['books'] = $repository->getBooks();

header('Location: books.php');
exit;

?>
