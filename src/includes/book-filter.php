<?php

$current = $_GET['filter'] ?? 'all';

$allClass = '';
$availableClass = '';
$borrowedClass = '';

if($current === 'all'){
    $allClass = 'active';
}

if($current === 'available') {
    $availableClass = 'active';
}

if($current === 'borrowed') {
    $borrowedClass = 'active';
}

?>

<div class="filter-links">
    <a class="<?php echo $allClass; ?>" href="?filter=all">
        すべて
    </a>

    <a class="<?php echo $availableClass; ?>" href="?filter=available">
        在庫あり
    </a>

    <a class="<?php echo $borrowedClass; ?>" href="?filter=borrowed">
        貸出中
    </a>
</div>