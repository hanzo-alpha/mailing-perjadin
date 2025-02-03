<?php

declare(strict_types=1);

namespace App\Traits;

trait HasGlobalFilters
{
    protected function getFilters(): array
    {
        return [
            'tipe' => $this->filters['tipe'] ?? null,
            'provinsi' => $this->filters['provinsi'] ?? null,
            'kabupaten' => $this->filters['kabupaten'] ?? null,
        ];
    }
}
