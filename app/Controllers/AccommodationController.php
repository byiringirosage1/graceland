<?php

declare(strict_types=1);

namespace App\Controllers;

use Core\Controller;
use Core\Request;
use Core\Response;
use App\Models\Accommodation;
use App\Models\Destination;

class AccommodationController extends Controller
{
    public function index(Request $request): Response
    {
        $model = new Accommodation();
        $filters = [
            'q' => $request->query('q'),
            'type' => $request->query('type'),
            'destination' => $request->query('destination'),
        ];
        $results = $model->search($filters, (int) $request->query('page', 1));
        $destinations = (new Destination())->raw(
            "SELECT id, name FROM destinations WHERE is_active = 1 AND deleted_at IS NULL ORDER BY name"
        );

        return $this->view('accommodation/index', [
            'title' => 'Accommodation | Graceland Tourism',
            'metaDescription' => 'Hotels, lodges, luxury resorts, camping and guesthouses across Rwanda.',
            'accommodations' => $results,
            'destinations' => $destinations,
            'filters' => $filters,
            'types' => ['hotel', 'lodge', 'camping', 'resort', 'guesthouse'],
        ]);
    }

    public function show(Request $request, string $slug): Response
    {
        $model = new Accommodation();
        $item = $model->findBySlug($slug);
        if (!$item) {
            return Response::view('errors/404', ['title' => 'Not Found'], 404);
        }

        $amenities = json_decode($item['amenities'] ?? '[]', true) ?: [];

        return $this->view('accommodation/show', [
            'title' => $item['name'] . ' | Graceland Tourism',
            'metaDescription' => $item['short_description'],
            'accommodation' => $item,
            'gallery' => $model->gallery((int) $item['id']),
            'amenities' => $amenities,
        ]);
    }
}
