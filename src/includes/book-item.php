<?php
/** @var Book $book */
?>

<!--foreachの中身を移植した形-->
<div class="book-card">
    <p>
        <span class="label">ID：</span>
        <?php echo $book->getId(); ?>
    </p>

    <p>
        <span class="label">タイトル：</span>
        <?php echo $book->getTitle(); ?>
    </p>

    <p>
        <span class="label">著者名：</span>
        <?php echo $book->getAuthor(); ?>
    </p>

    <p>
        <span class="label">状態：</span>

        <?php if ($book->getBorrowed()): ?>
            <span class="borrowed">貸出中</span>
        <?php else: ?>
            <span class="available">在庫あり</span>
        <?php endif; ?>
    </p>

    <form action="toggle.php" method="post">
        <input
            type="hidden"
            name="id"
            value="<?php echo $book->getId(); ?>"
        >
        <button type="submit">貸出切替</button>
    </form>

    <form
        action="delete.php"
        method="post"
        onsubmit="return confirm('本当に削除しますか？');"
    >
        <input
            type="hidden"
            name="id"
            value="<?php echo $book->getId(); ?>"
        >
        <button type="submit" class="delete-button">削除</button>
    </form>
</div>