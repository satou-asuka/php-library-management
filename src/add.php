<?php
require_once __DIR__ . '/classes/Book.php';
require_once __DIR__ . '/classes/BookRepository.php';
session_start();

//入力値を取得
$title = trim($_POST['title'] ?? '');
$author = trim($_POST['author'] ?? '');

//バリデーション
if ($title === '' || $author === ''){
    header('Location: index.php');
    exit;
}

$repository = new BookRepository($_SESSION['books']);
$nextId = $repository->getNextId();

//Bookクラスのコンストラクタにtitleとauthorが渡された
$newBook = new Book(
    $nextId,
    $title,
    $author,
    false
);

//repositoryに追加処理を投げる
$repository->add($newBook);

//セッションへ保存
$_SESSION['books'] = $repository->getBooks();

//indexへ戻る
header('Location: books.php');
exit;
?>
