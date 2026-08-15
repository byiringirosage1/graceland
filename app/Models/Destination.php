<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

class Destination extends Model
{
    protected string $table = 'destinations';
    protected bool $softDeletes = true;
    protected array $fillable = [
        'uuid', 'name', 'slug', 'country', 'region', 'short_description', 'description',
        'hero_image', 'thumbnail', 'video_url', 'latitude', 'longitude', 'climate',
        'best_season', 'weather_info', 'activities', 'meta_title', 'meta_description',
        'meta_keywords', 'og_image', 'is_featured', 'is_active', 'view_count', 'sort_order',
    ];

    public function featured(int $limit = 6): array
    {
        return $this->raw(
            "SELECT * FROM destinations WHERE is_featured = 1 AND is_active = 1 AND deleted_at IS NULL ORDER BY sort_order ASC LIMIT ?",
            [$limit]
        );
    }

    public function findBySlug(string $slug): ?array
    {
        return $this->rawOne(
            "SELECT * FROM destinations WHERE slug = ? AND is_active = 1 AND deleted_at IS NULL",
            [$slug]
        );
    }

    public function gallery(int $destinationId): array
    {
        return $this->raw(
            "SELECT * FROM destination_gallery WHERE destination_id = ? ORDER BY sort_order ASC",
            [$destinationId]
        );
    }

    public function faqs(int $destinationId): array
    {
        return $this->raw(
            "SELECT * FROM destination_faqs WHERE destination_id = ? ORDER BY sort_order ASC",
            [$destinationId]
        );
    }

    public function packages(int $destinationId): array
    {
        return $this->raw(
            "SELECT * FROM packages WHERE destination_id = ? AND is_active = 1 AND deleted_at IS NULL ORDER BY is_featured DESC, price ASC",
            [$destinationId]
        );
    }

    public function hotels(int $destinationId): array
    {
        return $this->raw(
            "SELECT * FROM accommodations WHERE destination_id = ? AND is_active = 1 AND deleted_at IS NULL ORDER BY star_rating DESC",
            [$destinationId]
        );
    }

    public function incrementViews(int $id): void
    {
        $this->query("UPDATE destinations SET view_count = view_count + 1 WHERE id = ?", [$id]);
    }

    public function search(array $filters, int $page = 1, int $perPage = 12): array
    {
        $where = ['is_active = 1', 'deleted_at IS NULL'];
        $params = [];

        if (!empty($filters['q'])) {
            $where[] = '(name LIKE ? OR short_description LIKE ?)';
            $params[] = '%' . $filters['q'] . '%';
            $params[] = '%' . $filters['q'] . '%';
        }
        if (!empty($filters['country'])) {
            $where[] = 'country = ?';
            $params[] = $filters['country'];
        }

        return $this->paginate($page, $perPage, implode(' AND ', $where), $params, 'sort_order ASC, name ASC');
    }
}
