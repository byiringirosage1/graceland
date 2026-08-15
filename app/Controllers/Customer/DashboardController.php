<?php

declare(strict_types=1);

namespace App\Controllers\Customer;

use Core\Controller;
use Core\Request;
use Core\Response;
use Core\Session;
use App\Models\Booking;
use App\Models\Notification;
use App\Models\Wishlist;
use App\Models\User;
use App\Models\Package;
use Core\Database;

class DashboardController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $this->requireAuth();
        $bookings = new Booking();
        $notifications = new Notification();

        $recent = $bookings->raw(
            "SELECT b.*, p.title as package_title, p.thumbnail FROM bookings b
             JOIN packages p ON p.id = b.package_id
             WHERE b.user_id = ? ORDER BY b.created_at DESC LIMIT 5",
            [$user['id']]
        );

        $stats = $bookings->rawOne(
            "SELECT COUNT(*) as total_bookings,
                    SUM(CASE WHEN status IN ('confirmed','paid','completed') THEN 1 ELSE 0 END) as upcoming,
                    SUM(CASE WHEN payment_status = 'paid' THEN total_amount ELSE 0 END) as spent
             FROM bookings WHERE user_id = ?",
            [$user['id']]
        );

        return $this->customerView('customer/dashboard', [
            'title' => 'My Dashboard',
            'user' => $user,
            'recentBookings' => $recent,
            'stats' => $stats ?? [],
            'notifications' => $notifications->forUser((int) $user['id'], 5),
            'unread' => $notifications->unreadCount((int) $user['id']),
            'fullUser' => (new User())->find((int) $user['id']),
        ]);
    }

    public function bookings(Request $request): Response
    {
        $user = $this->requireAuth();
        $result = (new Booking())->forUser((int) $user['id'], (int) $request->query('page', 1));

        // Enrich with package titles
        foreach ($result['data'] as &$b) {
            $details = (new Booking())->withDetails((int) $b['id']);
            if ($details) {
                $b = array_merge($b, [
                    'package_title' => $details['package_title'],
                    'package_slug' => $details['package_slug'],
                    'destination_name' => $details['destination_name'],
                ]);
            }
        }

        return $this->customerView('customer/bookings', [
            'title' => 'My Bookings',
            'bookings' => $result,
        ]);
    }

    public function bookingShow(Request $request, string $number): Response
    {
        $user = $this->requireAuth();
        $booking = (new Booking())->findByNumber($number);
        if (!$booking || (int) $booking['user_id'] !== (int) $user['id']) {
            return Response::view('errors/404', ['title' => 'Not Found'], 404);
        }
        return $this->customerView('customer/booking-show', [
            'title' => 'Booking ' . $number,
            'booking' => (new Booking())->withDetails((int) $booking['id']),
        ]);
    }

    public function profile(Request $request): Response
    {
        $user = $this->requireAuth();
        return $this->customerView('customer/profile', [
            'title' => 'My Profile',
            'profile' => (new User())->find((int) $user['id']),
        ]);
    }

    public function updateProfile(Request $request): Response
    {
        $user = $this->requireAuth();
        $data = $this->validate($request, [
            'first_name' => 'required|min:2|max:100',
            'last_name' => 'required|min:2|max:100',
            'phone' => 'nullable|max:30',
            'country' => 'nullable|max:100',
            'city' => 'nullable|max:100',
            'address' => 'nullable|max:500',
        ]);

        (new User())->update((int) $user['id'], $data);
        $fresh = (new User())->find((int) $user['id']);
        Session::set('user', (new User())->forSession($fresh));
        Session::flash('success', 'Profile updated successfully.');
        return $this->redirect(url('/dashboard/profile'));
    }

    public function wishlist(Request $request): Response
    {
        $user = $this->requireAuth();
        $items = Database::getInstance()->fetchAll(
            "SELECT w.*, p.title, p.slug, p.thumbnail, p.price, p.discount_price, p.average_rating
             FROM wishlists w
             JOIN packages p ON p.id = w.package_id
             WHERE w.user_id = ? ORDER BY w.created_at DESC",
            [$user['id']]
        );
        return $this->customerView('customer/wishlist', [
            'title' => 'My Wishlist',
            'items' => $items,
        ]);
    }

    public function toggleWishlist(Request $request): Response
    {
        $user = $this->requireAuth();
        $packageId = (int) $request->input('package_id');
        $db = Database::getInstance();
        $existing = $db->fetch(
            "SELECT id FROM wishlists WHERE user_id = ? AND package_id = ?",
            [$user['id'], $packageId]
        );
        if ($existing) {
            $db->delete('wishlists', 'id = ?', [$existing['id']]);
            return $this->json(['success' => true, 'added' => false]);
        }
        $db->insert('wishlists', [
            'user_id' => $user['id'],
            'package_id' => $packageId,
            'created_at' => now(),
        ]);
        return $this->json(['success' => true, 'added' => true]);
    }

    public function invoices(Request $request): Response
    {
        $user = $this->requireAuth();
        $invoices = Database::getInstance()->fetchAll(
            "SELECT i.*, b.booking_number, p.title as package_title
             FROM invoices i
             JOIN bookings b ON b.id = i.booking_id
             JOIN packages p ON p.id = b.package_id
             WHERE i.user_id = ? ORDER BY i.created_at DESC",
            [$user['id']]
        );
        return $this->customerView('customer/invoices', [
            'title' => 'My Invoices',
            'invoices' => $invoices,
        ]);
    }

    public function notifications(Request $request): Response
    {
        $user = $this->requireAuth();
        $model = new Notification();
        $items = $model->forUser((int) $user['id'], 50);
        Database::getInstance()->query(
            "UPDATE notifications SET is_read = 1, read_at = NOW() WHERE user_id = ? AND is_read = 0",
            [$user['id']]
        );
        return $this->customerView('customer/notifications', [
            'title' => 'Notifications',
            'notifications' => $items,
        ]);
    }
}
