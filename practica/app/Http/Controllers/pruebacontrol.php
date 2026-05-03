<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class pruebacontrol extends Controller
{
    public function index()
    {
        $nombre = "Bryan";
        $fecha_nacimiento = "2000-01-01";
        $comidas_favoritas = ["Pupusas", "Pizza", "Tacos"];

        return view('pagina', compact('nombre', 'fecha_nacimiento', 'comidas_favoritas'));
    }

    private $productos = [
        [
            'id' => 1,
            'nombre' => 'Laptop HP',
            'precio' => 850.00,
            'categoria' => 'Computadoras',
            'stock' => 15
        ],
        [
            'id' => 2,
            'nombre' => 'Mouse Inalámbrico',
            'precio' => 25.50,
            'categoria' => 'Accesorios',
            'stock' => 50
        ],
        [
            'id' => 3,
            'nombre' => 'Monitor 24 pulgadas',
            'precio' => 140.00,
            'categoria' => 'Monitores',
            'stock' => 8
        ]
    ];

    public function catalogo()
    {
        $productos = $this->productos;
        return view('catalogo', compact('productos'));
    }

    public function mostrarProducto($id)
    {
        $producto = null;
        // Buscamos el producto por su id
        foreach ($this->productos as $p) {
            if ($p['id'] == $id) {
                $producto = $p;
                break;
            }
        }

        // Si no existe, podemos mostrar un error 404
        if (!$producto) {
            abort(404, 'Producto no encontrado');
        }

        return view('producto', compact('producto'));
    }
}
