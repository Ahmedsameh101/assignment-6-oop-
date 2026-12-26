<?php
declare(strict_types=1);

require_once __DIR__ . '/LibraryItem.php';

class Book extends LibraryItem
{
    private string $author;
    private int $pages;

    public function __construct(int $id, string $title, int $year, string $author, int $pages)
    {
        parent::__construct($id, $title, $year);
        if ($pages <= 0) {
            throw new InvalidArgumentException('Pages must be greater than 0.');
        }
        $this->author = $author;
        $this->pages = $pages;
    }

    public function getAuthor(): string
    {
        return $this->author;
    }

    public function getPages(): int
    {
        return $this->pages;
    }

    public function getInfo(): string
    {
        return parent::getInfo() . sprintf(' | Author: %s | Pages: %d', $this->author, $this->pages);
    }
}
