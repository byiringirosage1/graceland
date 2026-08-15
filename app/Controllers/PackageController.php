<?php

declare(strict_types=1);

namespace App\Controllers;

use Core\Controller;
use Core\Request;
use Core\Response;
use App\Models\Package;
use App\Models\Destination;
use App\Models\Category;

class PackageController extends Controller
{
    public function index(Request $request): Response
    {
        $model = new Package();
        $page = (int) $request->query('page', 1);
        $filters = [
            'q' => $request->query('q'),
            'destination' => $request->query('destination'),
            'type' => $request->query('type'),
            'min_price' => $request->query('min_price'),
            'max_price' => $request->query('max_price'),
            'duration' => $request->query('duration'),
            'difficulty' => $request->query('difficulty'),
            'rating' => $request->query('rating'),
            'sort' => $request->query('sort', 'featured'),
        ];

        $results = $model->search($filters, $page);
        $destinations = (new Destination())->raw(
            "SELECT id, name FROM destinations WHERE is_active = 1 AND deleted_at IS NULL ORDER BY name"
        );

        if ($request->isAjax()) {
            return $this->json(['success' => true, 'data' => $results]);
        }

        return $this->view('packages/index', [
            'title' => 'Tour Packages | Graceland Tourism',
            'metaDescription' => 'Browse premium Rwanda tour packages – gorilla trekking, safaris, Lake Kivu, and cultural experiences.',
            'packages' => $results,
            'destinations' => $destinations,
            'filters' => $filters,
        ]);
    }

    public function show(Request $request, string $slug): Response
    {
        $model = new Package();
        $package = $model->findBySlug($slug);
        if (!$package) {
            return Response::view('errors/404', ['title' => 'Package Not Found'], 404);
        }

        $model->incrementViews((int) $package['id']);

        return $this->view('packages/show', [
            'title' => $package['title'] . ' | Graceland Tourism',
            'metaDescription' => $package['short_description'],
            'package' => $package,
            'gallery' => $model->gallery((int) $package['id']),
            'availability' => $model->availability((int) $package['id']),
            'extras' => $model->extras((int) $package['id']),
            'reviews' => $model->reviews((int) $package['id']),
            'related' => $model->related((int) $package['id'], $package['destination_id'] ? (int) $package['destination_id'] : null),
            'displayPrice' => $model->getPrice($package),
        ]);
    }

    public function safaris(Request $request): Response
    {
        $categories = (new Category())->byType('safari');
        $filters = [
            'type' => 'safari',
            'safari_type' => $request->query('category'),
            'sort' => $request->query('sort', 'featured'),
        ];
        $results = (new Package())->search($filters, (int) $request->query('page', 1));

        return $this->view('safaris/index', [
            'title' => 'Safaris & Adventures | Graceland Tourism',
            'metaDescription' => 'Luxury and budget safaris, gorilla trekking, chimpanzee trekking, hiking, and cultural tours in Rwanda.',
            'categories' => $categories,
            'packages' => $results,
            'activeCategory' => $request->query('category'),
        ]);
    }

    public function experiences(Request $request): Response
    {
        $categories = (new Category())->byType('experience');
        $filters = [
            'type' => 'experience',
            'safari_type' => $request->query('category'),
        ];
        $results = (new Package())->search($filters, (int) $request->query('page', 1));

        return $this->view('experiences/index', [
            'title' => 'Experiences | Graceland Tourism',
            'metaDescription' => 'Hot air balloon, Lake Kivu, canopy walk, coffee tours, and luxury experiences in Rwanda.',
            'categories' => $categories,
            'packages' => $results,
            'activeCategory' => $request->query('category'),
        ]);
    }
}
