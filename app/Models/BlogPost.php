<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

class BlogPost extends Model
{
    protected string $table = 'blog_posts';
    protected bool $softDeletes = true;
    protected array $fillable = [
        'uuid', 'author_id', 'category_id', 'title', 'slug', 'excerpt', 'content',
        'featured_image', 'meta_title', 'meta_description', 'meta_keywords',
        'status', 'is_featured', 'published_at',
    ];

    public function published(int $page = 1, ?int $categoryId = null): array
    {
        $where = "status = 'published'";
        $params = [];
        if ($categoryId) {
            $where .= ' AND category_id = ?';
            $params[] = $categoryId;
        }
        return $this->paginate($page, 9, $where, $params, 'published_at DESC');
    }

    public function findBySlug(string $slug): ?array
    {
        return $this->rawOne(
            "SELECT bp.*, u.first_name, u.last_name, c.name as category_name, c.slug as category_slug
             FROM blog_posts bp
             JOIN users u ON u.id = bp.author_id
             LEFT JOIN categories c ON c.id = bp.category_id
             WHERE bp.slug = ? AND bp.status = 'published' AND bp.deleted_at IS NULL",
            [$slug]
        );
    }

    public function featured(int $limit = 3): array
    {
        return $this->raw(
            "SELECT * FROM blog_posts WHERE is_featured = 1 AND status = 'published' AND deleted_at IS NULL
             ORDER BY published_at DESC LIMIT ?",
            [$limit]
        );
    }

    public function latest(int $limit = 3): array
    {
        return $this->raw(
            "SELECT bp.*, c.name as category_name FROM blog_posts bp
             LEFT JOIN categories c ON c.id = bp.category_id
             WHERE bp.status = 'published' AND bp.deleted_at IS NULL
             ORDER BY bp.published_at DESC LIMIT ?",
            [$limit]
        );
    }
}
