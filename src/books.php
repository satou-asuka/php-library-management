<?php
require_once __DIR__ . '/classes/Book.php';
require_once __DIR__ . '/classes/BookRepository.php';

session_start();

$appTitle = "図書館蔵書システム";
$description = "PHPで蔵書を管理します";


if (!isset($_SESSION['books'])) {
    $_SESSION['books'] = [
        new Book(1, 'JavaScript入門', '山田太郎', false),
        new Book(2, 'PHP実践ガイド', '佐藤花子', true),
        new Book(3, 'Laravel基礎', '鈴木一郎', false),
    ];
}

$repository = new BookRepository($_SESSION['books']);

$books = $repository->getBooks();

$total = $repository->getTotal();
$available = $repository->getAvailableCount();
$borrowed = $repository->getBorrowedCount();

?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>図書館蔵書システム</title>
    <link rel="stylesheet" href="css/stylesheet.css">
</head>
<body>
    <h1><?php echo $appTitle; ?></h1>
    <h3><?php echo $description; ?></h3>

    <div id="book-list">
    <?php require_once __DIR__ . '/includes/book-filter.php'; ?>

    <?php foreach ($books as $book): ?>
        <?php
        $filter = $_GET['filter'] ?? 'all';
        
        //在庫ありボタンをおしたとき、貸出中(true)だったら次に行く
        if($filter === 'available' && $book->getBorrowed()) {
            continue;
        }
        //貸出中ボタンをおしたとき、在庫あり(false)だったら次に行く
        if($filter === 'borrowed' && !$book->getBorrowed()) {
            continue;
        }
        ?>

        <!--onceだと1回しか読まれない-->
        <?php require __DIR__ . '/includes/book-item.php'; ?>

    <?php endforeach; ?>

    <?php require_once __DIR__ . '/includes/book-summary.php'; ?>

    <?php require_once __DIR__ . '/includes/book-form.php'; ?>

    </div>

    <script>
        // ページを離れる直前にスクロール位置を保存
        window.addEventListener('beforeunload', function () {
            sessionStorage.setItem('scrollY', window.scrollY);
        });

        // ページを開いたら保存した位置へ戻す
        window.addEventListener('load', function () {
            const scrollY = sessionStorage.getItem('scrollY');

            if (scrollY !== null) {
                window.scrollTo(0, Number(scrollY));
                sessionStorage.removeItem('scrollY');
            }
        });
    </script>

</body>
</html>
