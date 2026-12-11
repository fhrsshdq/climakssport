<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class UserNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'customer_id',
        'category',
        'title',
        'message',
        'url',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Buat notifikasi untuk customer tertentu dengan menautkan customer_id dan user_id (via email match).
     */
    public static function notifyCustomer(?Customer $customer, array $data): ?self
    {
        if (!$customer) {
            return null;
        }

        $matchedUserId = null;
        if (!empty($customer->email)) {
            $matchedUserId = User::where('email', $customer->email)->value('id');
        }
        if (!$matchedUserId && Auth::guard('web')->check() && Auth::guard('web')->user()?->email === $customer->email) {
            $matchedUserId = Auth::guard('web')->id();
        }

        return self::create([
            'user_id'     => $matchedUserId,
            'customer_id' => $customer->id,
            'category'    => $data['category'] ?? 'general',
            'title'       => $data['title'] ?? 'Notifikasi Climax Sport',
            'message'     => $data['message'] ?? '',
            'url'         => $data['url'] ?? null,
            'is_read'     => false,
        ]);
    }

    /**
     * Query notifikasi milik customer yang sedang login (mencocokkan customer_id maupun user_id).
     */
    public static function queryForCustomer(?Customer $customer): Builder
    {
        if (!$customer) {
            return self::query()->whereRaw('1 = 0');
        }

        $matchedUserId = !empty($customer->email)
            ? User::where('email', $customer->email)->value('id')
            : null;

        return self::query()->where(function (Builder $q) use ($customer, $matchedUserId) {
            $q->where('customer_id', $customer->id);
            if ($matchedUserId) {
                $q->orWhere('user_id', $matchedUserId);
            }
        });
    }
}
