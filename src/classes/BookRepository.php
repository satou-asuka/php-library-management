<?php
class BookRepository{
    private array $books = [];

    //arrayは型指定
    public function __construct(array $books)
    {
        $this->books = $books;
    }

    public function getBooks(): array
    {
        return $this->books;
    }

    //ID生成
    public function getNextId(): int{
        $maxId = 0;
        foreach($this->books as $book){
            if($book->getId() > $maxId){
                $maxId = $book->getId();
            }
        }
        return $maxId + 1;
    }

    //書籍追加
    public function add(Book $book): void{
        $this->books[] = $book;
    }

    //貸出切替
    public function toggle(int $id): void{
        foreach($this->books as $book){
            if($book->getId() === $id) {
                $book->toggleBorrowed();
                break;
            }
        }
    }

    //削除
    public function delete(int $id): void{
        foreach($this->books as $index => $book){
            if($book->getId() === $id) {
                //unsetするとidが自動で詰まらない
                unset($this->books[$index]);
                break;
            }
        }
        $this->books = array_values($this->books);
    }

    //すべて
    public function getTotal(): int
    {
        return count($this->books);
    }

    //貸出可能
    public function getAvailableCount(): int
    {
        $count = 0;

        foreach ($this->books as $book){
            if(!$book->getBorrowed()) {
                $count++;
            }
        }
        return $count;
    }

    public function getBorrowedCount(): int
    {
        $count = 0;

        foreach($this->books as $book){
            if($book->getBorrowed()){
                $count++;
            }
        }
        return $count;
    }
    
}



?>