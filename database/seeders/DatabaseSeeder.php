<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Julian Vance',
            'email' => 'admin@zyra-luxury.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '+1 (212) 555-0190',
            'address' => '725 Fifth Avenue, Suite 1800',
            'city' => 'New York',
            'postal_code' => '10022',
            'country' => 'United States',
        ]);

        $customer = User::create([
            'name' => 'Elena Rostova',
            'email' => 'elena@zyra-luxury.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'phone' => '+1 (212) 555-0142',
            'address' => '412 Mercer Street, Apt 4B',
            'city' => 'New York',
            'postal_code' => '10013',
            'country' => 'United States',
        ]);

        $categoryMap = [
            'watches' => [
                'name' => 'Timepieces',
                'slug' => 'watches',
                'gender' => 'men',
                'description' => 'Swiss-inspired architectural watches crafted in brushed steel, sapphire crystal, and Italian calfskin.',
                'sort_order' => 1,
                'names' => ['Aurelia Chronograph', 'Chronos Minimalist 40mm', 'Vanguard Automatic', 'Solis Champagne Dial', 'Nocturne Steel Edition', 'Atelier Heritage Watch', 'Meridian Dress Watch', 'Sovereign Datejust', 'Valence Brushed Steel', 'Monarch Titanium', 'Lucerne Slim Quartz'],
                'price_range' => [480, 1250],
                'material' => '316L Brushed Stainless Steel & Sapphire Crystal',
                'dimensions' => '40mm Case · 8.5mm Profile · 20mm Strap',
            ],
            'women bags' => [
                'name' => 'Women Handbags',
                'slug' => 'women-bags',
                'gender' => 'women',
                'description' => 'Sculptural silhouettes in supple full-grain leather with signature champagne-gold hardware.',
                'sort_order' => 2,
                'names' => ['Vespera Structured Tote', 'Celeste Shoulder Bag', 'Isolde Box Clutch', 'Seraphina Crossbody', 'Camille Bucket Bag'],
                'price_range' => [620, 1480],
                'material' => 'Full-Grain Italian Calfskin & Brushed Brass',
                'dimensions' => '28cm × 21cm × 11cm',
            ],
            'bags' => [
                'name' => 'Travel & Carry',
                'slug' => 'bags',
                'gender' => 'men',
                'description' => 'Architectural weekender duffles, briefcases, and everyday carry designed for effortless transit.',
                'sort_order' => 3,
                'names' => ['Monolith Weekender', 'Atelier Leather Briefcase', 'Corsair Crossbody', 'Verona Messenger', 'Nomad Structured Tote', 'Geneva Folio Bag'],
                'price_range' => [540, 1180],
                'material' => 'Pebbled Nappa Leather & Cotton Twill Lining',
                'dimensions' => '42cm × 30cm × 16cm',
            ],
            'sunglasses' => [
                'name' => 'Eyewear',
                'slug' => 'sunglasses',
                'gender' => 'unisex',
                'description' => 'Hand-finished Italian acetate and titanium frames with UV400 polarized lenses.',
                'sort_order' => 4,
                'names' => ['Solstice Acetate Frame', 'Riviera Cat-Eye', 'Lumen Aviator', 'capri Tortoise Shades', 'Veloce Titanium', 'Paloma Square Frame', 'Cannes Rimless', 'Dune Polarized', 'Kairo Geometric'],
                'price_range' => [240, 420],
                'material' => 'Mazzucchelli Bio-Acetate & CR-39 Polarized Lenses',
                'dimensions' => '52mm Lens · 20mm Bridge · 145mm Temple',
            ],
            'wallet' => [
                'name' => 'Small Leather Goods',
                'slug' => 'wallets',
                'gender' => 'men',
                'description' => 'Slim bifold wallets and cardholders precision-stitched in vegetable-tanned leather.',
                'sort_order' => 5,
                'names' => ['Bespoke Bifold Wallet', 'Slim Atelier Cardholder', 'Saffiano Zip Wallet', 'Heritage Money Clip', 'Kensington Passport Cover'],
                'price_range' => [180, 340],
                'material' => 'Vegetable-Tanned Box Calfskin',
                'dimensions' => '11cm × 8.5cm × 1.2cm',
            ],
            'belt' => [
                'name' => 'Men Belts',
                'slug' => 'men-belts',
                'gender' => 'men',
                'description' => 'Reversible calfskin belts anchored by understated champagne-gold and gunmetal buckles.',
                'sort_order' => 6,
                'names' => ['Milanese Reversible Belt', 'Sovereign Dress Belt', 'Brushed Buckle Belt', 'Florentine Braided Belt', 'Atelier Plaque Belt'],
                'price_range' => [195, 310],
                'material' => 'Full-Grain Tuscan Leather & Solid Brass Buckle',
                'dimensions' => '3.2cm Width · Adjustable 85–110cm',
            ],
            'women belts' => [
                'name' => 'Women Belts',
                'slug' => 'women-belts',
                'gender' => 'women',
                'description' => 'Refined waist and hip belts sculpted to elevate tailored coats and fluid silhouettes.',
                'sort_order' => 7,
                'names' => ['Aurelia Waist Belt', 'Celine Slim Leather Belt', 'Verona Sculpted Buckle', 'Gilded Chain Belt', 'Luxe Saddle Belt', 'Ophelia Corset Belt'],
                'price_range' => [175, 295],
                'material' => 'Supple Lambskin & Champagne-Gold Plated Alloy',
                'dimensions' => '2.5cm Width · Sizes XS–L',
            ],
            'scarf' => [
                'name' => 'Silk & Cashmere',
                'slug' => 'scarves',
                'gender' => 'women',
                'description' => 'Featherlight mulberry silk squares and Mongolian cashmere wraps with hand-rolled edges.',
                'sort_order' => 8,
                'names' => ['Como Mulberry Silk Scarf', 'Cashmere Atelier Wrap', 'botanical Twill Square', 'Ivory Monogram Stole'],
                'price_range' => [210, 460],
                'material' => '100% Grade-A Mulberry Silk & Cashmere Blend',
                'dimensions' => '90cm × 90cm',
            ],
            'hair band' => [
                'name' => 'Hair Atelier',
                'slug' => 'hair-accessories',
                'gender' => 'women',
                'description' => 'Padded silk headbands and sculptural hair ornaments finished with subtle metallic accents.',
                'sort_order' => 9,
                'names' => ['Velvet Padded Headband', 'Champagne Satin Band', 'Sculpted Pearl Crown', 'Pleated Silk Headband'],
                'price_range' => [95, 165],
                'material' => 'Pure Silk Satin & Memory-Foam Core',
                'dimensions' => 'One Size · 3.5cm Crown Width',
            ],
            'caps' => [
                'name' => 'Headwear',
                'slug' => 'caps',
                'gender' => 'unisex',
                'description' => 'Tailored cashmere-wool and organic twill caps with tonal embroidery and leather straps.',
                'sort_order' => 10,
                'names' => ['Atelier Twill Cap', 'Cashmere Heritage Cap', 'Monogram Minimal Cap', 'Suede Visor Cap', 'Riviera Linen Cap'],
                'price_range' => [120, 210],
                'material' => 'Brushed Organic Cotton & Calfskin Strap',
                'dimensions' => 'Adjustable · 54–60cm',
            ],
            'accessories bag' => [
                'name' => 'Vanity & Pouches',
                'slug' => 'accessories-bags',
                'gender' => 'unisex',
                'description' => 'Structured cosmetic cases, watch rolls, and travel organizers for curated essentials.',
                'sort_order' => 11,
                'names' => ['Atelier Leather Washbag', 'Travel Watch Roll', 'Structured Vanity Case', 'Zippered Tech Pouch'],
                'price_range' => [220, 390],
                'material' => 'Water-Resistant Coated Canvas & Calfskin Trim',
                'dimensions' => '24cm × 14cm × 10cm',
            ],
            'mobile back case' => [
                'name' => 'Leather Tech Cases',
                'slug' => 'mobile-cases',
                'gender' => 'unisex',
                'description' => 'Precision-molded pebbled leather phone cases lined with soft microfiber.',
                'sort_order' => 12,
                'names' => ['Pebbled Leather Case', 'Champagne Trim Folio', 'Monogram MagSafe Case', 'Minimalist Saffiano Case', 'Atelier Card Case'],
                'price_range' => [85, 145],
                'material' => 'Full-Grain Pebbled Leather & Microfiber Lining',
                'dimensions' => 'Fits iPhone 15 / 16 Pro & Pro Max',
            ],
            'mobile accessories' => [
                'name' => 'Tech Essentials',
                'slug' => 'mobile-accessories',
                'gender' => 'unisex',
                'description' => 'Crossbody phone lanyards, leather AirPods cases, and braided MagSafe companions.',
                'sort_order' => 13,
                'names' => ['Leather Earbud Case', 'Braided Tech Lanyard', 'MagSafe Leather Wallet', 'Desk Valet Charging Pad', 'braided USB-C Cable'],
                'price_range' => [75, 190],
                'material' => 'Calfskin Leather & Anodized Aluminum',
                'dimensions' => 'Universal Fit',
            ],
            'accessories' => [
                'name' => 'Fine Accessories',
                'slug' => 'fine-accessories',
                'gender' => 'unisex',
                'description' => 'Signature key fobs, cufflinks, card sleeves, and everyday luxury objects.',
                'sort_order' => 14,
                'names' => ['Gilded Crest Key Fob', 'Atelier Cufflinks', 'Brushed Money Clip', 'Sculpted Brooch', 'Sovereign Tie Bar', 'Monogram Bag Charm', 'Minimalist Signet Ring', 'Champagne Link Bracelet', 'Leather Luggage Tag'],
                'price_range' => [110, 360],
                'material' => '18k Champagne-Gold Plated Brass & Calfskin',
                'dimensions' => 'Presented in Signature ZYRA Box',
            ],
        ];

        $colorPalettes = [
            [['name' => 'Obsidian Black', 'hex' => '#171717'], ['name' => 'Champagne Gold', 'hex' => '#C6A66B'], ['name' => 'Warm Ivory', 'hex' => '#EDE5D8']],
            [['name' => 'Espresso', 'hex' => '#3B2F2F'], ['name' => 'Champagne Gold', 'hex' => '#C6A66B'], ['name' => 'Stone', 'hex' => '#8E8880']],
            [['name' => 'Obsidian Black', 'hex' => '#171717'], ['name' => 'Cognac', 'hex' => '#8B5A2B']],
        ];

        $allProducts = [];
        $skuCounter = 1001;

        foreach ($categoryMap as $folder => $meta) {
            $folderPath = public_path('images/products/' . $folder);
            if (!File::exists($folderPath)) {
                continue;
            }

            $files = collect(File::files($folderPath))
                ->sortBy(fn ($f) => $f->getFilename(), SORT_NATURAL)
                ->values();

            if ($files->isEmpty()) {
                continue;
            }

            $firstImage = '/images/products/' . $folder . '/' . $files->first()->getFilename();

            $category = Category::create([
                'name' => $meta['name'],
                'slug' => $meta['slug'],
                'gender' => $meta['gender'],
                'description' => $meta['description'],
                'image' => $firstImage,
                'sort_order' => $meta['sort_order'],
            ]);

            // Group every 2 images into 1 product (primary + hover/gallery) so every image is used cleanly
            $chunks = $files->chunk(2);
            $names = $meta['names'];

            foreach ($chunks as $idx => $chunk) {
                $images = $chunk->map(fn ($f) => '/images/products/' . $folder . '/' . $f->getFilename())->values()->all();
                $primaryImage = $images[0];
                // Ensure gallery has at least 2 images if possible
                if (count($images) === 1 && $files->count() > 1) {
                    $images[] = '/images/products/' . $folder . '/' . $files->first()->getFilename();
                }

                $baseName = $names[$idx % count($names)];
                $suffix = $idx >= count($names) ? ' II' : '';
                $productName = Str::title($baseName . $suffix);

                $minPrice = $meta['price_range'][0];
                $maxPrice = $meta['price_range'][1];
                $price = round($minPrice + (($idx * 47) % max(10, $maxPrice - $minPrice)), -1);

                // ~30% of products have a subtle champagne-gold discount indicator
                $hasDiscount = ($idx % 3 === 1);
                $compareAt = $hasDiscount ? round($price * 1.18, -1) : null;

                $product = Product::create([
                    'category_id' => $category->id,
                    'name' => $productName,
                    'slug' => Str::slug($productName . '-' . $skuCounter),
                    'sku' => 'ZYR-' . $skuCounter,
                    'gender' => $meta['gender'],
                    'price' => $price,
                    'compare_at_price' => $compareAt,
                    'description' => $meta['description'] . ' Crafted to embody the ZYRA philosophy of understated permanence, balancing architectural lines with tactile luxury.',
                    'material' => $meta['material'],
                    'dimensions' => $meta['dimensions'],
                    'colors' => $colorPalettes[$idx % count($colorPalettes)],
                    'image' => $primaryImage,
                    'gallery' => $images,
                    'stock' => 12 + (($idx * 5) % 25),
                    'is_new_arrival' => $idx < 2,
                    'is_best_seller' => ($idx === 0 || $idx === 2),
                    'is_featured' => $idx === 0,
                ]);

                $allProducts[] = $product;
                $skuCounter++;
            }
        }

        // Seed sample orders for Customer & Admin dashboards and Order Tracking
        if (count($allProducts) >= 3) {
            $p1 = $allProducts[0];
            $p2 = $allProducts[1];
            $p3 = $allProducts[2];

            $order1 = Order::create([
                'user_id' => $customer->id,
                'order_number' => 'ZYRA-2027-1001',
                'tracking_number' => 'ZY-TRK-8849201',
                'status' => 'shipped',
                'customer_name' => $customer->name,
                'customer_email' => $customer->email,
                'customer_phone' => $customer->phone,
                'shipping_address' => $customer->address,
                'city' => $customer->city,
                'postal_code' => $customer->postal_code,
                'country' => $customer->country,
                'payment_method' => 'card',
                'payment_status' => 'paid',
                'subtotal' => $p1->price + $p2->price,
                'discount_amount' => 0,
                'shipping_amount' => 0,
                'total_amount' => $p1->price + $p2->price,
                'notes' => 'Complimentary gift wrapping requested.',
            ]);

            OrderItem::create([
                'order_id' => $order1->id,
                'product_id' => $p1->id,
                'product_name' => $p1->name,
                'product_image' => $p1->image,
                'color' => 'Obsidian Black',
                'price' => $p1->price,
                'quantity' => 1,
                'total' => $p1->price,
            ]);

            OrderItem::create([
                'order_id' => $order1->id,
                'product_id' => $p2->id,
                'product_name' => $p2->name,
                'product_image' => $p2->image,
                'color' => 'Champagne Gold',
                'price' => $p2->price,
                'quantity' => 1,
                'total' => $p2->price,
            ]);

            $order2 = Order::create([
                'user_id' => $customer->id,
                'order_number' => 'ZYRA-2027-1002',
                'tracking_number' => 'ZY-TRK-8849550',
                'status' => 'delivered',
                'customer_name' => $customer->name,
                'customer_email' => $customer->email,
                'customer_phone' => $customer->phone,
                'shipping_address' => $customer->address,
                'city' => $customer->city,
                'postal_code' => $customer->postal_code,
                'country' => $customer->country,
                'payment_method' => 'card',
                'payment_status' => 'paid',
                'subtotal' => $p3->price,
                'discount_amount' => 0,
                'shipping_amount' => 0,
                'total_amount' => $p3->price,
            ]);

            OrderItem::create([
                'order_id' => $order2->id,
                'product_id' => $p3->id,
                'product_name' => $p3->name,
                'product_image' => $p3->image,
                'color' => 'Warm Ivory',
                'price' => $p3->price,
                'quantity' => 1,
                'total' => $p3->price,
            ]);
        }

        $this->call(AdvancedFeaturesSeeder::class);
    }
}
