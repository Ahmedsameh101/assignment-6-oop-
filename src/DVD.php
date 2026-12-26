<?php
declare(strict_types=1);

require_once __DIR__ . '/LibraryItem.php';

class DVD extends LibraryItem
{
    private int $durationMinutes;
    private string $regionCode;

    public function __construct(
        int $id,
        string $title,
        int $year,
        int $durationMinutes,
        string $regionCode
    ) {
        parent::__construct($id, $title, $year);
        if ($durationMinutes <= 0) {
            throw new InvalidArgumentException('Duration must be greater than 0.');
        }
        $this->durationMinutes = $durationMinutes;
        $this->regionCode = $regionCode;
    }

    public function getDurationMinutes(): int
    {
        return $this->durationMinutes;
    }

    public function getRegionCode(): string
    {
        return $this->regionCode;
    }

    public function getInfo(): string
    {
        return parent::getInfo() . sprintf(
            ' | Duration: %d min | Region: %s',
            $this->durationMinutes,
            $this->regionCode
        );
    }
}
