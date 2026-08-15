<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

class Accommodation extends Model
{
    protected string $table = 'accommodations';
    protected bool $softDeletes = true;
    protected array $fillable = [
        'uuid', 'destination_id', 'name', 'slug', 'type', 'star_rating',
        'short_description', 'description', 'amenities', 'address', 'latitude',
        'longitude', 'price_from', 'currency', 'hero_image', 'thumbnail',
        'check_in_time', 'check_out_time', 'is_featured', 'is_active',
    ];

    public function findBySlug(string $slug): ?array
    {
        return $this->rawOne(
            "SELECT a.*, d.name as destination_name, d.slug as destination_slug
             FROM accommodations a
             LEFT JOIN destinations d ON d.id = a.destination_id
             WHERE a.slug = ? AND a.is_active = 1 AND a.deleted_at IS NULL",
            [$slug]
        );
    }

    public function featured(int $limit = 6): array
    {
        return $this->raw(
            "SELECT a.*, d.name as destination_name FROM accommodations a
             LEFT JOIN destinations d ON d.id = a.destination_id
             WHERE a.is_featured = 1 AND a.is_active = 1 AND a.deleted_at IS NULL
             ORDER BY a.star_rating DESC LIMIT ?",
            [$limit]
        );
    }

    public function gallery(int $id): array
    {
        return $this->raw(
            "SELECT * FROM accommodation_gallery WHERE accommodation_id = ? ORDER BY sort_order",
            [$id]
        );
    }

    public function search(array $filters, int $page = 1): array
    {
        $where = ['is_active = 1', 'deleted_at IS NULL'];
        $params = [];
        if (!empty($filters['type'])) {
            $where[] = 'type = ?';
            $params[] = $filters['type'];
        }
        if (!empty($filters['destination'])) {
            $where[] = 'destination_id = ?';
            $params[] = $filters['destination'];
        }
        if (!empty($filters['q'])) {
            $where[] = '(name LIKE ? OR short_description LIKE ?)';
            $params[] = '%' . $filters['q'] . '%';
            $params[] = '%' . $filters['q'] . '%';
        }
        return $this->paginate($page, 12, implode(' AND ', $where), $params, 'star_rating DESC');
    }
}
