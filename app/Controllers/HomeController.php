<?php

declare(strict_types=1);

namespace App\Controllers;

use Core\Controller;
use Core\Request;
use Core\Response;
use App\Models\Destination;
use App\Models\Package;
use App\Models\Testimonial;
use App\Models\SiteStatistic;
use App\Models\Partner;
use App\Models\BlogPost;
use App\Models\Subscriber;
use Core\Session;

class HomeController extends Controller
{
    public function index(Request $request): Response
    {
        $destinations = new Destination();
        $packages = new Package();
        $testimonials = new Testimonial();
        $stats = new SiteStatistic();
        $partners = new Partner();
        $blog = new BlogPost();

        return $this->view('home/index', [
            'title' => 'Graceland Tourism | Premium Rwanda Safaris & Tours',
            'metaDescription' => 'Experience Rwanda with Graceland Tourism – gorilla trekking, Big Five safaris, Lake Kivu, and luxury adventures.',
            'featuredDestinations' => $destinations->featured(5),
            'featuredPackages' => $packages->featured(6),
            'popularPackages' => $packages->popular(4),
            'testimonials' => $testimonials->featured(6),
            'statistics' => $stats->all('sort_order', 'ASC'),
            'partners' => $partners->where('is_active', 1),
            'latestPosts' => $blog->latest(3),
        ]);
    }

    public function newsletter(Request $request): Response
    {
        try {
            $data = $this->validate($request, [
                'email' => 'required|email|max:191',
                'name' => 'nullable|max:100',
            ]);
        } catch (\Core\ValidationException $e) {
            return $this->json(['success' => false, 'errors' => $e->errors()], 422);
        }

        $subs = new Subscriber();
        $existing = $subs->findBy('email', $data['email']);
        if ($existing) {
            return $this->json(['success' => true, 'message' => 'You are already subscribed.']);
        }

        $subs->create([
            'email' => $data['email'],
            'name' => $data['name'] ?? null,
            'status' => 'active',
            'token' => bin2hex(random_bytes(16)),
            'subscribed_at' => now(),
        ]);

        return $this->json(['success' => true, 'message' => 'Thank you for subscribing!']);
    }

    public function search(Request $request): Response
    {
        $q = trim((string) $request->query('q', ''));
        $packages = new Package();
        $destinations = new Destination();

        $packageResults = $q ? $packages->search(['q' => $q], 1, 8) : ['data' => [], 'total' => 0];
        $destResults = $q ? $destinations->search(['q' => $q], 1, 4) : ['data' => [], 'total' => 0];

        if ($request->isAjax()) {
            return $this->json([
                'success' => true,
                'packages' => $packageResults['data'],
                'destinations' => $destResults['data'],
                'total' => $packageResults['total'] + $destResults['total'],
            ]);
        }

        return $this->view('home/search', [
            'title' => 'Search Results' . ($q ? " for \"{$q}\"" : ''),
            'q' => $q,
            'packages' => $packageResults,
            'destinations' => $destResults,
        ]);
    }

    public function setTheme(Request $request): Response
    {
        $theme = $request->input('theme', 'light');
        Session::set('theme', in_array($theme, ['light', 'dark'], true) ? $theme : 'light');
        return $this->json(['success' => true, 'theme' => Session::get('theme')]);
    }

    public function setLocale(Request $request): Response
    {
        $locale = $request->input('locale', 'en');
        $allowed = config('app.available_locales', ['en']);
        if (in_array($locale, $allowed, true)) {
            Session::set('locale', $locale);
        }
        return $this->back();
    }
}
