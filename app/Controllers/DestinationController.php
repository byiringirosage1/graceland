<?php

declare(strict_types=1);

namespace App\Controllers;

use Core\Controller;
use Core\Request;
use Core\Response;
use App\Models\Destination;

class DestinationController extends Controller
{
    public function index(Request $request): Response
    {
        $model = new Destination();
        $page = (int) $request->query('page', 1);
        $results = $model->search([
            'q' => $request->query('q'),
            'country' => $request->query('country'),
        ], $page);

        return $this->view('destinations/index', [
            'title' => 'Destinations | Graceland Tourism',
            'metaDescription' => 'Explore Rwanda\'s finest destinations – Volcanoes National Park, Akagera, Nyungwe Forest, Lake Kivu, and Kigali.',
            'destinations' => $results,
            'filters' => $request->only(['q', 'country']),
        ]);
    }

    public function show(Request $request, string $slug): Response
    {
        $model = new Destination();
        $destination = $model->findBySlug($slug);
        if (!$destination) {
            return Response::view('errors/404', ['title' => 'Destination Not Found'], 404);
        }

        $model->incrementViews((int) $destination['id']);
        $activities = json_decode($destination['activities'] ?? '[]', true) ?: [];

        return $this->view('destinations/show', [
            'title' => ($destination['meta_title'] ?: $destination['name']) . ' | Graceland Tourism',
            'metaDescription' => $destination['meta_description'] ?: $destination['short_description'],
            'destination' => $destination,
            'gallery' => $model->gallery((int) $destination['id']),
            'faqs' => $model->faqs((int) $destination['id']),
            'packages' => $model->packages((int) $destination['id']),
            'hotels' => $model->hotels((int) $destination['id']),
            'activities' => $activities,
            'suggested' => $model->featured(4),
        ]);
    }
}
