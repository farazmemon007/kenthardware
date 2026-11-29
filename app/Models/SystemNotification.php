<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'message',
        'type',
        'source_id',
        'source_type',
        'action_url',
        'is_read',
        'read_at',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    /**
     * Relationship to User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Mark notification as read
     */
    public function markAsRead(): void
    {
        $this->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
    }

    /**
     * Get unread count for a user
     */
    public static function getUnreadCount(int $userId): int
    {
        return self::where('user_id', $userId)
            ->where('is_read', false)
            ->count();
    }

    /**
     * Get recent notifications for a user
     */
    public static function getRecent(int $userId, int $limit = 10)
    {
        return self::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Create notification for multiple users
     */
    public static function createForUsers(array $userIds, array $data): void
    {
        foreach ($userIds as $userId) {
            self::create(array_merge($data, ['user_id' => $userId]));
        }
    }

    /**
     * Create sale return notification for super admins
     */
    public static function createSaleReturnNotification($saleReturn, $sale): void
    {
        // Get all users
        $targetUsers = \App\Models\User::pluck('id')->toArray();

        if (empty($targetUsers)) {
            return;
        }

        $customer = \App\Models\Customer::find($saleReturn->customer_id ?? $saleReturn->customer);
        $customerName = $customer ? ($customer->customer_name ?? $customer->name ?? 'Unknown Customer') : 'Unknown Customer';
        
        $data = [
            'title' => '🔄 New Sale Return Request',
            'message' => "Sale Return #{$saleReturn->id} created for Invoice #{$sale->invoice_no} by {$customerName}. Amount: PKR " . number_format($saleReturn->total_net ?? $saleReturn->net_amount ?? 0, 2),
            'type' => 'sale_return',
            'source_id' => $saleReturn->id,
            'source_type' => 'App\Models\SaleReturn',
            'action_url' => route('sale.return.view', $saleReturn->id),
            'is_read' => false,
        ];

        self::createForUsers($targetUsers, $data);
    }

    /**
     * Create stock alert notification for admin / inventory users
     */
    public static function createStockAlertNotification($product, $currentStock): void
    {
        $targetUsers = \App\Models\User::where('usertype', 'admin')->pluck('id')->toArray();
        if (empty($targetUsers)) {
            $targetUsers = \App\Models\User::pluck('id')->toArray();
        }

        if (empty($targetUsers)) {
            return;
        }

        $formattedQty = rtrim(rtrim(number_format((float) $currentStock, 4, '.', ''), '0'), '.') ?: '0';
        $threshold = ($product->alert_quantity > 0)
            ? "{$product->alert_quantity} units"
            : "{$product->alert_carton_quantity} cartons";
        $message = "Product '{$product->item_name}' (SKU: {$product->item_code}) is low on stock. Current quantity: {$formattedQty}, Alert threshold: {$threshold}.";

        $existingUnread = self::whereIn('user_id', $targetUsers)
            ->where('source_type', 'App\Models\Product')
            ->where('source_id', $product->id)
            ->where('is_read', false)
            ->get();

        if ($existingUnread->isNotEmpty()) {
            foreach ($existingUnread as $notif) {
                if ($notif->message !== $message) {
                    $notif->update(['message' => $message]);
                }
            }
            return;
        }

        $data = [
            'title' => '⚠️ Stock Alert: Low Stock',
            'message' => $message,
            'type' => 'critical',
            'source_id' => $product->id,
            'source_type' => 'App\Models\Product',
            'action_url' => '/product',
            'is_read' => false,
        ];

        self::createForUsers($targetUsers, $data);
    }
}
