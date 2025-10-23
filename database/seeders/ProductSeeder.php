<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ⚠️ NOTE: Prices, quantities, and category IDs are placeholders.
        // Make sure category IDs (e.g., 1, 2, 3) exist in your 'categories' table.
        $products = [
            ['name' => 'PRICE Tag Gun', 'category_id' => 1, 'price' => 1500],
            ['name' => 'J.C.B 15KG', 'category_id' => 2, 'price' => 12000],
            ['name' => 'Makita LTH 12V', 'category_id' => 3, 'price' => 8500],
            ['name' => 'LG 4" Grinder', 'category_id' => 3, 'price' => 4500],
            ['name' => 'LG 7" Chain saw', 'category_id' => 3, 'price' => 9500],
            ['name' => 'MKT 4" Grinder', 'category_id' => 4, 'price' => 5000],
            ['name' => 'MKT 4" Cleaner', 'category_id' => 4, 'price' => 6000],
            ['name' => 'MKT 7" Grinder', 'category_id' => 4, 'price' => 7500],
            ['name' => 'MKT 9" Grinder', 'category_id' => 4, 'price' => 9000],
            ['name' => 'MKT Blower', 'category_id' => 4, 'price' => 5500],
            ['name' => 'MKT 13mm', 'category_id' => 4, 'price' => 4000],
            ['name' => 'MKT Spair Facility', 'category_id' => 4, 'price' => 1500],
            ['name' => 'MKT 38mm Demolation Hammer', 'category_id' => 4, 'price' => 18000],
            ['name' => 'MKT Pendulam Jigsaw', 'category_id' => 4, 'price' => 6500],
            ['name' => 'MKT Circular Saw 7"', 'category_id' => 4, 'price' => 8500],
            ['name' => 'MKT Jigsaw', 'category_id' => 4, 'price' => 6200],
            ['name' => 'Mysolo Tile Vibrator', 'category_id' => 5, 'price' => 7000],
            ['name' => 'Mysolo Blower', 'category_id' => 5, 'price' => 4800],
            ['name' => 'Mysolo Kit', 'category_id' => 5, 'price' => 9500],
            ['name' => 'Mysolo Impact Drill 13mm', 'category_id' => 5, 'price' => 5500],
            ['name' => 'Mysolo Circular saw', 'category_id' => 5, 'price' => 7800],
            ['name' => 'Mysolo Washer 1400W', 'category_id' => 5, 'price' => 11000],
            ['name' => 'DeWalt 4" Grinder 21V', 'category_id' => 2, 'price' => 6500],
            ['name' => 'DeWalt 13mm 218V', 'category_id' => 2, 'price' => 7200],
            ['name' => 'DeWalt Cleaner 21V', 'category_id' => 2, 'price' => 5800],
            ['name' => 'DeWalt 13mm 21V', 'category_id' => 2, 'price' => 7000],
            ['name' => 'DeWalt Impact Wrench 21V', 'category_id' => 2, 'price' => 9500],
            ['name' => 'DeWalt 5" Grinder 21V', 'category_id' => 2, 'price' => 7500],
            ['name' => 'DeWalt 10mm Drill', 'category_id' => 2, 'price' => 4500],
            ['name' => 'DeWalt Kit', 'category_id' => 2, 'price' => 12500],
            ['name' => 'Dewalt 5"', 'category_id' => 2, 'price' => 7300],
            ['name' => 'Hitachi 4" Grinder', 'category_id' => 3, 'price' => 5500],
            ['name' => 'Hitachi Electric Blower', 'category_id' => 3, 'price' => 6000],
            ['name' => 'Forward Palm Sander 400W', 'category_id' => 1, 'price' => 3500],
            ['name' => 'Forward Mixture', 'category_id' => 1, 'price' => 8000],
            ['name' => 'Forward Sander', 'category_id' => 1, 'price' => 4500],
            ['name' => 'Forward HeatGun 2200W', 'category_id' => 1, 'price' => 3800],
            ['name' => 'Forward Polish 1600W', 'category_id' => 1, 'price' => 7500],
            ['name' => 'Forward Shearing shapper 400W', 'category_id' => 1, 'price' => 4800],
            ['name' => 'Forward JigSaw 65mm 600W', 'category_id' => 1, 'price' => 5500],
            ['name' => 'Forward Polisher 1400W', 'category_id' => 1, 'price' => 7000],
            ['name' => 'Forward 4" 1200W', 'category_id' => 1, 'price' => 5200],
            ['name' => 'Forward 4" 850W', 'category_id' => 1, 'price' => 4800],
            ['name' => 'Forward 5" 1300W', 'category_id' => 1, 'price' => 6200],
            ['name' => 'Forward 7" 1650W', 'category_id' => 1, 'price' => 8500],
            ['name' => 'Forward 7" 1850W', 'category_id' => 1, 'price' => 9000],
            ['name' => 'Forward 7" 2300W', 'category_id' => 1, 'price' => 9500],
            ['name' => 'Forward 9" 2000W', 'category_id' => 1, 'price' => 11000],
            ['name' => 'Forward 82*2mm Belt Planner', 'category_id' => 1, 'price' => 6800],
            ['name' => 'Forward 3mm Die Grinder 185W', 'category_id' => 1, 'price' => 4200],
            ['name' => 'Forward 6mm Die Grinder 400W', 'category_id' => 1, 'price' => 4800],
            ['name' => 'Forward 13 Hilty Hammer 810W', 'category_id' => 1, 'price' => 9800],
            ['name' => 'Forward Blower 800 Watt', 'category_id' => 1, 'price' => 5500],
            ['name' => 'Forward Blower 650', 'category_id' => 1, 'price' => 5000],
            ['name' => 'Forward Blower 650 Watt', 'category_id' => 1, 'price' => 5200],
            ['name' => 'Forward 10" Table saw 2200W', 'category_id' => 1, 'price' => 15000],
            ['name' => 'Forward 9" Circularsaw 2200W', 'category_id' => 1, 'price' => 10500],
            ['name' => 'Forward Wood Router 1317W', 'category_id' => 1, 'price' => 8800],
            ['name' => 'Forward 2500W Metersaw 25mm 10"', 'category_id' => 1, 'price' => 18000],
            ['name' => 'Forward Cut saw 14" 2500W', 'category_id' => 1, 'price' => 16500],
            ['name' => 'Forward Belt Sender 1350W', 'category_id' => 1, 'price' => 9500],
            ['name' => 'Forward 250A Welding Plant', 'category_id' => 1, 'price' => 14000],
            ['name' => 'Bosch 26mm Hilter', 'category_id' => 3, 'price' => 13500],
            ['name' => 'Bosch 13mm', 'category_id' => 3, 'price' => 6500],
            ['name' => 'Bosch 7" Grinder', 'category_id' => 3, 'price' => 8500],
            ['name' => 'Bosch 4" Grinder', 'category_id' => 3, 'price' => 5500],
            ['name' => 'KSA Hilty 65mm 110W', 'category_id' => 5, 'price' => 22000],
            ['name' => 'KSA 2 Feet Mixture', 'category_id' => 5, 'price' => 9500],
            ['name' => 'KSA Hilty 30mm', 'category_id' => 5, 'price' => 14000],
            ['name' => 'KSA 5" Grinder', 'category_id' => 5, 'price' => 6000],
            ['name' => 'KSA 7" Grinder', 'category_id' => 5, 'price' => 7500],
            ['name' => 'KSA 26mm 800W', 'category_id' => 5, 'price' => 8800],
            ['name' => 'KSA Washer 2600W 120 BAR', 'category_id' => 5, 'price' => 18000],
            ['name' => 'KINGSTAR Sealer 8-inch', 'category_id' => 1, 'price' => 2500],
            ['name' => 'KINGSTAR Sealer 12-inch', 'category_id' => 1, 'price' => 3500],
            ['name' => 'KINGSTAR Sealer 16-inch', 'category_id' => 1, 'price' => 4500],
            ['name' => 'Air Compressor CY102-2', 'category_id' => 2, 'price' => 15000],
            ['name' => 'Drill set 21', 'category_id' => 4, 'price' => 3000],
            ['name' => 'Challager', 'category_id' => 1, 'price' => 1200],
            ['name' => 'Hilty', 'category_id' => 2, 'price' => 11000],
            ['name' => 'Toolkit Syed F', 'category_id' => 4, 'price' => 5500],
            ['name' => 'Syed F Kit', 'category_id' => 4, 'price' => 7500],
            ['name' => 'Toolkit Drill', 'category_id' => 4, 'price' => 4500],
            ['name' => 'Compound', 'category_id' => 1, 'price' => 800],
            ['name' => 'Polisher Pads', 'category_id' => 1, 'price' => 500],
            ['name' => 'Roll', 'category_id' => 1, 'price' => 300],
            ['name' => 'CrownMark Digital Meter', 'category_id' => 3, 'price' => 2500],
        ];

        foreach ($products as $productData) {
            Product::create([
                'code' => 'PRD-' . strtoupper(Str::random(5)),
                'name' => $productData['name'],
                'category_id' => $productData['category_id'],
                'retail_price' => $productData['price'],
                'actual_price' => $productData['price'] - ($productData['price'] * 0.1), // 10% discount
                'quantity' => rand(10, 100),
                'status' => 'active',
                'action' => 'available',
                'image' => 'products/placeholder.jpg', // Placeholder image
            ]);
        }
    }
}
