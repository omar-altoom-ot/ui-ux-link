<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public const STATUSES = ['new', 'preparing', 'out_for_delivery', 'delivered', 'cancelled'];

    protected $fillable = [
        'user_id', 'order_number', 'status', 'payment_method', 'payment_status',
        'contact_email', 'phone', 'first_name', 'last_name', 'address', 'city',
        'postal_code', 'subtotal', 'tax_amount', 'delivery_fee', 'total', 'currency', 'notes',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'delivery_fee' => 'decimal:2',
        'total' => 'decimal:2',
        'created_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusLabel(): string
    {
        return ucwords(str_replace('_', ' ', $this->status));
    }

    public function paymentLabel(): string
    {
        return ucwords(str_replace('_', ' ', $this->payment_status));
    }

    public function paymentMethodLabel(): string
    {
        return $this->payment_method === 'cod' ? 'Cash on delivery' : 'Card';
    }

    public function canCancel(): bool
    {
        return $this->status === 'new' && $this->payment_method === 'cod';
    }

    /**
     * Human-friendly progression used by the customer and admin timelines.
     *
     * @return array<int, array{key: string, label: string, description: string}>
     */
    public function timeline(): array
    {
        $steps = [
            ['key' => 'new', 'label' => 'Order received', 'description' => 'We have your order and will confirm it shortly.'],
            ['key' => 'preparing', 'label' => 'Being prepared', 'description' => 'The store is picking and packing your items.'],
            ['key' => 'out_for_delivery', 'label' => 'On the way', 'description' => 'Your order has left the store.'],
            ['key' => 'delivered', 'label' => 'Delivered', 'description' => 'Your order has arrived. Enjoy!'],
        ];

        if ($this->status === 'cancelled') {
            $steps = [
                ['key' => 'new', 'label' => 'Order received', 'description' => 'We received your order.'],
                ['key' => 'cancelled', 'label' => 'Cancelled', 'description' => 'This order was cancelled and stock was restored.'],
            ];
        }

        $currentIndex = array_search($this->status, array_column($steps, 'key'), true);

        return array_map(function (array $step, int $index) use ($currentIndex) {
            $step['state'] = match (true) {
                $this->status === 'cancelled' && $step['key'] === 'cancelled' => 'current',
                $currentIndex === false => 'upcoming',
                $index < $currentIndex => 'done',
                $index === $currentIndex => 'current',
                default => 'upcoming',
            };

            return $step;
        }, $steps, array_keys($steps));
    }
}
