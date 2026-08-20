<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class LowStockAlertNotification extends Notification
{
    use Queueable;

    public function __construct(public Product $product) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'product_id' => $this->product->id,
            'product_name' => $this->product->name,
            'current_stock' => $this->product->stock_quantity,
            'low_stock_threshold' => $this->product->low_stock_threshold,
            'message' => "Low stock warning: Product '{$this->product->name}' has only {$this->product->stock_quantity} items remaining (threshold: {$this->product->low_stock_threshold}).",
        ];
    }
}
