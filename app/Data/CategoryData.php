<?php

namespace App\Data;

class CategoryData
{
    public static function all(): array
    {
        return [
            'Cuidado personal' => ['Protección solar', 'Limpieza facial', 'Hidratación'],
            'Cabello' => ['Shampoo', 'Acondicionador'],
            'Higiene' => ['Desodorantes', 'Jabones'],
            'Perfumería' => ['Perfumes'],
        ];
    }
}
