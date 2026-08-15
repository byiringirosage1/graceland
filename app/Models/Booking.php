<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

class Booking extends Model
{
    protected string $table = 'bookings';
    protected array $fillable = [
        'uuid', 'booking_number', 'user_id', 'package_id', 'availability_id',
        'guest_first_name', 'guest_last_name', 'guest_email', 'guest_phone',
        'travel_date', 'end_date', 'adults', 'children', 'infants', 'special_requests',
        'subtotal', 'discount_amount', 'tax_amount', 'extras_amount', 'total_amount',
        'currency', 'coupon_id', 'status', 'payment_status', 'source',
        'assigned_guide_id', 'notes', 'confirmed_at',
    ];

    public function findByNumber(string $number): ?array
    {
        return $this->findBy('booking_number', $number);
    }

    public function withDetails(int $id): ?array
    {
        return $this->rawOne(
            "SELECT b.*, p.title as package_title, p.slug as package_slug, p.hero_image as package_image,
                    p.duration_days, d.name as destination_name
             FROM bookings b
             JOIN packages p ON p.id = b.package_id
             LEFT JOIN destinations d ON d.id = p.destination_id
             WHERE b.id = ?",
            [$id]
        );
    }

    public function forUser(int $userId, int $page = 1): array
    {
        $where = 'user_id = ?';
        return $this->paginate($page, 10, $where, [$userId], 'created_at DESC');
    }

    public function recent(int $limit = 10): array
    {
        return $this->raw(
            "SELECT b.*, p.title as package_title, u.first_name, u.last_name
             FROM bookings b
             JOIN packages p ON p.id = b.package_id
             LEFT JOIN users u ON u.id = b.user_id
             ORDER BY b.created_at DESC LIMIT ?",
            [$limit]
        );
    }

    public function stats(): array
    {
        $row = $this->rawOne(
            "SELECT
                COUNT(*) as total,
                SUM(CASE WHEN status = 'confirmed' OR status = 'paid' THEN 1 ELSE 0 END) as confirmed,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled,
                SUM(CASE WHEN payment_status = 'paid' THEN total_amount ELSE 0 END) as revenue,
                SUM(CASE WHEN DATE(created_at) = CURDATE() THEN 1 ELSE 0 END) as today
             FROM bookings"
        );
        return $row ?? [];
    }

    public function createBooking(array $data): int
    {
        $data['uuid'] = uuid();
        $data['booking_number'] = booking_number();
        $data['status'] = $data['status'] ?? 'pending';
        $data['payment_status'] = $data['payment_status'] ?? 'unpaid';
        return $this->create($data);
    }
}
