<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

class Package extends Model
{
    protected string $table = 'packages';
    protected bool $softDeletes = true;
    protected array $fillable = [
        'uuid', 'destination_id', 'category_id', 'title', 'slug', 'short_description',
        'description', 'itinerary', 'accommodation', 'meals', 'transport', 'included',
        'excluded', 'cancellation_policy', 'price', 'discount_price', 'discount_percent',
        'currency', 'duration_days', 'duration_nights', 'difficulty', 'max_guests',
        'min_guests', 'min_age', 'hero_image', 'thumbnail', 'video_url', 'package_type',
        'safari_type', 'is_featured', 'is_popular', 'is_active', 'meta_title',
        'meta_description', 'meta_keywords',
    ];

    public function featured(int $limit = 6): array
    {
        return $this->raw(
            "SELECT p.*, d.name as destination_name FROM packages p
             LEFT JOIN destinations d ON d.id = p.destination_id
             WHERE p.is_featured = 1 AND p.is_active = 1 AND p.deleted_at IS NULL
             ORDER BY p.booking_count DESC LIMIT ?",
            [$limit]
        );
    }

    public function popular(int $limit = 6): array
    {
        return $this->raw(
            "SELECT p.*, d.name as destination_name FROM packages p
             LEFT JOIN destinations d ON d.id = p.destination_id
             WHERE p.is_popular = 1 AND p.is_active = 1 AND p.deleted_at IS NULL
             ORDER BY p.average_rating DESC LIMIT ?",
            [$limit]
        );
    }

    public function findBySlug(string $slug): ?array
    {
        return $this->rawOne(
            "SELECT p.*, d.name as destination_name, d.slug as destination_slug,
                    c.name as category_name
             FROM packages p
             LEFT JOIN destinations d ON d.id = p.destination_id
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.slug = ? AND p.is_active = 1 AND p.deleted_at IS NULL",
            [$slug]
        );
    }

    public function gallery(int $packageId): array
    {
        return $this->raw(
            "SELECT * FROM package_gallery WHERE package_id = ? ORDER BY sort_order ASC",
            [$packageId]
        );
    }

    public function availability(int $packageId): array
    {
        return $this->raw(
            "SELECT * FROM package_availability
             WHERE package_id = ? AND start_date >= CURDATE() AND status IN ('available','limited')
             ORDER BY start_date ASC",
            [$packageId]
        );
    }

    public function extras(int $packageId): array
    {
        return $this->raw(
            "SELECT * FROM package_extras
             WHERE (package_id = ? OR package_id IS NULL) AND is_active = 1",
            [$packageId]
        );
    }

    public function reviews(int $packageId, int $limit = 10): array
    {
        return $this->raw(
            "SELECT r.*, u.first_name, u.last_name, u.avatar
             FROM reviews r
             LEFT JOIN users u ON u.id = r.user_id
             WHERE r.package_id = ? AND r.is_approved = 1
             ORDER BY r.created_at DESC LIMIT ?",
            [$packageId, $limit]
        );
    }

    public function incrementViews(int $id): void
    {
        $this->query("UPDATE packages SET view_count = view_count + 1 WHERE id = ?", [$id]);
    }

    public function getPrice(array $package): float
    {
        return (float) ($package['discount_price'] ?? $package['price']);
    }

    public function search(array $filters, int $page = 1, int $perPage = 12): array
    {
        $where = ['p.is_active = 1', 'p.deleted_at IS NULL'];
        $params = [];

        if (!empty($filters['q'])) {
            $where[] = '(p.title LIKE ? OR p.short_description LIKE ?)';
            $params[] = '%' . $filters['q'] . '%';
            $params[] = '%' . $filters['q'] . '%';
        }
        if (!empty($filters['destination'])) {
            $where[] = 'p.destination_id = ?';
            $params[] = $filters['destination'];
        }
        if (!empty($filters['type'])) {
            $where[] = 'p.package_type = ?';
            $params[] = $filters['type'];
        }
        if (!empty($filters['safari_type'])) {
            $where[] = 'p.safari_type = ?';
            $params[] = $filters['safari_type'];
        }
        if (!empty($filters['min_price'])) {
            $where[] = 'COALESCE(p.discount_price, p.price) >= ?';
            $params[] = $filters['min_price'];
        }
        if (!empty($filters['max_price'])) {
            $where[] = 'COALESCE(p.discount_price, p.price) <= ?';
            $params[] = $filters['max_price'];
        }
        if (!empty($filters['duration'])) {
            $where[] = 'p.duration_days <= ?';
            $params[] = $filters['duration'];
        }
        if (!empty($filters['difficulty'])) {
            $where[] = 'p.difficulty = ?';
            $params[] = $filters['difficulty'];
        }
        if (!empty($filters['rating'])) {
            $where[] = 'p.average_rating >= ?';
            $params[] = $filters['rating'];
        }

        $whereStr = implode(' AND ', $where);
        $orderBy = match ($filters['sort'] ?? 'featured') {
            'price_asc' => 'COALESCE(p.discount_price, p.price) ASC',
            'price_desc' => 'COALESCE(p.discount_price, p.price) DESC',
            'rating' => 'p.average_rating DESC',
            'duration' => 'p.duration_days ASC',
            default => 'p.is_featured DESC, p.created_at DESC',
        };

        $count = (int) ($this->rawOne(
            "SELECT COUNT(*) as total FROM packages p WHERE {$whereStr}",
            $params
        )['total'] ?? 0);

        $page = max(1, $page);
        $offset = ($page - 1) * $perPage;
        $items = $this->raw(
            "SELECT p.*, d.name as destination_name FROM packages p
             LEFT JOIN destinations d ON d.id = p.destination_id
             WHERE {$whereStr} ORDER BY {$orderBy} LIMIT {$perPage} OFFSET {$offset}",
            $params
        );

        return [
            'data' => $items,
            'total' => $count,
            'per_page' => $perPage,
            'current_page' => $page,
            'last_page' => (int) ceil($count / $perPage) ?: 1,
        ];
    }

    public function byType(string $type, int $page = 1): array
    {
        return $this->search(['type' => $type], $page);
    }

    public function related(int $packageId, ?int $destinationId, int $limit = 3): array
    {
        return $this->raw(
            "SELECT p.*, d.name as destination_name FROM packages p
             LEFT JOIN destinations d ON d.id = p.destination_id
             WHERE p.id != ? AND p.is_active = 1 AND p.deleted_at IS NULL
             AND (p.destination_id = ? OR p.is_featured = 1)
             ORDER BY p.average_rating DESC LIMIT ?",
            [$packageId, $destinationId, $limit]
        );
    }
}
