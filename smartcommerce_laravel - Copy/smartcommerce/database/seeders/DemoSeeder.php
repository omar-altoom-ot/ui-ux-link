<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\SmartList;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            $this->command?->warn('Demo data is only available in local/testing environments.');
            return;
        }

        DB::transaction(function () {
            $catalog = [
                'fresh' => ['Fresh', [
                    ['تفاح أحمر', 'تفاح طازج ومقرمش · عبوة 1 كيلو', 1.60],
                    ['بندورة بلدية', 'بندورة للسلطة والطبخ · 1 كيلو', 0.85],
                    ['خيار طازج', 'خيار صغير للسلطات · 1 كيلو', 0.70],
                    ['ليمون بلدي', 'ليمون طازج · عبوة نصف كيلو', 0.90],
                    ['بطاطا طازجة', 'بطاطا للطبخ والتحمير · 1 كيلو', 0.65],
                    ['فلفل حلو ملون', 'ثلاث حبات فلفل بألوان متنوعة', 1.40],
                ]],
                'dairy' => ['Dairy', [
                    ['حليب طازج كامل الدسم', 'حليب مبستر كامل الدسم · 1 لتر', 1.15],
                    ['لبنة بلدية', 'لبنة كريمية للفطور · 500 غرام', 2.20],
                    ['جبنة بيضاء', 'جبنة بيضاء قليلة الملح · 500 غرام', 2.75],
                    ['لبن عائلي', 'لبن زبادي سادة · 1 كيلو', 1.35],
                    ['زبدة غير مملحة', 'زبدة للطبخ والخبز · 200 غرام', 1.95],
                    ['دانيت شوكولاتة', 'حلوى الحليب بالشوكولاتة · 100 غرام', 0.45],
                ]],
                'pantry' => ['Pantry', [
                    ['زيت زيتون بكر', 'زيت زيتون أردني · زجاجة 500 مل', 5.50],
                    ['عدس أحمر', 'عدس مقشور للشوربة · 1 كيلو', 1.65],
                    ['حمص حب', 'حمص جاف للطبخ · 1 كيلو', 1.50],
                    ['معكرونة بيني', 'معكرونة قمح قاسي · 500 غرام', 0.85],
                    ['رز مصري', 'أرز قصير الحبة للطبخ · 1 كيلو', 1.20],
                    ['طحينة سمسم', 'طحينة سمسم ناعمة · 400 غرام', 2.40],
                ]],
                'meat' => ['Meat', [
                    ['صدر دجاج طازج', 'صدور دجاج بدون عظم · 1 كيلو', 4.25],
                    ['لحم بقري مفروم', 'لحم بقري مفروم للطبخ · 500 غرام', 4.50],
                    ['دجاجة كاملة', 'دجاجة طازجة · وزن تقريبي 1.2 كيلو', 3.90],
                    ['كفتة جاهزة للطبخ', 'لحم متبل بالبقدونس والبصل · 500 غرام', 4.75],
                    ['شرائح لحم بقري', 'شرائح لحم للطبخ · 500 غرام', 5.20],
                    ['أفخاذ دجاج', 'أفخاذ دجاج طازجة · 1 كيلو', 2.85],
                ]],
                'drinks' => ['Drinks', [
                    ['عصير راني برتقال', 'عصير برتقال من راني · 200 مل', 0.35],
                    ['عصير راني تفاح كبير', 'عصير تفاح من راني · 1 لتر', 1.10],
                    ['عصير مانجو', 'مشروب مانجو · 250 مل', 0.55],
                    ['مياه معدنية', 'مياه شرب معبأة · 1.5 لتر', 0.30],
                    ['شاي أسود', 'شاي أسود للفطور · 100 كيس', 2.10],
                    ['قهوة عربية', 'قهوة عربية مطحونة بالهيل · 250 غرام', 3.25],
                ]],
                'snacks' => ['Snacks', [
                    ['شوكولاتة تركية بالبندق', 'لوح شوكولاتة تركية بالبندق · 80 غرام', 1.40],
                    ['شوكولاتة تركية داكنة', 'شوكولاتة تركية داكنة · 80 غرام', 1.50],
                    ['بسكويت بالشوفان', 'بسكويت شوفان مقرمش · 200 غرام', 1.10],
                    ['مكسرات مشكلة', 'لوز وكاجو وفستق محمص · 150 غرام', 2.50],
                    ['رقائق بطاطا', 'رقائق بطاطا بنكهة الملح · 100 غرام', 0.70],
                    ['تمر مجدول', 'تمر مجدول أردني · 500 غرام', 3.80],
                ]],
                'bakery' => ['Bakery', [
                    ['خبز عربي', 'خبز عربي طازج · 6 أرغفة', 0.40],
                    ['خبز شراك', 'خبز شراك للمنسف · 5 أرغفة', 0.75],
                    ['توست قمح كامل', 'خبز توست بالقمح الكامل · 500 غرام', 1.25],
                    ['خبز برغر', 'خبز برغر بالسمسم · 4 قطع', 0.90],
                    ['كعك بالسمسم', 'كعك مقرمش بالسمسم · 250 غرام', 1.30],
                    ['خبز صاج', 'خبز صاج للسندويشات · 5 قطع', 0.85],
                ]],
                'frozen' => ['Frozen', [
                    ['بطاطا مجمدة', 'بطاطا أصابع جاهزة للقلي · 1 كيلو', 2.20],
                    ['بازيلاء مجمدة', 'بازيلاء خضراء للطبخ · 400 غرام', 1.10],
                    ['ملوخية مجمدة', 'ملوخية مفرومة جاهزة للطبخ · 400 غرام', 1.20],
                    ['خضار مشكلة مجمدة', 'جزر وبازيلاء وفاصوليا · 400 غرام', 1.15],
                    ['ذرة حلوة مجمدة', 'حبوب ذرة حلوة · 400 غرام', 1.30],
                    ['سبانخ مجمدة', 'أوراق سبانخ للطبخ · 400 غرام', 1.00],
                ]],
            ];

            // Interleave categories so the first page has a varied selection.
            for ($index = 0; $index < 6; $index++) {
                foreach ($catalog as $slug => [$categoryName, $items]) {
                    $category = Category::firstOrCreate(['slug' => $slug], ['name' => $categoryName]);
                    [$name, $detail, $price] = $items[$index];
                    Product::firstOrCreate(['slug' => 'demo-'.$slug.'-'.($index + 1)], [
                        'category_id' => $category->id, 'name' => $name, 'detail' => $detail,
                        'image_url' => '/images/demo/'.$slug.'.svg', 'price' => $price,
                        'stock' => $index === 3 ? 0 : ($index === 4 ? 4 : 45 + $index * 8),
                    ]);
                }
            }

            foreach (['customer', 'admin'] as $role) {
                $user = User::firstOrNew(['email' => 'demo.'.$role.'@example.test']);
                if (! $user->exists) {
                    $user->name = $role === 'admin' ? 'Demo Store Manager' : 'Demo Shopper';
                    $user->password = Hash::make('DemoShop2026!');
                    $user->role = $role;
                    $user->location = 'Demo address · Amman';
                    $user->save();
                }
            }

            $names = ['Lina Ahmad', 'Omar Khalil', 'Sara Ali', 'Yazan Saleh', 'Noor Sami', 'Rami Hasan', 'Hala Khaled', 'Tala Nasser', 'Adam Sami', 'Dina Omar', 'Jad Younis'];
            foreach ($names as $index => $name) {
                User::firstOrCreate(['email' => 'demo.shopper.'.($index + 1).'@example.test'], [
                    'name' => $name, 'password' => Hash::make('DemoShop2026!'), 'location' => 'Demo address · Amman',
                ]);
            }

            $customers = User::where('email', 'like', 'demo.%@example.test')->where('role', 'customer')->orderBy('id')->get();
            $products = Product::where('slug', 'like', 'demo-%')->where('stock', '>', 5)->get();
            for ($index = 0; $index < 36; $index++) {
                $number = 'DEMO-'.str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT);
                if (Order::where('order_number', $number)->exists()) {
                    continue;
                }
                $customer = $index < 18
                    ? $customers->firstWhere('email', 'demo.customer@example.test')
                    : $customers[1 + ($index - 18) % ($customers->count() - 1)];
                $status = ['new', 'preparing', 'delivered', 'delivered', 'cancelled', 'new'][$index % 6];
                $order = Order::create([
                    'user_id' => $customer->id, 'order_number' => $number, 'status' => $status,
                    'payment_method' => 'cod', 'payment_status' => $status === 'delivered' ? 'paid' : 'pending',
                    'contact_email' => $customer->email, 'phone' => 'DEMO-NOT-A-PHONE',
                    'first_name' => explode(' ', $customer->name)[0], 'last_name' => 'Demo',
                    'address' => 'Demo street, sample building', 'city' => 'Amman',
                    'subtotal' => 0, 'total' => 0, 'notes' => 'Dummy order for preview and testing.',
                    'created_at' => now()->subHours($index * 9),
                ]);
                $total = 0;
                for ($line = 0; $line < 3; $line++) {
                    $product = $products[($index * 3 + $line) % $products->count()];
                    $quantity = 1 + $line % 2;
                    $lineTotal = $product->priceInCents() * $quantity;
                    $order->items()->create([
                        'product_id' => $product->id, 'product_name' => $product->name,
                        'unit_price' => $product->price, 'quantity' => $quantity, 'line_total' => $lineTotal / 100,
                    ]);
                    $total += $lineTotal;
                    if ($status !== 'cancelled') {
                        $product->decrement('stock', $quantity);
                    }
                }
                $order->update(['subtotal' => $total / 100, 'total' => $total / 100]);
            }

            $shopper = User::where('email', 'demo.customer@example.test')->firstOrFail();
            $products = Product::where('slug', 'like', 'demo-%')->where('stock', '>', 0)->limit(12)->get();

            Product::where('slug', 'like', 'demo-%')->orderBy('id')->limit(8)->update(['is_featured' => true]);

            $reviewers = User::where('email', 'like', 'demo.shopper.%@example.test')->orderBy('id')->limit(6)->get();
            $reviewBodies = [
                'Lovely quality and arrived in perfect condition. Will order again.',
                'Exactly what I expected. Great value for the price.',
                'A regular in our weekly shop now. Fresh and well packed.',
            ];
            foreach ($products->take(10) as $index => $product) {
                foreach ($reviewers->take(2) as $offset => $reviewer) {
                    \App\Models\Review::firstOrCreate(
                        ['product_id' => $product->id, 'user_id' => $reviewer->id],
                        [
                            'rating' => 5 - (($index + $offset) % 2),
                            'title' => $offset === 0 ? 'A great everyday pick' : 'Would buy again',
                            'body' => $reviewBodies[($index + $offset) % count($reviewBodies)],
                            'is_approved' => true,
                        ]
                    );
                }
            }

            foreach ($products->take(8) as $product) {
                $shopper->wishlistItems()->firstOrCreate(['product_id' => $product->id]);
            }
            $cart = $shopper->cart()->firstOrCreate();
            foreach ($products->take(3) as $product) {
                $cart->items()->firstOrCreate(['product_id' => $product->id], ['quantity' => 1]);
            }
            foreach (['بدي فطور للعيلة', 'مشتريات الأسبوع', 'بدي أطبخ غدا لأربع أشخاص'] as $prompt) {
                $list = SmartList::firstOrCreate(['user_id' => $shopper->id, 'prompt' => $prompt]);
                if ($list->items()->exists()) {
                    continue;
                }
                foreach ($products->take(4) as $product) {
                    $list->items()->create([
                        'product_id' => $product->id, 'name' => $product->name,
                        'detail' => 'Dummy smart list result for preview.', 'unit_price' => $product->price, 'quantity' => 1,
                    ]);
                }
            }
        });
    }
}
