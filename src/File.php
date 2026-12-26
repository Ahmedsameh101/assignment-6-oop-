<?php
declare(strict_types=1);

class File
{
    private string $name;
    private float $size;

    public function __construct(string $name, float $size)
    {
        if ($size < 0) {
            throw new InvalidArgumentException('Size cannot be negative.');
        }
        $this->name = $name;
        $this->size = $size;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getSize(): float
    {
        return $this->size;
    }

    /**
     * Sum the sizes of many File objects.
     *
     * @param array<int, File> $files
     */
    public static function getTotalSize(array $files): float
    {
        $total = 0.0;
        foreach ($files as $file) {
            if (!$file instanceof self) {
                throw new InvalidArgumentException('Every element must be a File object.');
            }
            $total += $file->getSize();
        }
        return $total;
    }
}
