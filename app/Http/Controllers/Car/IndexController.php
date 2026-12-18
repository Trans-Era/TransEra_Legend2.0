<?php

namespace App\Http\Controllers\Car;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Brand;
use App\Models\Type;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke() : View
    {
        return view('cars.index', [
            'cars' => Car::with(['brand', 'modele', 'type', 'descriptions'])->get(),
            'brands' => Brand::all()->keyBy('id'),
            'types' => Type::all()
        ]);
    }
}
