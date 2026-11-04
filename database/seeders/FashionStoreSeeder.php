<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Category;
use App\Models\Discount;
use App\Models\Order;
use App\Models\OrderAddress;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class FashionStoreSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Alexander Vane (Lead Curator)',
                'password' => Hash::make('Password123!'),
                'role' => 'admin',
                'phone' => '+201012345678',
                'email_verified_at' => now(),
            ]
        );

        // 2. Create Demo Customer
        $customer = User::firstOrCreate(
            ['email' => 'customer@gmail.com'],
            [
                'name' => 'Sophia Laurent',
                'password' => Hash::make('Password123!'),
                'role' => 'customer',
                'phone' => '+201098765432',
                'email_verified_at' => now(),
            ]
        );

        // 3. Addresses for Customer
        Address::firstOrCreate(
            ['user_id' => $customer->id, 'street_address' => '15 Gezira Street, Zamalek'],
            [
                'recipient_name' => 'Sophia Laurent',
                'phone_number' => '+201098765432',
                'governorate' => 'Cairo',
                'city' => 'Zamalek',
                'building_number' => '15',
                'floor_apartment' => 'Fl 4, Apt 402',
                'notes' => 'Leave with doorman if not home',
                'is_default' => true,
            ]
        );

        Address::firstOrCreate(
            ['user_id' => $customer->id, 'street_address' => '42 Palm Hills Boulevard'],
            [
                'recipient_name' => 'Sophia Laurent',
                'phone_number' => '+201098765432',
                'governorate' => 'Giza',
                'city' => 'Sheikh Zayed',
                'building_number' => 'Villa 42',
                'floor_apartment' => null,
                'notes' => 'Ring main gate intercom',
                'is_default' => false,
            ]
        );

        // 4. Categories Hierarchy
        $categoriesData = [
            [
                'name' => 'Men',
                'slug' => 'men',
                'description' => 'Architectural silhouettes and understated tailoring for the modern man.',
                'image' => 'https://images.unsplash.com/photo-1617137984095-74e4e5e3613f?auto=format&fit=crop&w=800&q=80',
                'children' => [
                    ['name' => 'Shirts & Overshirts', 'slug' => 'men-shirts', 'description' => 'Fine poplin, brushed linen, and structured overshirts.'],
                    ['name' => 'Trousers & Chinos', 'slug' => 'men-trousers', 'description' => 'Relaxed cuts, double pleats, and technical cottons.'],
                    ['name' => 'Jackets & Tailoring', 'slug' => 'men-jackets', 'description' => 'Minimalist blazers, work jackets, and shearling coats.'],
                ],
            ],
            [
                'name' => 'Women',
                'slug' => 'women',
                'description' => 'Fluid drape, monochromatic luxury, and timeless minimalist elegance.',
                'image' => 'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=800&q=80',
                'children' => [
                    ['name' => 'Dresses & Slips', 'slug' => 'women-dresses', 'description' => 'Floor-length bias cuts, silk slips, and rib-knit maxis.'],
                    ['name' => 'Tops & Knits', 'slug' => 'women-tops', 'description' => 'Cashmere sweaters, asymmetric tops, and poplin tunics.'],
                    ['name' => 'Outerwear', 'slug' => 'women-outerwear', 'description' => 'Oversized trench coats, wool cocoon jackets, and capes.'],
                ],
            ],
            [
                'name' => 'Essentials',
                'slug' => 'essentials',
                'description' => 'Foundational heavyweight basics crafted from organic heavyweight cotton.',
                'image' => 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&w=800&q=80',
                'children' => [
                    ['name' => 'Heavyweight Tees', 'slug' => 'essentials-tees', 'description' => '300 GSM Japanese combed cotton tees with mock collars.'],
                    ['name' => 'Loungewear & Hoodies', 'slug' => 'essentials-hoodies', 'description' => 'Unbrushed french terry hoodies and relaxed sweatpants.'],
                ],
            ],
        ];

        $categoryMap = [];
        foreach ($categoriesData as $parentData) {
            $parent = Category::firstOrCreate(
                ['slug' => $parentData['slug']],
                [
                    'name' => $parentData['name'],
                    'description' => $parentData['description'],
                    'image' => $parentData['image'],
                    'is_active' => true,
                ]
            );
            $categoryMap[$parent->slug] = $parent->id;

            foreach ($parentData['children'] as $childData) {
                $child = Category::firstOrCreate(
                    ['slug' => $childData['slug']],
                    [
                        'parent_id' => $parent->id,
                        'name' => $childData['name'],
                        'description' => $childData['description'],
                        'is_active' => true,
                    ]
                );
                $categoryMap[$child->slug] = $child->id;
            }
        }

        // 5. Products Catalog
        $productsData = [
            [
                'name' => 'Sartorial Linen Relaxed Overshirt',
                'slug' => 'sartorial-linen-overshirt',
                'sku' => 'SL-OVR-001',
                'category_slug' => 'men-shirts',
                'price' => 185.00,
                'compare_at_price' => 220.00,
                'stock_quantity' => 45,
                'featured' => true,
                'description' => 'Woven in Northern Italy from 100% sustainable European flax. Featuring dropped shoulders, horn button placket, and deep chest patch pockets. Softened through enzyme washing for a supple, lived-in feel from day one.',
                'images' => [
                    'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?auto=format&fit=crop&w=1000&q=80',
                    'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?auto=format&fit=crop&w=1000&q=80',
                ],
                'variants' => [
                    ['size' => 'S', 'color_name' => 'Oatmeal', 'color_hex' => '#D7C9B8', 'stock' => 12, 'add_price' => 0],
                    ['size' => 'M', 'color_name' => 'Oatmeal', 'color_hex' => '#D7C9B8', 'stock' => 15, 'add_price' => 0],
                    ['size' => 'L', 'color_name' => 'Oatmeal', 'color_hex' => '#D7C9B8', 'stock' => 10, 'add_price' => 0],
                    ['size' => 'M', 'color_name' => 'Onyx Black', 'color_hex' => '#18181B', 'stock' => 8, 'add_price' => 5],
                ],
            ],
            [
                'name' => 'Double-Pleated Wide Leg Trousers',
                'slug' => 'double-pleated-wide-leg-trousers',
                'sku' => 'PWL-TRS-002',
                'category_slug' => 'men-trousers',
                'price' => 210.00,
                'compare_at_price' => 260.00,
                'stock_quantity' => 38,
                'featured' => true,
                'description' => 'A relaxed, fluid trouser constructed from high-twist tropical wool. Features deep double forward pleats, blind-stitched cuffs, side waist adjusters, and viscose half-lining for effortless day-to-night movement.',
                'images' => [
                    'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?auto=format&fit=crop&w=1000&q=80',
                    'https://images.unsplash.com/photo-1473966968600-fa801b869a1a?auto=format&fit=crop&w=1000&q=80',
                ],
                'variants' => [
                    ['size' => 'S', 'color_name' => 'Charcoal Heather', 'color_hex' => '#374151', 'stock' => 10, 'add_price' => 0],
                    ['size' => 'M', 'color_name' => 'Charcoal Heather', 'color_hex' => '#374151', 'stock' => 15, 'add_price' => 0],
                    ['size' => 'L', 'color_name' => 'Charcoal Heather', 'color_hex' => '#374151', 'stock' => 8, 'add_price' => 0],
                    ['size' => 'M', 'color_name' => 'Stone Camel', 'color_hex' => '#C2A382', 'stock' => 5, 'add_price' => 0],
                ],
            ],
            [
                'name' => 'Cocoon Wool-Cashmere Overcoat',
                'slug' => 'cocoon-wool-cashmere-overcoat',
                'sku' => 'CWC-COT-003',
                'category_slug' => 'men-jackets',
                'price' => 460.00,
                'compare_at_price' => 550.00,
                'stock_quantity' => 20,
                'featured' => true,
                'description' => 'Our signature tailored overcoat cut in a clean minimalist cocoon silhouette. Made with 90% recycled virgin wool and 10% Mongolian cashmere. Fully lined in silky cupro with internal welt passport pockets.',
                'images' => [
                    'https://images.unsplash.com/photo-1544923246-77307dd654cb?auto=format&fit=crop&w=1000&q=80',
                    'https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?auto=format&fit=crop&w=1000&q=80',
                ],
                'variants' => [
                    ['size' => 'M', 'color_name' => 'Espresso Brown', 'color_hex' => '#382218', 'stock' => 8, 'add_price' => 0],
                    ['size' => 'L', 'color_name' => 'Espresso Brown', 'color_hex' => '#382218', 'stock' => 7, 'add_price' => 0],
                    ['size' => 'XL', 'color_name' => 'Espresso Brown', 'color_hex' => '#382218', 'stock' => 5, 'add_price' => 0],
                ],
            ],
            [
                'name' => 'Pure Mulberry Silk Bias Slip Dress',
                'slug' => 'mulberry-silk-bias-slip-dress',
                'sku' => 'MSB-DRS-004',
                'category_slug' => 'women-dresses',
                'price' => 280.00,
                'compare_at_price' => 340.00,
                'stock_quantity' => 30,
                'featured' => true,
                'description' => 'Cut diagonally across the grain for an unmatched liquid drape that contours naturally to the body. Crafted from 22mm grade 6A mulberry silk with delicate French seams and adjustable micro-spaghetti straps.',
                'images' => [
                    'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=1000&q=80',
                    'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?auto=format&fit=crop&w=1000&q=80',
                ],
                'variants' => [
                    ['size' => 'XS', 'color_name' => 'Champagne Pearl', 'color_hex' => '#F3EFE0', 'stock' => 6, 'add_price' => 0],
                    ['size' => 'S', 'color_name' => 'Champagne Pearl', 'color_hex' => '#F3EFE0', 'stock' => 12, 'add_price' => 0],
                    ['size' => 'M', 'color_name' => 'Champagne Pearl', 'color_hex' => '#F3EFE0', 'stock' => 8, 'add_price' => 0],
                    ['size' => 'S', 'color_name' => 'Noir', 'color_hex' => '#0A0A0A', 'stock' => 4, 'add_price' => 10],
                ],
            ],
            [
                'name' => 'Ribbed Cashmere Turtleneck Knit',
                'slug' => 'ribbed-cashmere-turtleneck-knit',
                'sku' => 'RCK-TOP-005',
                'category_slug' => 'women-tops',
                'price' => 240.00,
                'compare_at_price' => null,
                'stock_quantity' => 25,
                'featured' => false,
                'description' => 'Featherweight 7-gauge knit cashmere with wide architectural ribs. Fold-over turtleneck collar and prolonged elongated cuffs designed to gather gracefully around the wrists.',
                'images' => [
                    'https://images.unsplash.com/photo-1576566588028-4147f3842f27?auto=format&fit=crop&w=1000&q=80',
                ],
                'variants' => [
                    ['size' => 'S', 'color_name' => 'Sage Green', 'color_hex' => '#8F9779', 'stock' => 8, 'add_price' => 0],
                    ['size' => 'M', 'color_name' => 'Sage Green', 'color_hex' => '#8F9779', 'stock' => 10, 'add_price' => 0],
                    ['size' => 'L', 'color_name' => 'Sage Green', 'color_hex' => '#8F9779', 'stock' => 7, 'add_price' => 0],
                ],
            ],
            [
                'name' => 'Structured 320 GSM Minimalist Heavy Tee',
                'slug' => 'structured-320gsm-heavy-tee',
                'sku' => 'SHT-ESS-006',
                'category_slug' => 'essentials-tees',
                'price' => 65.00,
                'compare_at_price' => 80.00,
                'stock_quantity' => 120,
                'featured' => true,
                'description' => 'The ultimate boxy everyday essential. Knitted from compact combed long-staple cotton with a dense 320 GSM weight that holds its clean geometric silhouette wear after wear. Reinforced ribbed collar.',
                'images' => [
                    'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&w=1000&q=80',
                    'https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?auto=format&fit=crop&w=1000&q=80',
                ],
                'variants' => [
                    ['size' => 'S', 'color_name' => 'Raw Chalk', 'color_hex' => '#F4F4F5', 'stock' => 25, 'add_price' => 0],
                    ['size' => 'M', 'color_name' => 'Raw Chalk', 'color_hex' => '#F4F4F5', 'stock' => 40, 'add_price' => 0],
                    ['size' => 'L', 'color_name' => 'Raw Chalk', 'color_hex' => '#F4F4F5', 'stock' => 30, 'add_price' => 0],
                    ['size' => 'XL', 'color_name' => 'Raw Chalk', 'color_hex' => '#F4F4F5', 'stock' => 15, 'add_price' => 0],
                    ['size' => 'M', 'color_name' => 'Washed Slate', 'color_hex' => '#475569', 'stock' => 10, 'add_price' => 0],
                ],
            ],
            [
                'name' => 'Unbrushed French Terry Oversized Hoodie',
                'slug' => 'french-terry-oversized-hoodie',
                'sku' => 'FTO-ESS-007',
                'category_slug' => 'essentials-hoodies',
                'price' => 140.00,
                'compare_at_price' => 170.00,
                'stock_quantity' => 60,
                'featured' => true,
                'description' => 'Heavyweight 480 GSM organic cotton terry. Designed with seamless shoulders, deep double-lined hood without drawstrings for an uninterrupted aesthetic, and concealed inseam side pockets.',
                'images' => [
                    'https://images.unsplash.com/photo-1556905055-8f358a7a47b2?auto=format&fit=crop&w=1000&q=80',
                ],
                'variants' => [
                    ['size' => 'S', 'color_name' => 'Taupe Mist', 'color_hex' => '#A39992', 'stock' => 15, 'add_price' => 0],
                    ['size' => 'M', 'color_name' => 'Taupe Mist', 'color_hex' => '#A39992', 'stock' => 25, 'add_price' => 0],
                    ['size' => 'L', 'color_name' => 'Taupe Mist', 'color_hex' => '#A39992', 'stock' => 20, 'add_price' => 0],
                ],
            ],
        ];

        foreach ($productsData as $item) {
            $product = Product::firstOrCreate(
                ['sku' => $item['sku']],
                [
                    'category_id' => $categoryMap[$item['category_slug']] ?? null,
                    'name' => $item['name'],
                    'slug' => $item['slug'],
                    'price' => $item['price'],
                    'compare_at_price' => $item['compare_at_price'],
                    'stock_quantity' => $item['stock_quantity'],
                    'featured' => $item['featured'],
                    'is_active' => true,
                    'description' => $item['description'],
                ]
            );

            // Images
            foreach ($item['images'] as $index => $img) {
                ProductImage::firstOrCreate(
                    ['product_id' => $product->id, 'image_path' => $img],
                    [
                        'is_primary' => $index === 0,
                        'sort_order' => $index,
                    ]
                );
            }

            // Variants
            foreach ($item['variants'] as $v) {
                ProductVariant::firstOrCreate(
                    [
                        'product_id' => $product->id,
                        'size' => $v['size'],
                        'color_name' => $v['color_name'],
                    ],
                    [
                        'color_hex' => $v['color_hex'],
                        'sku' => "{$product->sku}-{$v['size']}-".substr(strtoupper($v['color_name']), 0, 3),
                        'stock_quantity' => $v['stock'],
                        'additional_price' => $v['add_price'],
                    ]
                );
            }
        }

        // 6. Seed Coupons / Discounts
        Discount::firstOrCreate(
            ['code' => 'WELCOME10'],
            [
                'type' => 'percentage',
                'value' => 10.00,
                'min_cart_value' => 50.00,
                'max_discount_amount' => 50.00,
                'usage_limit' => 500,
                'used_count' => 12,
                'starts_at' => now()->subDays(5),
                'expires_at' => now()->addMonths(3),
                'is_active' => true,
            ]
        );

        Discount::firstOrCreate(
            ['code' => 'VIBE20'],
            [
                'type' => 'percentage',
                'value' => 20.00,
                'min_cart_value' => 100.00,
                'max_discount_amount' => 80.00,
                'usage_limit' => 100,
                'used_count' => 34,
                'starts_at' => now()->subDays(2),
                'expires_at' => now()->addDays(30),
                'is_active' => true,
            ]
        );

        Discount::firstOrCreate(
            ['code' => 'EID50'],
            [
                'type' => 'fixed',
                'value' => 50.00,
                'min_cart_value' => 200.00,
                'max_discount_amount' => 50.00,
                'usage_limit' => 50,
                'used_count' => 5,
                'starts_at' => now()->subDays(1),
                'expires_at' => now()->addDays(14),
                'is_active' => true,
            ]
        );

        // 7. Seed Sample Orders for Admin Stats & Customer History
        $sampleProduct = Product::where('sku', 'SL-OVR-001')->first();
        $sampleVariant = $sampleProduct?->variants()->first();

        if ($sampleProduct && $sampleVariant) {
            $order = Order::firstOrCreate(
                ['order_number' => '#ORD-2026-88421'],
                [
                    'user_id' => $customer->id,
                    'status' => Order::STATUS_CONFIRMED,
                    'subtotal' => 185.00,
                    'discount_amount' => 18.50,
                    'shipping_fee' => 15.00,
                    'total' => 181.50,
                    'coupon_code' => 'WELCOME10',
                    'payment_method' => 'Cash on Delivery',
                    'payment_status' => 'Pending',
                    'notes' => 'Please call recipient before delivery.',
                ]
            );

            OrderItem::firstOrCreate(
                ['order_id' => $order->id, 'product_id' => $sampleProduct->id],
                [
                    'variant_id' => $sampleVariant->id,
                    'product_name' => $sampleProduct->name,
                    'variant_details' => [
                        'size' => $sampleVariant->size,
                        'color_name' => $sampleVariant->color_name,
                        'sku' => $sampleVariant->sku,
                    ],
                    'unit_price' => 185.00,
                    'quantity' => 1,
                    'total' => 185.00,
                ]
            );

            OrderAddress::firstOrCreate(
                ['order_id' => $order->id],
                [
                    'recipient_name' => 'Sophia Laurent',
                    'phone_number' => '+201098765432',
                    'governorate' => 'Cairo',
                    'city' => 'Zamalek',
                    'street_address' => '15 Gezira Street, Zamalek',
                    'building_number' => '15',
                    'floor_apartment' => 'Fl 4, Apt 402',
                    'notes' => 'Leave with doorman if not home',
                ]
            );
        }
    }
}
