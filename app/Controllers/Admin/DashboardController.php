<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use Core\Controller;
use Core\Request;
use Core\Response;
use Core\Session;
use Core\Database;
use App\Models\Booking;
use App\Models\Package;
use App\Models\Destination;
use App\Models\User;
use App\Models\Message;
use App\Models\Setting;

class DashboardController extends Controller
{
    public function index(Request $request): Response
    {
        $bookingModel = new Booking();
        $stats = $bookingModel->stats();
        $db = Database::getInstance();

        $monthlyRevenue = $db->fetchAll(
            "SELECT DATE_FORMAT(created_at, '%Y-%m') as month, SUM(total_amount) as revenue, COUNT(*) as bookings
             FROM bookings WHERE payment_status = 'paid' AND created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
             GROUP BY month ORDER BY month ASC"
        );

        $topPackages = $db->fetchAll(
            "SELECT p.title, COUNT(b.id) as bookings, SUM(b.total_amount) as revenue
             FROM bookings b JOIN packages p ON p.id = b.package_id
             WHERE b.payment_status = 'paid'
             GROUP BY p.id ORDER BY bookings DESC LIMIT 5"
        );

        $topDestinations = $db->fetchAll(
            "SELECT d.name, COUNT(b.id) as bookings
             FROM bookings b
             JOIN packages p ON p.id = b.package_id
             JOIN destinations d ON d.id = p.destination_id
             GROUP BY d.id ORDER BY bookings DESC LIMIT 5"
        );

        $recentBookings = $bookingModel->recent(8);
        $recentMessages = $db->fetchAll("SELECT * FROM messages ORDER BY created_at DESC LIMIT 5");
        $customerCount = (new User())->count('role_id = 7');
        $packageCount = (new Package())->count('is_active = 1');
        $destinationCount = (new Destination())->count('is_active = 1');

        $visitors = $db->fetch("SELECT COUNT(*) as c FROM page_views WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)")['c'] ?? 0;
        $conversion = $visitors > 0 ? round(((int)($stats['total'] ?? 0) / (int)$visitors) * 100, 2) : 0;

        return $this->adminView('admin/dashboard', [
            'title' => 'Admin Dashboard',
            'stats' => $stats,
            'monthlyRevenue' => $monthlyRevenue,
            'topPackages' => $topPackages,
            'topDestinations' => $topDestinations,
            'recentBookings' => $recentBookings,
            'recentMessages' => $recentMessages,
            'customerCount' => $customerCount,
            'packageCount' => $packageCount,
            'destinationCount' => $destinationCount,
            'visitors' => $visitors,
            'conversion' => $conversion,
        ]);
    }

    public function bookings(Request $request): Response
    {
        $page = (int) $request->query('page', 1);
        $status = $request->query('status');
        $where = '1=1';
        $params = [];
        if ($status) {
            $where .= ' AND status = ?';
            $params[] = $status;
        }
        $result = (new Booking())->paginate($page, 20, $where, $params, 'created_at DESC');
        foreach ($result['data'] as &$b) {
            $d = (new Booking())->withDetails((int) $b['id']);
            if ($d) {
                $b['package_title'] = $d['package_title'];
            }
        }
        return $this->adminView('admin/bookings', [
            'title' => 'Bookings',
            'bookings' => $result,
            'status' => $status,
        ]);
    }

    public function updateBookingStatus(Request $request, string $id): Response
    {
        $status = $request->input('status');
        $allowed = ['pending', 'confirmed', 'paid', 'cancelled', 'completed', 'refunded'];
        if (!in_array($status, $allowed, true)) {
            return $this->json(['success' => false], 422);
        }
        (new Booking())->update((int) $id, ['status' => $status]);
        Session::flash('success', 'Booking status updated.');
        return $this->back();
    }

    public function packages(Request $request): Response
    {
        $result = (new Package())->paginate((int) $request->query('page', 1), 15, '1=1', [], 'created_at DESC');
        return $this->adminView('admin/packages', [
            'title' => 'Packages',
            'packages' => $result,
        ]);
    }

    public function destinations(Request $request): Response
    {
        $result = (new Destination())->paginate((int) $request->query('page', 1), 15, '1=1', [], 'sort_order ASC');
        return $this->adminView('admin/destinations', [
            'title' => 'Destinations',
            'destinations' => $result,
        ]);
    }

    public function customers(Request $request): Response
    {
        $result = (new User())->paginate((int) $request->query('page', 1), 20, 'role_id = 7', [], 'created_at DESC');
        return $this->adminView('admin/customers', [
            'title' => 'Customers',
            'customers' => $result,
        ]);
    }

    public function messages(Request $request): Response
    {
        $messages = Database::getInstance()->fetchAll("SELECT * FROM messages ORDER BY created_at DESC LIMIT 100");
        return $this->adminView('admin/messages', [
            'title' => 'Messages',
            'messages' => $messages,
        ]);
    }

    public function settings(Request $request): Response
    {
        $settings = new Setting();
        return $this->adminView('admin/settings', [
            'title' => 'Settings',
            'general' => $settings->getGroup('general'),
            'seo' => $settings->getGroup('seo'),
            'social' => $settings->getGroup('social'),
            'payment' => $settings->getGroup('payment'),
        ]);
    }

    public function saveSettings(Request $request): Response
    {
        $settings = new Setting();
        foreach ($request->all() as $key => $value) {
            if ($key === '_csrf_token' || $key === '_method') {
                continue;
            }
            $group = 'general';
            if (str_starts_with($key, 'seo_') || in_array($key, ['meta_title', 'meta_description'], true)) {
                $group = 'seo';
            } elseif (in_array($key, ['facebook', 'instagram', 'twitter', 'youtube'], true)) {
                $group = 'social';
            }
            $settings->set($key, $value, $group);
        }
        Session::flash('success', 'Settings saved.');
        return $this->redirect(url('/admin/settings'));
    }

    public function reviews(Request $request): Response
    {
        $reviews = Database::getInstance()->fetchAll(
            "SELECT r.*, p.title as package_title, u.first_name, u.last_name
             FROM reviews r
             LEFT JOIN packages p ON p.id = r.package_id
             LEFT JOIN users u ON u.id = r.user_id
             ORDER BY r.created_at DESC LIMIT 100"
        );
        return $this->adminView('admin/reviews', [
            'title' => 'Reviews',
            'reviews' => $reviews,
        ]);
    }

    public function approveReview(Request $request, string $id): Response
    {
        Database::getInstance()->update('reviews', ['is_approved' => 1], 'id = ?', [(int) $id]);
        Session::flash('success', 'Review approved.');
        return $this->back();
    }
}
