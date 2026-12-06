<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\BoxSize;
use App\Models\BoxStyle;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\PersonalizationOption;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoOrderSeeder extends Seeder
{
    public function run(): void
    {
        $customers = User::where('role', User::ROLE_CUSTOMER)->get();
        $products = Product::active()->get();
        $admin = User::where('role', User::ROLE_ADMIN)->first();

        if ($customers->isEmpty() || $products->isEmpty()) {
            return;
        }

        $addresses = [
            ['label' => 'Home', 'recipient_name' => 'Aarav Karki', 'phone' => '9801234567', 'province' => 'Bagmati', 'district' => 'Lalitpur', 'municipality' => 'Lalitpur Metropolitan', 'ward_no' => '14', 'street' => 'Jhamsikhel Road, House 22', 'postal_code' => '44600', 'is_default' => true],
            ['label' => 'Home', 'recipient_name' => 'Samiksha Adhikari', 'phone' => '9812345678', 'province' => 'Gandaki', 'district' => 'Kaski', 'municipality' => 'Pokhara Metropolitan', 'ward_no' => '8', 'street' => 'Lakeside Road, House 7', 'postal_code' => '33700', 'is_default' => true],
            ['label' => 'Parents', 'recipient_name' => 'Nischal Basnet', 'phone' => '9823456789', 'province' => 'Lumbini', 'district' => 'Rupandehi', 'municipality' => 'Butwal Metropolitan', 'ward_no' => '3', 'street' => 'Ram Janaki Path, House 45', 'postal_code' => '42200', 'is_default' => true],
            ['label' => 'Home', 'recipient_name' => 'Pratiksha Rai', 'phone' => '9834567890', 'province' => 'Koshi', 'district' => 'Sunsari', 'municipality' => 'Itahari Municipality', 'ward_no' => '11', 'street' => 'Biratnagar Road, House 9', 'postal_code' => '56700', 'is_default' => true],
            ['label' => 'Home', 'recipient_name' => 'Bipul Tamang', 'phone' => '9845678901', 'province' => 'Karnali', 'district' => 'Surkhet', 'municipality' => 'Birendranagar', 'ward_no' => '5', 'street' => 'Neelkanth Chowk, House 3', 'postal_code' => '53000', 'is_default' => true],
        ];

        foreach ($customers as $index => $customer) {
            Address::updateOrCreate(
                ['user_id' => $customer->id, 'label' => $addresses[$index]['label']],
                $addresses[$index] + ['user_id' => $customer->id]
            );
        }

        $boxSizes = BoxSize::active()->orderBy('capacity')->get()->keyBy('name');
        $boxStyles = BoxStyle::active()->pluck('id', 'name');
        $personalizations = PersonalizationOption::active()->pluck('id', 'name');

        $plans = [
            ['status' => Order::STATUS_DELIVERED, 'days_ago' => 34, 'boxes' => 1, 'extras' => 2, 'method' => 'esewa', 'paid' => 'paid'],
            ['status' => Order::STATUS_DELIVERED, 'days_ago' => 26, 'boxes' => 1, 'extras' => 0, 'method' => 'cod', 'paid' => 'paid'],
            ['status' => Order::STATUS_SHIPPED, 'days_ago' => 12, 'boxes' => 2, 'extras' => 1, 'method' => 'khalti', 'paid' => 'paid'],
            ['status' => Order::STATUS_PACKED, 'days_ago' => 6, 'boxes' => 1, 'extras' => 3, 'method' => 'cod', 'paid' => 'unpaid'],
            ['status' => Order::STATUS_CRAFTING, 'days_ago' => 3, 'boxes' => 1, 'extras' => 1, 'method' => 'esewa', 'paid' => 'paid'],
            ['status' => Order::STATUS_PENDING, 'days_ago' => 1, 'boxes' => 0, 'extras' => 1, 'method' => 'cod', 'paid' => 'unpaid'],
            ['status' => Order::STATUS_PENDING, 'days_ago' => 0, 'boxes' => 1, 'extras' => 2, 'method' => 'khalti', 'paid' => 'unpaid'],
            ['status' => Order::STATUS_CANCELLED, 'days_ago' => 9, 'boxes' => 0, 'extras' => 0, 'method' => 'cod', 'paid' => 'unpaid'],
        ];

        $messages = [
            'Happy birthday! Wishing you a beautiful year ahead. Enjoy every handmade detail.',
            'Congratulations on the new home. May it bring you warmth and laughter.',
            'Thank you for being the best friend anyone could ask for.',
            'Thinking of you on your special day.',
            'Wishing you a season filled with warmth and good health.',
        ];

        foreach ($plans as $index => $plan) {
            $customer = $customers[$index % $customers->count()];
            $address = $customer->addresses()->first();
            $placedAt = now()->subDays($plan['days_ago'])->subHours(random_int(1, 12));

            $order = Order::create([
                'user_id' => $customer->id,
                'subtotal' => 0,
                'discount' => 0,
                'shipping_fee' => 0,
                'total' => 0,
                'status' => $plan['status'],
                'payment_method' => $plan['method'],
                'payment_status' => $plan['paid'],
                'transaction_id' => $plan['paid'] === 'paid' ? 'TXN'.strtoupper(substr(md5((string) $index), 0, 10)) : null,
                'shipping_address' => $address->toSnapshot(),
                'customer_note' => $plan['status'] === Order::STATUS_PENDING && $index % 2 === 0
                    ? 'Please call before delivering, the recipient works night shifts.'
                    : null,
                'placed_at' => $placedAt,
            ]);

            $subtotal = 0.0;

            // Plain products
            foreach ($products->random(random_int(1, 2)) as $product) {
                $quantity = random_int(1, 2);
                $unitPrice = $product->current_price;

                $order->items()->create([
                    'item_type' => CartItem::TYPE_PRODUCT,
                    'product_id' => $product->id,
                    'item_name' => $product->name,
                    'item_image' => $product->image,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'line_total' => $unitPrice * $quantity,
                    'configuration' => null,
                ]);

                $subtotal += $unitPrice * $quantity;
                $product->decrement('stock', min($quantity, $product->stock));
            }

            // Personalized gift boxes
            for ($box = 0; $box < $plan['boxes']; $box++) {
                $boxSize = $boxSizes->random();
                $boxStyleName = $boxStyles->keys()->random();
                $boxStyleId = $boxStyles[$boxStyleName];
                $personalizationName = $plan['extras'] > 0
                    ? $personalizations->keys()->random()
                    : null;
                $personalizationId = $personalizationName ? $personalizations[$personalizationName] : null;

                $contents = [];
                $contentsTotal = 0.0;
                $picked = $products->random(min($boxSize->capacity, random_int(2, 4)));

                foreach ($picked as $product) {
                    $quantity = random_int(1, 2);
                    $contents[] = [
                        'name' => $product->name,
                        'quantity' => $quantity,
                        'unit_price' => $product->current_price,
                    ];
                    $contentsTotal += $product->current_price * $quantity;
                }

                $extrasTotal = (float) $boxSize->base_price
                    + (float) \App\Models\BoxStyle::find($boxStyleId)->price_adjustment
                    + (float) (PersonalizationOption::find($personalizationId)?->price ?? 0);

                $unitPrice = $extrasTotal + $contentsTotal;

                $order->items()->create([
                    'item_type' => CartItem::TYPE_GIFT_BOX,
                    'product_id' => null,
                    'item_name' => $boxSize->name.' Gift Box',
                    'item_image' => \App\Models\BoxStyle::find($boxStyleId)->image,
                    'quantity' => 1,
                    'unit_price' => $unitPrice,
                    'line_total' => $unitPrice,
                    'configuration' => [
                        'box_size' => $boxSize->name,
                        'box_style' => $boxStyleName,
                        'personalization' => $personalizationName,
                        'personalization_text' => $personalizationName ? $messages[$index % count($messages)] : null,
                        'recipient_name' => $personalizationName ? explode(' ', $customer->name)[0] : null,
                        'contents' => $contents,
                    ],
                ]);

                $subtotal += $unitPrice;
            }

            $shippingFee = $subtotal >= config('crafted.shipping.free_threshold')
                ? 0.0
                : (float) config('crafted.shipping.flat_fee');

            $order->update([
                'subtotal' => $subtotal,
                'shipping_fee' => $shippingFee,
                'total' => $subtotal + $shippingFee,
            ]);

            $this->seedHistory($order, $plan['status'], $admin, $placedAt);
        }
    }

    private function seedHistory(Order $order, string $status, ?User $admin, $placedAt): void
    {
        $flow = [Order::STATUS_PENDING, Order::STATUS_CRAFTING, Order::STATUS_PACKED, Order::STATUS_SHIPPED, Order::STATUS_DELIVERED];
        $targetIndex = array_search($status, $flow, true);

        $notes = [
            Order::STATUS_PENDING => 'Order received and payment confirmed.',
            Order::STATUS_CRAFTING => 'Our makers have started preparing your items.',
            Order::STATUS_PACKED => 'Everything is packed with tissue paper and your message card.',
            Order::STATUS_SHIPPED => 'Handed over to our delivery partner.',
            Order::STATUS_DELIVERED => 'Delivered. Thank you for supporting local makers!',
        ];

        $order->statusHistories()->create([
            'from_status' => null,
            'to_status' => Order::STATUS_PENDING,
            'note' => $notes[Order::STATUS_PENDING],
            'changed_by' => $admin?->id,
            'created_at' => $placedAt,
            'updated_at' => $placedAt,
        ]);

        if ($status === Order::STATUS_CANCELLED) {
            $order->statusHistories()->create([
                'from_status' => Order::STATUS_PENDING,
                'to_status' => Order::STATUS_CANCELLED,
                'note' => 'Cancelled at the customer request.',
                'changed_by' => $admin?->id,
                'created_at' => $placedAt->copy()->addHours(3),
                'updated_at' => $placedAt->copy()->addHours(3),
            ]);

            return;
        }

        if ($targetIndex === false || $targetIndex === 0) {
            return;
        }

        for ($step = 1; $step <= $targetIndex; $step++) {
            $stepTime = $placedAt->copy()->addDays($step * 2)->addHours(random_int(0, 8));

            $order->statusHistories()->create([
                'from_status' => $flow[$step - 1],
                'to_status' => $flow[$step],
                'note' => $notes[$flow[$step]],
                'changed_by' => $admin?->id,
                'created_at' => $stepTime,
                'updated_at' => $stepTime,
            ]);
        }
    }
}
