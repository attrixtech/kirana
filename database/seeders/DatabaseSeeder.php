<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Setting;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Supplier;
use App\Models\Customer;
use App\Models\Product;
use App\Models\ExpenseCategory;
use App\Models\Expense;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Payment;
use App\Models\StockMovement;
use App\Models\CustomerLedger;
use App\Models\SupplierLedger;
use App\Support\CountryProfile;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $seedCountry = CountryProfile::seedCode();
        $currencySymbol = CountryProfile::currencySymbol($seedCountry);
        $brandDomain = CountryProfile::brandDomain();

        // 1. Users
        $admin = User::firstOrCreate(
            ['email' => CountryProfile::demoEmail('admin')],
            [
                'name' => 'Store Owner (Admin)',
                'phone' => CountryProfile::phone($seedCountry),
                'role' => 'admin',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        $manager = User::firstOrCreate(
            ['email' => CountryProfile::demoEmail('manager')],
            [
                'name' => 'Store Manager',
                'phone' => CountryProfile::samplePhone(0, $seedCountry),
                'role' => 'manager',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        $cashier = User::firstOrCreate(
            ['email' => CountryProfile::demoEmail('cashier')],
            [
                'name' => 'Counter Cashier',
                'phone' => CountryProfile::samplePhone(1, $seedCountry),
                'role' => 'cashier',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => CountryProfile::demoEmail('inventory')],
            [
                'name' => 'Inventory Assistant',
                'phone' => CountryProfile::samplePhone(2, $seedCountry),
                'role' => 'inventory',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        // 2. Settings
        $settings = [
            'shop_name' => config('branding.name'),
            'shop_tagline' => config('branding.tagline'),
            'shop_address' => CountryProfile::fullAddress($seedCountry),
            'shop_mobile' => CountryProfile::phone($seedCountry),
            'shop_email' => CountryProfile::brandEmail('info'),
            'shop_gstin' => CountryProfile::taxId($seedCountry),
            'invoice_prefix' => 'INV-',
            'invoice_footer' => 'Thank you for shopping with us! No cash refund on opened packets. Visit again!',
            'currency_symbol' => $currencySymbol,
            'receipt_format' => 'thermal', // thermal or a4
            'low_stock_threshold' => '10',
            'whatsapp_template' => "Dear {customer_name}, your outstanding balance at {shop_name} is {$currencySymbol}{balance}. Please pay at your convenience. Thank you!",
        ];

        foreach ($settings as $k => $v) {
            Setting::set($k, $v);
        }

        // 3. Default Categories
        $categoriesList = [
            ['name' => 'Rice and Grains', 'slug' => 'rice-and-grains', 'description' => 'Basmati, sona masoori, wheat, flours'],
            ['name' => 'Pulses and Dal', 'slug' => 'pulses-and-dal', 'description' => 'Toor dal, moong, chana, urad'],
            ['name' => 'Cooking Oil', 'slug' => 'cooking-oil', 'description' => 'Refined, mustard, groundnut, ghee'],
            ['name' => 'Spices', 'slug' => 'spices', 'description' => 'Whole spices, powdered masalas, salt'],
            ['name' => 'Dairy Products', 'slug' => 'dairy-products', 'description' => 'Milk, butter, paneer, curd, cheese'],
            ['name' => 'Biscuits and Snacks', 'slug' => 'biscuits-and-snacks', 'description' => 'Cookies, namkeen, chips, wafers'],
            ['name' => 'Beverages', 'slug' => 'beverages', 'description' => 'Tea, coffee, soft drinks, juices'],
            ['name' => 'Personal Care', 'slug' => 'personal-care', 'description' => 'Soaps, toothpaste, shampoo, creams'],
            ['name' => 'Household Cleaning', 'slug' => 'household-cleaning', 'description' => 'Detergents, dishwash, surface cleaners'],
            ['name' => 'Packaged Foods', 'slug' => 'packaged-foods', 'description' => 'Noodles, pasta, sauces, jams'],
            ['name' => 'Frozen Foods', 'slug' => 'frozen-foods', 'description' => 'Frozen peas, snacks, ice creams'],
            ['name' => 'Vegetables', 'slug' => 'vegetables', 'description' => 'Potatoes, onions, fresh greens'],
            ['name' => 'Fruits', 'slug' => 'fruits', 'description' => 'Apples, bananas, seasonal fruits'],
            ['name' => 'Baby Products', 'slug' => 'baby-products', 'description' => 'Baby food, diapers, wipes'],
            ['name' => 'Other', 'slug' => 'other', 'description' => 'Puja items, matchboxes, miscellaneous'],
        ];

        $catModels = [];
        foreach ($categoriesList as $item) {
            $catModels[$item['slug']] = Category::firstOrCreate(['slug' => $item['slug']], $item);
        }

        // 4. Brands
        $brandsList = ['Tata', 'Aashirvaad', 'Fortune', 'Amul', 'Parle', 'Britannia', 'Maggi', 'Colgate', 'Dettol', 'Surf Excel', 'Haldiram', 'Nestle', 'Brooke Bond', 'Everest', 'Local / Farm Fresh'];
        $brandModels = [];
        foreach ($brandsList as $b) {
            $brandModels[$b] = Brand::firstOrCreate(['name' => $b]);
        }

        // 5. Expense Categories
        $expenseCats = [
            'Shop rent', 'Electricity', 'Employee salary', 'Transportation',
            'Packaging', 'Internet', 'Maintenance', 'Other expenses'
        ];
        $expCatModels = [];
        foreach ($expenseCats as $ec) {
            $expCatModels[$ec] = ExpenseCategory::firstOrCreate(['name' => $ec]);
        }

        // 6. Suppliers
        $sup1 = Supplier::firstOrCreate(
            ['name' => CountryProfile::sampleCompany(0, $seedCountry)],
            [
                'contact_person' => CountryProfile::samplePerson(3, $seedCountry),
                'mobile' => CountryProfile::samplePhone(0, $seedCountry),
                'email' => 'grains@' . $brandDomain,
                'address' => CountryProfile::sampleLocation(0, $seedCountry)['full'],
                'gstin' => CountryProfile::sampleTaxId(0, $seedCountry),
                'opening_balance' => 0.00,
                'current_balance' => 12500.00,
                'notes' => 'Primary supplier for Grains, Rice, Flour and Pulses',
            ]
        );

        $sup2 = Supplier::firstOrCreate(
            ['name' => CountryProfile::sampleCompany(1, $seedCountry)],
            [
                'contact_person' => CountryProfile::samplePerson(4, $seedCountry),
                'mobile' => CountryProfile::samplePhone(1, $seedCountry),
                'email' => 'fmcg@' . $brandDomain,
                'address' => CountryProfile::sampleLocation(1, $seedCountry)['full'],
                'gstin' => CountryProfile::sampleTaxId(1, $seedCountry),
                'opening_balance' => 0.00,
                'current_balance' => 5400.00,
                'notes' => 'Authorized distributor for FMCG and packaged goods',
            ]
        );

        $sup3 = Supplier::firstOrCreate(
            ['name' => CountryProfile::sampleCompany(2, $seedCountry)],
            [
                'contact_person' => CountryProfile::samplePerson(5, $seedCountry),
                'mobile' => CountryProfile::samplePhone(2, $seedCountry),
                'email' => 'dairy@' . $brandDomain,
                'address' => CountryProfile::sampleLocation(2, $seedCountry)['full'],
                'gstin' => CountryProfile::sampleTaxId(2, $seedCountry),
                'opening_balance' => 0.00,
                'current_balance' => 0.00,
                'notes' => 'Daily supplier for fresh dairy and chilled products',
            ]
        );

        // 7. Customers
        $walkIn = Customer::firstOrCreate(
            ['name' => 'Walk-in Customer'],
            [
                'mobile' => '0000000000',
                'customer_type' => 'retail',
                'opening_balance' => 0.00,
                'current_balance' => 0.00,
                'notes' => 'Default customer for cash/counter sales',
            ]
        );

        $cust1 = Customer::firstOrCreate(
            ['mobile' => CountryProfile::samplePhone(3, $seedCountry)],
            [
                'name' => CountryProfile::samplePerson(0, $seedCountry),
                'email' => 'customer1@' . $brandDomain,
                'address' => CountryProfile::sampleLocation(3, $seedCountry)['full'],
                'customer_type' => 'regular',
                'opening_balance' => 0.00,
                'current_balance' => 1450.00,
                'notes' => 'Monthly credit customer. Clears on 5th of every month.',
            ]
        );

        $cust2 = Customer::firstOrCreate(
            ['mobile' => CountryProfile::samplePhone(4, $seedCountry)],
            [
                'name' => CountryProfile::samplePerson(1, $seedCountry),
                'email' => 'customer2@' . $brandDomain,
                'address' => CountryProfile::sampleLocation(4, $seedCountry)['full'],
                'customer_type' => 'regular',
                'opening_balance' => 0.00,
                'current_balance' => 820.00,
                'notes' => 'Regular neighborhood customer',
            ]
        );

        $cust3 = Customer::firstOrCreate(
            ['mobile' => CountryProfile::samplePhone(5, $seedCountry)],
            [
                'name' => CountryProfile::samplePerson(2, $seedCountry),
                'email' => 'customer3@' . $brandDomain,
                'address' => CountryProfile::sampleLocation(5, $seedCountry)['full'],
                'customer_type' => 'regular',
                'opening_balance' => 0.00,
                'current_balance' => 3100.00,
                'notes' => 'Pending balance for 3 weeks',
            ]
        );

        $cust4 = Customer::firstOrCreate(
            ['mobile' => CountryProfile::samplePhone(6, $seedCountry)],
            [
                'name' => CountryProfile::sampleCompany(3, $seedCountry),
                'email' => 'wholesale@' . $brandDomain,
                'address' => CountryProfile::sampleLocation(6, $seedCountry)['full'],
                'customer_type' => 'wholesale',
                'opening_balance' => 0.00,
                'current_balance' => 7500.00,
                'notes' => 'Wholesale bulk buyer (Rice, Pulses, Oil)',
            ]
        );

        // 8. Products
        $productsData = [
            [
                'name' => 'Aashirvaad Shudh Chakki Atta 5kg',
                'sku' => 'ATT-001',
                'barcode' => '890103000001',
                'category_id' => $catModels['rice-and-grains']->id,
                'brand_id' => $brandModels['Aashirvaad']->id,
                'unit' => 'pkt',
                'purchase_price' => 220.00,
                'selling_price' => 245.00,
                'mrp' => 265.00,
                'gst_rate' => 0.00,
                'opening_stock' => 50,
                'current_stock' => 45,
                'min_stock_alert' => 10,
                'batch_number' => 'BCH-ATT-901',
                'expiry_date' => Carbon::now()->addMonths(6),
                'description' => '100% whole wheat atta with 0% maida',
            ],
            [
                'name' => 'India Gate Basmati Rice Feast 1kg',
                'sku' => 'RIC-001',
                'barcode' => '890103000002',
                'category_id' => $catModels['rice-and-grains']->id,
                'brand_id' => $brandModels['Tata']->id,
                'unit' => 'pkt',
                'purchase_price' => 105.00,
                'selling_price' => 125.00,
                'mrp' => 140.00,
                'gst_rate' => 0.00,
                'opening_stock' => 70,
                'current_stock' => 60,
                'min_stock_alert' => 15,
                'batch_number' => 'BCH-RIC-102',
                'expiry_date' => Carbon::now()->addYear(),
                'description' => 'Aromatic long grain basmati rice for daily use',
            ],
            [
                'name' => 'Loose Sona Masoori Rice Raw',
                'sku' => 'RIC-002',
                'barcode' => '890103000003',
                'category_id' => $catModels['rice-and-grains']->id,
                'brand_id' => $brandModels['Local / Farm Fresh']->id,
                'unit' => 'kg',
                'purchase_price' => 48.00,
                'selling_price' => 58.00,
                'mrp' => 65.00,
                'gst_rate' => 0.00,
                'opening_stock' => 400.000,
                'current_stock' => 320.500,
                'min_stock_alert' => 50.000,
                'batch_number' => 'GRAIN-2026-11',
                'expiry_date' => Carbon::now()->addMonths(12),
                'description' => 'Premium old crop Sona Masoori loose grain',
            ],
            [
                'name' => 'Toor Dal (Desi Latur) Loose',
                'sku' => 'DAL-001',
                'barcode' => '890103000004',
                'category_id' => $catModels['pulses-and-dal']->id,
                'brand_id' => $brandModels['Local / Farm Fresh']->id,
                'unit' => 'kg',
                'purchase_price' => 138.00,
                'selling_price' => 160.00,
                'mrp' => 175.00,
                'gst_rate' => 0.00,
                'opening_stock' => 200.000,
                'current_stock' => 140.250,
                'min_stock_alert' => 30.000,
                'batch_number' => 'DAL-26-44',
                'expiry_date' => Carbon::now()->addMonths(8),
                'description' => 'Unpolished premium desi toor dal',
            ],
            [
                'name' => 'Moong Dal Dhuli Loose',
                'sku' => 'DAL-002',
                'barcode' => '890103000005',
                'category_id' => $catModels['pulses-and-dal']->id,
                'brand_id' => $brandModels['Local / Farm Fresh']->id,
                'unit' => 'kg',
                'purchase_price' => 115.00,
                'selling_price' => 135.00,
                'mrp' => 145.00,
                'gst_rate' => 0.00,
                'opening_stock' => 100.000,
                'current_stock' => 85.000,
                'min_stock_alert' => 20.000,
                'batch_number' => 'MNG-26-08',
                'expiry_date' => Carbon::now()->addMonths(8),
                'description' => 'Yellow washed moong dal',
            ],
            [
                'name' => 'Fortune Sunlite Sunflower Oil 1L Pouch',
                'sku' => 'OIL-001',
                'barcode' => '890103000006',
                'category_id' => $catModels['cooking-oil']->id,
                'brand_id' => $brandModels['Fortune']->id,
                'unit' => 'pkt',
                'purchase_price' => 132.00,
                'selling_price' => 148.00,
                'mrp' => 160.00,
                'gst_rate' => 5.00,
                'opening_stock' => 60,
                'current_stock' => 55,
                'min_stock_alert' => 12,
                'batch_number' => 'FTN-OIL-88',
                'expiry_date' => Carbon::now()->addMonths(9),
                'description' => 'Refined sunflower cooking oil pouch',
            ],
            [
                'name' => 'Everest Turmeric Powder (Haldi) 100g',
                'sku' => 'SPI-001',
                'barcode' => '890103000008',
                'category_id' => $catModels['spices']->id,
                'brand_id' => $brandModels['Everest']->id,
                'unit' => 'pkt',
                'purchase_price' => 28.00,
                'selling_price' => 34.00,
                'mrp' => 38.00,
                'gst_rate' => 5.00,
                'opening_stock' => 80,
                'current_stock' => 75,
                'min_stock_alert' => 15,
                'batch_number' => 'EVR-HLD-10',
                'expiry_date' => Carbon::now()->addMonths(11),
                'description' => 'Pure natural turmeric powder',
            ],
            [
                'name' => 'Everest Kashmiri Lal Mirch 100g',
                'sku' => 'SPI-002',
                'barcode' => '890103000009',
                'category_id' => $catModels['spices']->id,
                'brand_id' => $brandModels['Everest']->id,
                'unit' => 'pkt',
                'purchase_price' => 70.00,
                'selling_price' => 85.00,
                'mrp' => 92.00,
                'gst_rate' => 5.00,
                'opening_stock' => 70,
                'current_stock' => 60,
                'min_stock_alert' => 15,
                'batch_number' => 'EVR-MRC-12',
                'expiry_date' => Carbon::now()->addMonths(10),
                'description' => 'Rich red color mild chilly powder',
            ],
            [
                'name' => 'Amul Butter Salted 500g',
                'sku' => 'DAI-001',
                'barcode' => '890103000010',
                'category_id' => $catModels['dairy-products']->id,
                'brand_id' => $brandModels['Amul']->id,
                'unit' => 'pc',
                'purchase_price' => 245.00,
                'selling_price' => 265.00,
                'mrp' => 275.00,
                'gst_rate' => 12.00,
                'opening_stock' => 30,
                'current_stock' => 25,
                'min_stock_alert' => 8,
                'batch_number' => 'AML-BTR-301',
                'expiry_date' => Carbon::now()->addMonths(4),
                'description' => 'Delicious and wholesome salted butter',
            ],
            [
                'name' => 'Amul Taaza Homogenised Toned Milk 1L Tetra',
                'sku' => 'DAI-002',
                'barcode' => '890103000011',
                'category_id' => $catModels['dairy-products']->id,
                'brand_id' => $brandModels['Amul']->id,
                'unit' => 'pc',
                'purchase_price' => 66.00,
                'selling_price' => 72.00,
                'mrp' => 74.00,
                'gst_rate' => 5.00,
                'opening_stock' => 45,
                'current_stock' => 35,
                'min_stock_alert' => 10,
                'batch_number' => 'AML-MLK-99',
                'expiry_date' => Carbon::now()->addMonths(5),
                'description' => 'Fresh toned milk long life tetra pack',
            ],
            [
                'name' => 'Parle-G Gold Biscuit 250g',
                'sku' => 'SNK-001',
                'barcode' => '890103000012',
                'category_id' => $catModels['biscuits-and-snacks']->id,
                'brand_id' => $brandModels['Parle']->id,
                'unit' => 'pkt',
                'purchase_price' => 24.00,
                'selling_price' => 28.00,
                'mrp' => 30.00,
                'gst_rate' => 18.00,
                'opening_stock' => 150,
                'current_stock' => 120,
                'min_stock_alert' => 25,
                'batch_number' => 'PRL-GLD-40',
                'expiry_date' => Carbon::now()->addMonths(5),
                'description' => 'Glucose biscuit with milk and wheat',
            ],
            [
                'name' => 'Britannia Good Day Cashew 200g',
                'sku' => 'SNK-002',
                'barcode' => '890103000013',
                'category_id' => $catModels['biscuits-and-snacks']->id,
                'brand_id' => $brandModels['Britannia']->id,
                'unit' => 'pkt',
                'purchase_price' => 36.00,
                'selling_price' => 42.00,
                'mrp' => 45.00,
                'gst_rate' => 18.00,
                'opening_stock' => 90,
                'current_stock' => 80,
                'min_stock_alert' => 15,
                'batch_number' => 'BRT-GDY-11',
                'expiry_date' => Carbon::now()->addMonths(6),
                'description' => 'Rich butter cookies with cashew nuts',
            ],
            [
                'name' => 'Haldiram Nagpur Bhujia Sev 400g',
                'sku' => 'SNK-003',
                'barcode' => '890103000014',
                'category_id' => $catModels['biscuits-and-snacks']->id,
                'brand_id' => $brandModels['Haldiram']->id,
                'unit' => 'pkt',
                'purchase_price' => 84.00,
                'selling_price' => 100.00,
                'mrp' => 110.00,
                'gst_rate' => 12.00,
                'opening_stock' => 60,
                'current_stock' => 50,
                'min_stock_alert' => 10,
                'batch_number' => 'HLD-BHJ-09',
                'expiry_date' => Carbon::now()->addMonths(4),
                'description' => 'Spicy crispy moth flour noodle snacks',
            ],
            [
                'name' => 'Maggi 2-Minute Masala Noodles 70g',
                'sku' => 'PKG-001',
                'barcode' => '890103000015',
                'category_id' => $catModels['packaged-foods']->id,
                'brand_id' => $brandModels['Maggi']->id,
                'unit' => 'pkt',
                'purchase_price' => 11.50,
                'selling_price' => 14.00,
                'mrp' => 14.00,
                'gst_rate' => 12.00,
                'opening_stock' => 250,
                'current_stock' => 200,
                'min_stock_alert' => 40,
                'batch_number' => 'MGI-NDL-55',
                'expiry_date' => Carbon::now()->addMonths(8),
                'description' => 'Instant masala noodles with tastemaker',
            ],
            [
                'name' => 'Brooke Bond Red Label Tea 500g',
                'sku' => 'BEV-001',
                'barcode' => '890103000016',
                'category_id' => $catModels['beverages']->id,
                'brand_id' => $brandModels['Brooke Bond']->id,
                'unit' => 'pkt',
                'purchase_price' => 235.00,
                'selling_price' => 265.00,
                'mrp' => 290.00,
                'gst_rate' => 5.00,
                'opening_stock' => 50,
                'current_stock' => 45,
                'min_stock_alert' => 10,
                'batch_number' => 'BBD-TEA-71',
                'expiry_date' => Carbon::now()->addMonths(12),
                'description' => 'Taste of togetherness tea powder',
            ],
            [
                'name' => 'Colgate Strong Teeth Toothpaste 200g',
                'sku' => 'PER-001',
                'barcode' => '890103000017',
                'category_id' => $catModels['personal-care']->id,
                'brand_id' => $brandModels['Colgate']->id,
                'unit' => 'pc',
                'purchase_price' => 102.00,
                'selling_price' => 120.00,
                'mrp' => 135.00,
                'gst_rate' => 18.00,
                'opening_stock' => 60,
                'current_stock' => 50,
                'min_stock_alert' => 12,
                'batch_number' => 'CLG-ST-88',
                'expiry_date' => Carbon::now()->addMonths(18),
                'description' => 'Amino Shakti formula for 2x stronger teeth',
            ],
            [
                'name' => 'Dettol Original Bathing Soap 125g (Pack of 3)',
                'sku' => 'PER-002',
                'barcode' => '890103000018',
                'category_id' => $catModels['personal-care']->id,
                'brand_id' => $brandModels['Dettol']->id,
                'unit' => 'pkt',
                'purchase_price' => 125.00,
                'selling_price' => 145.00,
                'mrp' => 165.00,
                'gst_rate' => 18.00,
                'opening_stock' => 40,
                'current_stock' => 35,
                'min_stock_alert' => 8,
                'batch_number' => 'DTL-SP-30',
                'expiry_date' => Carbon::now()->addMonths(20),
                'description' => 'Germ protection bathing bar',
            ],
            [
                'name' => 'Surf Excel Easy Wash Detergent Powder 1kg',
                'sku' => 'CLN-001',
                'barcode' => '890103000019',
                'category_id' => $catModels['household-cleaning']->id,
                'brand_id' => $brandModels['Surf Excel']->id,
                'unit' => 'pkt',
                'purchase_price' => 115.00,
                'selling_price' => 135.00,
                'mrp' => 145.00,
                'gst_rate' => 18.00,
                'opening_stock' => 50,
                'current_stock' => 40,
                'min_stock_alert' => 10,
                'batch_number' => 'SRF-EZ-12',
                'expiry_date' => Carbon::now()->addMonths(24),
                'description' => 'Removes tough stains easily like brushing',
            ],
            [
                'name' => 'Fresh Red Onions (Nashik)',
                'sku' => 'VEG-001',
                'barcode' => '890103000020',
                'category_id' => $catModels['vegetables']->id,
                'brand_id' => $brandModels['Local / Farm Fresh']->id,
                'unit' => 'kg',
                'purchase_price' => 28.00,
                'selling_price' => 35.00,
                'mrp' => 40.00,
                'gst_rate' => 0.00,
                'opening_stock' => 120.000,
                'current_stock' => 85.000,
                'min_stock_alert' => 20.000,
                'batch_number' => 'VEG-ON-26',
                'expiry_date' => Carbon::now()->addDays(14),
                'description' => 'Fresh medium-sized dry red onions',
            ],
            [
                'name' => 'Fresh Potatoes (Agra Jyoti)',
                'sku' => 'VEG-002',
                'barcode' => '890103000021',
                'category_id' => $catModels['vegetables']->id,
                'brand_id' => $brandModels['Local / Farm Fresh']->id,
                'unit' => 'kg',
                'purchase_price' => 22.00,
                'selling_price' => 30.00,
                'mrp' => 35.00,
                'gst_rate' => 0.00,
                'opening_stock' => 150.000,
                'current_stock' => 110.000,
                'min_stock_alert' => 25.000,
                'batch_number' => 'VEG-PT-26',
                'expiry_date' => Carbon::now()->addDays(20),
                'description' => 'Firm baking & cooking potatoes',
            ],
            // Low stock trigger item (stock = 3, threshold = 10)
            [
                'name' => 'Tata Salt Vacuum Evaporated 1kg',
                'sku' => 'SPI-003',
                'barcode' => '890103000022',
                'category_id' => $catModels['spices']->id,
                'brand_id' => $brandModels['Tata']->id,
                'unit' => 'pkt',
                'purchase_price' => 22.00,
                'selling_price' => 26.00,
                'mrp' => 28.00,
                'gst_rate' => 0.00,
                'opening_stock' => 50,
                'current_stock' => 3, // LOW STOCK ALERT
                'min_stock_alert' => 15,
                'batch_number' => 'TT-SLT-03',
                'expiry_date' => Carbon::now()->addMonths(12),
                'description' => 'Desh ka namak with iodine guarantee',
            ],
            // Nearing expiry trigger item (expiry in 18 days)
            [
                'name' => 'Nestle Milkmaid Sweetened Condensed Milk 380g',
                'sku' => 'DAI-003',
                'barcode' => '890103000023',
                'category_id' => $catModels['dairy-products']->id,
                'brand_id' => $brandModels['Nestle']->id,
                'unit' => 'pc',
                'purchase_price' => 120.00,
                'selling_price' => 140.00,
                'mrp' => 150.00,
                'gst_rate' => 12.00,
                'opening_stock' => 20,
                'current_stock' => 6,
                'min_stock_alert' => 5,
                'batch_number' => 'NST-MLK-04',
                'expiry_date' => Carbon::now()->addDays(18), // NEARING EXPIRY ALERT
                'description' => 'Sweetened condensed milk for sweets and desserts',
            ],
        ];

        $productModels = [];
        foreach ($productsData as $pData) {
            $prod = Product::firstOrCreate(['barcode' => $pData['barcode']], $pData);
            $productModels[$prod->sku] = $prod;

            // Log initial stock movement
            StockMovement::create([
                'product_id' => $prod->id,
                'user_id' => $admin->id,
                'type' => 'opening',
                'reference_type' => null,
                'reference_id' => null,
                'quantity_before' => 0,
                'quantity_change' => $prod->current_stock,
                'quantity_after' => $prod->current_stock,
                'unit_cost' => $prod->purchase_price,
                'total_value' => $prod->current_stock * $prod->purchase_price,
                'batch_number' => $prod->batch_number,
                'movement_date' => Carbon::now()->subDays(10),
                'notes' => 'Opening stock recorded',
            ]);
        }

        // 9. Expenses demo
        $expensesDemo = [
            ['cat' => 'Shop rent', 'title' => 'Shop Monthly Rent - Nov', 'amount' => 15000.00, 'method' => 'bank', 'days_ago' => 5],
            ['cat' => 'Electricity', 'title' => 'BESCOM Commercial Power Bill', 'amount' => 3450.00, 'method' => 'upi', 'days_ago' => 3],
            ['cat' => 'Packaging', 'title' => 'Biodegradable carry bags and roll bags', 'amount' => 1200.00, 'method' => 'cash', 'days_ago' => 2],
            ['cat' => 'Internet', 'title' => 'JioFiber Store Wifi & Billing connection', 'amount' => 899.00, 'method' => 'upi', 'days_ago' => 1],
            ['cat' => 'Transportation', 'title' => 'Auto freight charges for APMC wholesale grain pickup', 'amount' => 650.00, 'method' => 'cash', 'days_ago' => 0],
        ];

        foreach ($expensesDemo as $e) {
            $exp = Expense::create([
                'expense_category_id' => $expCatModels[$e['cat']]->id,
                'user_id' => $admin->id,
                'title' => $e['title'],
                'expense_date' => Carbon::now()->subDays($e['days_ago']),
                'amount' => $e['amount'],
                'payment_method' => $e['method'],
                'description' => 'Regular store operating expense',
            ]);

            Payment::create([
                'payment_no' => 'PAY-EXP-' . rand(1000, 9999),
                'type' => 'expense_payment',
                'payment_date' => Carbon::now()->subDays($e['days_ago']),
                'expense_id' => $exp->id,
                'user_id' => $admin->id,
                'amount' => $e['amount'],
                'payment_method' => $e['method'],
                'transaction_reference' => 'TXN-' . strtoupper(substr(md5(rand()), 0, 8)),
                'notes' => $e['title'],
            ]);
        }

        // 10. Demo Purchases
        $purch1 = Purchase::create([
            'purchase_no' => 'PUR-2026-001',
            'supplier_id' => $sup1->id,
            'user_id' => $admin->id,
            'supplier_invoice_no' => 'SKWT/8841',
            'purchase_date' => Carbon::now()->subDays(4),
            'subtotal' => 25000.00,
            'discount_amount' => 500.00,
            'tax_amount' => 0.00,
            'additional_charges' => 200.00,
            'grand_total' => 24700.00,
            'paid_amount' => 12200.00,
            'due_amount' => 12500.00,
            'payment_status' => 'partial',
            'payment_method' => 'bank',
            'status' => 'received',
            'notes' => 'Bulk supply of Atta and Basmati Rice',
        ]);

        PurchaseItem::create([
            'purchase_id' => $purch1->id,
            'product_id' => $productModels['ATT-001']->id,
            'product_name' => $productModels['ATT-001']->name,
            'quantity' => 50.000,
            'purchase_rate' => 220.00,
            'discount_amount' => 0.00,
            'tax_rate' => 0.00,
            'tax_amount' => 0.00,
            'total_amount' => 11000.00,
            'batch_number' => 'BCH-ATT-901',
            'expiry_date' => Carbon::now()->addMonths(6),
        ]);

        PurchaseItem::create([
            'purchase_id' => $purch1->id,
            'product_id' => $productModels['RIC-001']->id,
            'product_name' => $productModels['RIC-001']->name,
            'quantity' => 130.000,
            'purchase_rate' => 105.00,
            'discount_amount' => 0.00,
            'tax_rate' => 0.00,
            'tax_amount' => 0.00,
            'total_amount' => 13650.00,
            'batch_number' => 'BCH-RIC-102',
            'expiry_date' => Carbon::now()->addYear(),
        ]);

        // Supplier Ledger Entry
        SupplierLedger::create([
            'supplier_id' => $sup1->id,
            'date' => Carbon::now()->subDays(4),
            'type' => 'purchase_credit',
            'reference_id' => $purch1->id,
            'debit' => 0.00,
            'credit' => 24700.00,
            'balance' => 24700.00,
            'payment_method' => 'credit',
            'description' => 'Purchase Bill # ' . $purch1->purchase_no,
        ]);

        SupplierLedger::create([
            'supplier_id' => $sup1->id,
            'date' => Carbon::now()->subDays(4),
            'type' => 'payment_made',
            'reference_id' => $purch1->id,
            'debit' => 12200.00,
            'credit' => 0.00,
            'balance' => 12500.00,
            'payment_method' => 'bank',
            'description' => 'Partial bank transfer on delivery for Bill # ' . $purch1->purchase_no,
        ]);

        Payment::create([
            'payment_no' => 'PAY-SUP-' . rand(1000, 9999),
            'type' => 'supplier_payout',
            'payment_date' => Carbon::now()->subDays(4),
            'supplier_id' => $sup1->id,
            'purchase_id' => $purch1->id,
            'user_id' => $admin->id,
            'amount' => 12200.00,
            'payment_method' => 'bank',
            'transaction_reference' => 'NEFT-889104',
            'notes' => 'Partial payment for ' . $purch1->purchase_no,
        ]);

        // 11. Demo Completed Sales
        // Sale 1: Walk-in Cash Sale
        $sale1 = Sale::create([
            'invoice_no' => 'KIR-2026-0001',
            'user_id' => $cashier->id,
            'customer_id' => $walkIn->id,
            'sale_date' => Carbon::now()->subHours(5),
            'subtotal' => 455.00,
            'discount_type' => 'fixed',
            'discount_rate' => 0.00,
            'discount_amount' => 15.00,
            'tax_amount' => 10.50,
            'additional_charges' => 0.00,
            'round_off' => -0.50,
            'grand_total' => 450.00,
            'paid_amount' => 450.00,
            'due_amount' => 0.00,
            'payment_status' => 'paid',
            'payment_method' => 'cash',
            'status' => 'completed',
            'notes' => 'Counter walk-in customer sale',
        ]);

        SaleItem::create([
            'sale_id' => $sale1->id,
            'product_id' => $productModels['ATT-001']->id,
            'product_name' => $productModels['ATT-001']->name,
            'sku' => $productModels['ATT-001']->sku,
            'barcode' => $productModels['ATT-001']->barcode,
            'unit' => 'pkt',
            'quantity' => 1.000,
            'unit_price' => 245.00,
            'mrp' => 265.00,
            'purchase_cost' => 220.00,
            'discount_amount' => 0.00,
            'tax_rate' => 0.00,
            'tax_amount' => 0.00,
            'total_price' => 245.00,
        ]);

        SaleItem::create([
            'sale_id' => $sale1->id,
            'product_id' => $productModels['SNK-001']->id,
            'product_name' => $productModels['SNK-001']->name,
            'sku' => $productModels['SNK-001']->sku,
            'barcode' => $productModels['SNK-001']->barcode,
            'unit' => 'pkt',
            'quantity' => 2.000,
            'unit_price' => 28.00,
            'mrp' => 30.00,
            'purchase_cost' => 24.00,
            'discount_amount' => 0.00,
            'tax_rate' => 18.00,
            'tax_amount' => 8.54,
            'total_price' => 56.00,
        ]);

        SaleItem::create([
            'sale_id' => $sale1->id,
            'product_id' => $productModels['OIL-001']->id,
            'product_name' => $productModels['OIL-001']->name,
            'sku' => $productModels['OIL-001']->sku,
            'barcode' => $productModels['OIL-001']->barcode,
            'unit' => 'pkt',
            'quantity' => 1.000,
            'unit_price' => 148.00,
            'mrp' => 160.00,
            'purchase_cost' => 132.00,
            'discount_amount' => 0.00,
            'tax_rate' => 5.00,
            'tax_amount' => 7.05,
            'total_price' => 148.00,
        ]);

        Payment::create([
            'payment_no' => 'PAY-POS-' . rand(1000, 9999),
            'type' => 'sale_direct',
            'payment_date' => Carbon::now()->subHours(5),
            'sale_id' => $sale1->id,
            'customer_id' => $walkIn->id,
            'user_id' => $cashier->id,
            'amount' => 450.00,
            'payment_method' => 'cash',
            'notes' => 'Paid in cash at POS counter',
        ]);

        // Sale 2: UPI Sale
        $sale2 = Sale::create([
            'invoice_no' => 'KIR-2026-0002',
            'user_id' => $cashier->id,
            'customer_id' => $cust2->id,
            'sale_date' => Carbon::now()->subHours(3),
            'subtotal' => 610.00,
            'discount_type' => 'fixed',
            'discount_rate' => 0.00,
            'discount_amount' => 10.00,
            'tax_amount' => 24.50,
            'additional_charges' => 0.00,
            'round_off' => 0.00,
            'grand_total' => 600.00,
            'paid_amount' => 600.00,
            'due_amount' => 0.00,
            'payment_status' => 'paid',
            'payment_method' => 'upi',
            'status' => 'completed',
            'notes' => 'Customer paid via PhonePe UPI QR code',
        ]);

        SaleItem::create([
            'sale_id' => $sale2->id,
            'product_id' => $productModels['DAI-001']->id,
            'product_name' => $productModels['DAI-001']->name,
            'sku' => $productModels['DAI-001']->sku,
            'barcode' => $productModels['DAI-001']->barcode,
            'unit' => 'pc',
            'quantity' => 1.000,
            'unit_price' => 265.00,
            'mrp' => 275.00,
            'purchase_cost' => 245.00,
            'discount_amount' => 0.00,
            'tax_rate' => 12.00,
            'tax_amount' => 28.39,
            'total_price' => 265.00,
        ]);

        SaleItem::create([
            'sale_id' => $sale2->id,
            'product_id' => $productModels['BEV-001']->id,
            'product_name' => $productModels['BEV-001']->name,
            'sku' => $productModels['BEV-001']->sku,
            'barcode' => $productModels['BEV-001']->barcode,
            'unit' => 'pkt',
            'quantity' => 1.000,
            'unit_price' => 265.00,
            'mrp' => 290.00,
            'purchase_cost' => 235.00,
            'discount_amount' => 0.00,
            'tax_rate' => 5.00,
            'tax_amount' => 12.62,
            'total_price' => 265.00,
        ]);

        SaleItem::create([
            'sale_id' => $sale2->id,
            'product_id' => $productModels['SPI-002']->id,
            'product_name' => $productModels['SPI-002']->name,
            'sku' => $productModels['SPI-002']->sku,
            'barcode' => $productModels['SPI-002']->barcode,
            'unit' => 'pkt',
            'quantity' => 1.000,
            'unit_price' => 85.00,
            'mrp' => 92.00,
            'purchase_cost' => 70.00,
            'discount_amount' => 5.00,
            'tax_rate' => 5.00,
            'tax_amount' => 3.81,
            'total_price' => 80.00,
        ]);

        Payment::create([
            'payment_no' => 'PAY-POS-' . rand(1000, 9999),
            'type' => 'sale_direct',
            'payment_date' => Carbon::now()->subHours(3),
            'sale_id' => $sale2->id,
            'customer_id' => $cust2->id,
            'user_id' => $cashier->id,
            'amount' => 600.00,
            'payment_method' => 'upi',
            'transaction_reference' => 'UPI-REF-909281',
            'notes' => 'Received via store GPay / PhonePe QR',
        ]);

        // Sale 3: Credit / Udhaar Sale
        $sale3 = Sale::create([
            'invoice_no' => 'KIR-2026-0003',
            'user_id' => $cashier->id,
            'customer_id' => $cust1->id,
            'sale_date' => Carbon::now()->subDays(1),
            'subtotal' => 1450.00,
            'discount_type' => 'fixed',
            'discount_rate' => 0.00,
            'discount_amount' => 0.00,
            'tax_amount' => 18.00,
            'additional_charges' => 0.00,
            'round_off' => 0.00,
            'grand_total' => 1450.00,
            'paid_amount' => 0.00,
            'due_amount' => 1450.00,
            'payment_status' => 'due',
            'payment_method' => 'credit',
            'status' => 'completed',
            'notes' => 'Added to customer Khata account (Udhaar)',
        ]);

        SaleItem::create([
            'sale_id' => $sale3->id,
            'product_id' => $productModels['ATT-001']->id,
            'product_name' => $productModels['ATT-001']->name,
            'sku' => $productModels['ATT-001']->sku,
            'barcode' => $productModels['ATT-001']->barcode,
            'unit' => 'pkt',
            'quantity' => 2.000,
            'unit_price' => 245.00,
            'mrp' => 265.00,
            'purchase_cost' => 220.00,
            'discount_amount' => 0.00,
            'tax_rate' => 0.00,
            'tax_amount' => 0.00,
            'total_price' => 490.00,
        ]);

        SaleItem::create([
            'sale_id' => $sale3->id,
            'product_id' => $productModels['DAL-001']->id,
            'product_name' => $productModels['DAL-001']->name,
            'sku' => $productModels['DAL-001']->sku,
            'barcode' => $productModels['DAL-001']->barcode,
            'unit' => 'kg',
            'quantity' => 3.000,
            'unit_price' => 160.00,
            'mrp' => 175.00,
            'purchase_cost' => 138.00,
            'discount_amount' => 0.00,
            'tax_rate' => 0.00,
            'tax_amount' => 0.00,
            'total_price' => 480.00,
        ]);

        SaleItem::create([
            'sale_id' => $sale3->id,
            'product_id' => $productModels['CLN-001']->id,
            'product_name' => $productModels['CLN-001']->name,
            'sku' => $productModels['CLN-001']->sku,
            'barcode' => $productModels['CLN-001']->barcode,
            'unit' => 'pkt',
            'quantity' => 2.000,
            'unit_price' => 135.00,
            'mrp' => 145.00,
            'purchase_cost' => 115.00,
            'discount_amount' => 0.00,
            'tax_rate' => 18.00,
            'tax_amount' => 41.18,
            'total_price' => 270.00,
        ]);

        SaleItem::create([
            'sale_id' => $sale3->id,
            'product_id' => $productModels['PER-002']->id,
            'product_name' => $productModels['PER-002']->name,
            'sku' => $productModels['PER-002']->sku,
            'barcode' => $productModels['PER-002']->barcode,
            'unit' => 'pkt',
            'quantity' => 1.000,
            'unit_price' => 145.00,
            'mrp' => 165.00,
            'purchase_cost' => 125.00,
            'discount_amount' => 0.00,
            'tax_rate' => 18.00,
            'tax_amount' => 22.12,
            'total_price' => 145.00,
        ]);

        SaleItem::create([
            'sale_id' => $sale3->id,
            'product_id' => $productModels['VEG-001']->id,
            'product_name' => $productModels['VEG-001']->name,
            'sku' => $productModels['VEG-001']->sku,
            'barcode' => $productModels['VEG-001']->barcode,
            'unit' => 'kg',
            'quantity' => 1.850,
            'unit_price' => 35.00,
            'mrp' => 40.00,
            'purchase_cost' => 28.00,
            'discount_amount' => 0.00,
            'tax_rate' => 0.00,
            'tax_amount' => 0.00,
            'total_price' => 64.75,
        ]);

        // Customer Ledger Entry for Udhaar
        CustomerLedger::create([
            'customer_id' => $cust1->id,
            'date' => Carbon::now()->subDays(1),
            'type' => 'sale_credit',
            'reference_id' => $sale3->id,
            'debit' => 1450.00,
            'credit' => 0.00,
            'balance' => 1450.00,
            'payment_method' => 'credit',
            'description' => 'Invoice # ' . $sale3->invoice_no . ' (Grocery purchase on credit)',
        ]);
    }
}
