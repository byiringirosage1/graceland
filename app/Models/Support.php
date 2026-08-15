<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

class Review extends Model
{
    protected string $table = 'reviews';
    protected array $fillable = [
        'user_id', 'package_id', 'destination_id', 'accommodation_id', 'booking_id',
        'rating', 'title', 'comment', 'images', 'is_verified', 'is_approved',
    ];
}

class Testimonial extends Model
{
    protected string $table = 'testimonials';
    protected array $fillable = [
        'name', 'title', 'country', 'avatar', 'content', 'rating',
        'package_name', 'is_featured', 'is_active', 'sort_order',
    ];

    public function featured(int $limit = 6): array
    {
        return $this->raw(
            "SELECT * FROM testimonials WHERE is_featured = 1 AND is_active = 1 ORDER BY sort_order ASC LIMIT ?",
            [$limit]
        );
    }
}

class Faq extends Model
{
    protected string $table = 'faqs';
    protected array $fillable = ['category', 'question', 'answer', 'is_active', 'sort_order'];

    public function active(?string $category = null): array
    {
        if ($category) {
            return $this->raw(
                "SELECT * FROM faqs WHERE is_active = 1 AND category = ? ORDER BY sort_order",
                [$category]
            );
        }
        return $this->raw("SELECT * FROM faqs WHERE is_active = 1 ORDER BY category, sort_order");
    }

    public function search(string $q): array
    {
        return $this->raw(
            "SELECT * FROM faqs WHERE is_active = 1 AND (question LIKE ? OR answer LIKE ?) ORDER BY sort_order",
            ['%' . $q . '%', '%' . $q . '%']
        );
    }

    public function categories(): array
    {
        return $this->raw("SELECT DISTINCT category FROM faqs WHERE is_active = 1 ORDER BY category");
    }
}

class Setting extends Model
{
    protected string $table = 'settings';
    protected bool $timestamps = false;
    protected array $fillable = ['group', 'key', 'value', 'type'];

    private static array $cache = [];

    public function get(string $key, mixed $default = null): mixed
    {
        if (isset(self::$cache[$key])) {
            return self::$cache[$key];
        }
        $row = $this->rawOne("SELECT `value` FROM settings WHERE `key` = ?", [$key]);
        self::$cache[$key] = $row['value'] ?? $default;
        return self::$cache[$key];
    }

    public function getGroup(string $group): array
    {
        $rows = $this->raw("SELECT `key`, `value` FROM settings WHERE `group` = ?", [$group]);
        $result = [];
        foreach ($rows as $row) {
            $result[$row['key']] = $row['value'];
        }
        return $result;
    }

    public function set(string $key, mixed $value, string $group = 'general'): void
    {
        $existing = $this->rawOne("SELECT id FROM settings WHERE `key` = ?", [$key]);
        if ($existing) {
            $this->db->update('settings', ['value' => $value], '`key` = ?', [$key]);
        } else {
            $this->create(['group' => $group, 'key' => $key, 'value' => $value]);
        }
        self::$cache[$key] = $value;
    }
}

class Subscriber extends Model
{
    protected string $table = 'subscribers';
    protected bool $timestamps = false;
    protected array $fillable = ['email', 'name', 'status', 'token', 'subscribed_at'];
}

class Payment extends Model
{
    protected string $table = 'payments';
    protected array $fillable = [
        'uuid', 'booking_id', 'user_id', 'transaction_id', 'payment_method',
        'amount', 'currency', 'status', 'gateway_response', 'paid_at', 'notes',
    ];
}

class Invoice extends Model
{
    protected string $table = 'invoices';
    protected array $fillable = [
        'uuid', 'invoice_number', 'booking_id', 'user_id', 'subtotal', 'tax_amount',
        'discount_amount', 'total_amount', 'currency', 'status', 'due_date', 'pdf_path',
        'sent_at', 'paid_at',
    ];
}

class Notification extends Model
{
    protected string $table = 'notifications';
    protected bool $timestamps = false;
    protected array $fillable = [
        'user_id', 'type', 'title', 'message', 'data', 'channel', 'is_read', 'read_at', 'created_at',
    ];

    public function forUser(int $userId, int $limit = 20): array
    {
        return $this->raw(
            "SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT ?",
            [$userId, $limit]
        );
    }

    public function unreadCount(int $userId): int
    {
        return $this->count('user_id = ? AND is_read = 0', [$userId]);
    }
}

class Wishlist extends Model
{
    protected string $table = 'wishlists';
    protected bool $timestamps = false;
    protected array $fillable = ['user_id', 'package_id', 'destination_id', 'accommodation_id', 'created_at'];
}

class Category extends Model
{
    protected string $table = 'categories';
    protected bool $timestamps = false;
    protected array $fillable = [
        'parent_id', 'type', 'name', 'slug', 'description', 'icon', 'image', 'is_active', 'sort_order',
    ];

    public function byType(string $type): array
    {
        return $this->raw(
            "SELECT * FROM categories WHERE type = ? AND is_active = 1 ORDER BY sort_order",
            [$type]
        );
    }
}

class GalleryItem extends Model
{
    protected string $table = 'gallery_items';
    protected bool $timestamps = false;
    protected array $fillable = [
        'album_id', 'type', 'file_path', 'thumbnail', 'title', 'caption',
        'alt_text', 'destination_id', 'is_featured', 'sort_order', 'created_at',
    ];

    public function filtered(?string $type = null, int $page = 1): array
    {
        $where = '1=1';
        $params = [];
        if ($type) {
            $where .= ' AND type = ?';
            $params[] = $type;
        }
        return $this->paginate($page, 24, $where, $params, 'sort_order ASC, id DESC');
    }
}

class TeamMember extends Model
{
    protected string $table = 'team_members';
    protected bool $timestamps = false;
}

class Partner extends Model
{
    protected string $table = 'partners';
    protected bool $timestamps = false;
}

class SiteStatistic extends Model
{
    protected string $table = 'site_statistics';
    protected bool $timestamps = false;
}

class Message extends Model
{
    protected string $table = 'messages';
    protected bool $timestamps = false;
    protected array $fillable = [
        'sender_id', 'receiver_id', 'name', 'email', 'phone', 'subject', 'body',
        'type', 'status', 'parent_id', 'created_at',
    ];
}

class Coupon extends Model
{
    protected string $table = 'coupons';
    protected bool $timestamps = false;
    protected array $fillable = [
        'code', 'type', 'value', 'min_amount', 'max_discount', 'usage_limit',
        'used_count', 'per_user_limit', 'starts_at', 'expires_at', 'is_active',
    ];

    public function findValid(string $code): ?array
    {
        return $this->rawOne(
            "SELECT * FROM coupons WHERE code = ? AND is_active = 1
             AND (starts_at IS NULL OR starts_at <= NOW())
             AND (expires_at IS NULL OR expires_at >= NOW())
             AND (usage_limit IS NULL OR used_count < usage_limit)",
            [strtoupper($code)]
        );
    }
}
