<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function home()
    {
        $productos = [
            [
                'nombre' => 'Protector Solar Facial FPS 50',
                'marca' => 'Dermaglós',
                'precio' => '18.500',
                'imagen' => 'protector-solar.jpg',
                'ranking' => '★★★★★',
                'calificaciones' => '5',
            ],
            [
                'nombre' => 'Agua Micelar Skin Active x 400 ml',
                'marca' => 'Garnier',
                'precio' => '24.990',
                'imagen' => 'agua-micelar.jpg',
                'ranking' => '★★★★☆',
                'calificaciones' => '10',
            ],
            [
                'nombre' => 'Shampoo Anticaída x 300 ml',
                'marca' => 'Pantene',
                'precio' => '12.023',
                'imagen' => 'shampoo-anticaida.jpg',
                'ranking' => '★★★☆☆',
                'calificaciones' => '2',
            ],
            [
                'nombre' => 'Crema Corporal Soft Milk 5 en 1 Piel Seca x 400 ml',
                'marca' => 'Nivea',
                'precio' => '12.762',
                'imagen' => 'crema-corporal.jpg',
                'ranking' => '★☆☆☆☆',
                'calificaciones' => '100+',
            ],
            [
                'nombre' => 'Desodorante Antitranspirante Original Roll-On x 50 ml',
                'marca' => 'Dove',
                'precio' => '3.765',
                'imagen' => 'desodorante-antitranspirante.jpg',
                'ranking' => '★★★★★',
                'calificaciones' => '5',
            ],
            [
                'nombre' => 'EDP Intimate Daydream x 100 ml',
                'marca' => 'Women Secret',
                'precio' => '54.899',
                'imagen' => 'EDP.jpg',
                'ranking' => '★★★★★',
                'calificaciones' => '5',
            ],
        ];

        return view('home', [
            'productos' => $productos,
        ]);
    }
}
