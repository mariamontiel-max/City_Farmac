<?php

namespace App\Data;

class FilterData
{
    public static function all(): array
    {
        return [
            'Destacados',
            'Ranqueados mayor a menor',
            'Ranqueados menor a mayor',
            'A-Z',
            'Z-A',
        ];
    }
}
