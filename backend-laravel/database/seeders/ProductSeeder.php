<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Subcategory;
use App\Models\UnitOfMeasurement;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::firstOrCreate(
            ['name' => 'Vehículos'],
            ['description' => 'Productos relacionados con vehículos']
        );

        $subcategory = Subcategory::firstOrCreate(
            ['category_id' => $category->id, 'name' => 'Camiones'],
            ['description' => 'Camiones y vehículos de carga']
        );

        $uom = UnitOfMeasurement::firstOrCreate(
            ['name' => 'Unidad'],
            ['description' => 'Unidad individual']
        );

        Product::firstOrCreate(
            ['sku' => 'TRUCK-001'],
            [
                'name' => 'Camión de carga',
                'description' => 'Camión de carga para pruebas de YOLOv8',
                'subcategory_id' => $subcategory->id,
                'unit_of_measurement_id' => $uom->id,
                'sale_price' => 50000.00,
                'min_stock' => 1,
                'codigo_ia' => 'truck',
                'is_active' => true,
                'image_url' => null,
            ]
        );
    }
}