<?php
    class Book{
        private string $title;
        private string $author;
        private int $id;
        private bool $isBorrowed;

        public function __construct(int $id, string $title, string $author, bool $isBorrowed){
            $this->id = $id;
            $this->title = $title;
            $this->author = $author;
            $this->isBorrowed = $isBorrowed;
        }

        public function getId(): int {
            return $this->id;
        }
        public function getTitle(): string{
            return $this->title;
        }
        public function getAuthor(): string{
            return $this->author;
        }
        public function getBorrowed(): bool{
            return $this->isBorrowed;
        }

        public function toggleBorrowed(): void{
            $this->isBorrowed = !$this->isBorrowed;
        }

    }
?>