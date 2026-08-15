<?php

declare(strict_types=1);

namespace App\Controllers;

use Core\Controller;
use Core\Request;
use Core\Response;
use Core\Session;
use App\Models\Package;
use App\Models\Booking;
use App\Services\BookingService;
use App\Services\MailService;

class BookingController extends Controller
{
    public function start(Request $request, string $slug): Response
    {
        $package = (new Package())->findBySlug($slug);
        if (!$package) {
            return Response::view('errors/404', ['title' => 'Not Found'], 404);
        }

        $model = new Package();
        return $this->view('booking/wizard', [
            'title' => 'Book ' . $package['title'] . ' | Graceland Tourism',
            'solidNav' => true,
            'package' => $package,
            'availability' => $model->availability((int) $package['id']),
            'extras' => $model->extras((int) $package['id']),
            'displayPrice' => $model->getPrice($package),
            'step' => 1,
        ]);
    }

    public function calculate(Request $request): Response
    {
        $package = (new Package())->find((int) $request->input('package_id'));
        if (!$package) {
            return $this->json(['success' => false, 'message' => 'Package not found'], 404);
        }

        $extrasInput = $request->input('extras', []);
        $extras = [];
        if (is_array($extrasInput)) {
            $allExtras = (new Package())->extras((int) $package['id']);
            foreach ($allExtras as $ex) {
                $key = (string) $ex['id'];
                if (!empty($extrasInput[$key])) {
                    $extras[] = [
                        'id' => $ex['id'],
                        'name' => $ex['name'],
                        'price' => (float) $ex['price'],
                        'quantity' => (int) ($ex['price_type'] === 'per_booking' ? 1 : max(1, (int) ($request->input('adults', 1)))),
                    ];
                }
            }
        }

        $calc = (new BookingService())->calculate(
            $package,
            (int) $request->input('adults', 1),
            (int) $request->input('children', 0),
            $extras,
            $request->input('coupon_code')
        );

        return $this->json(['success' => true, 'calculation' => $calc]);
    }

    public function store(Request $request): Response
    {
        $data = $this->validate($request, [
            'package_id' => 'required|integer',
            'travel_date' => 'required|date',
            'guest_first_name' => 'required|min:2|max:100',
            'guest_last_name' => 'required|min:2|max:100',
            'guest_email' => 'required|email',
            'guest_phone' => 'nullable|max:30',
            'adults' => 'required|integer|min:1',
            'children' => 'nullable|integer',
            'payment_method' => 'required|in:stripe,paypal,visa,mastercard,mtn_momo,airtel_money,bank_transfer,cash',
        ]);

        $package = (new Package())->find((int) $data['package_id']);
        if (!$package) {
            Session::flash('error', 'Package not found.');
            return $this->redirect(url('/packages'));
        }

        $extrasInput = $request->input('extras', []);
        $extras = [];
        if (is_array($extrasInput)) {
            foreach ((new Package())->extras((int) $package['id']) as $ex) {
                if (!empty($extrasInput[(string) $ex['id']])) {
                    $extras[] = [
                        'id' => $ex['id'],
                        'name' => $ex['name'],
                        'price' => (float) $ex['price'],
                        'quantity' => $ex['price_type'] === 'per_booking' ? 1 : (int) $data['adults'],
                    ];
                }
            }
        }

        $service = new BookingService();
        $result = $service->create([
            'user_id' => $this->userId(),
            'package_id' => (int) $package['id'],
            'availability_id' => $request->input('availability_id'),
            'guest_first_name' => $data['guest_first_name'],
            'guest_last_name' => $data['guest_last_name'],
            'guest_email' => $data['guest_email'],
            'guest_phone' => $data['guest_phone'] ?? null,
            'travel_date' => $data['travel_date'],
            'adults' => (int) $data['adults'],
            'children' => (int) ($data['children'] ?? 0),
            'infants' => (int) $request->input('infants', 0),
            'special_requests' => $request->input('special_requests'),
            'extras' => $extras,
            'coupon_code' => $request->input('coupon_code'),
        ]);

        $booking = $result['booking'];

        // Process payment (sandbox/demo mode completes immediately)
        $payment = $service->processPayment(
            (int) $booking['id'],
            $data['payment_method'],
            ['demo' => true, 'method' => $data['payment_method']]
        );

        (new MailService())->sendTemplate($data['guest_email'], 'booking-confirmation', [
            'booking_number' => $booking['booking_number'],
            'guest_name' => $data['guest_first_name'],
            'package_title' => $booking['package_title'] ?? $package['title'],
            'travel_date' => $data['travel_date'],
            'total_amount' => money($booking['total_amount'], $booking['currency']),
        ], $data['guest_first_name']);

        Session::set('last_booking', $booking['booking_number']);
        return $this->redirect(url('/booking/confirmation/' . $booking['booking_number']));
    }

    public function confirmation(Request $request, string $number): Response
    {
        $booking = (new Booking())->findByNumber($number);
        if (!$booking) {
            return Response::view('errors/404', ['title' => 'Booking Not Found'], 404);
        }
        $details = (new Booking())->withDetails((int) $booking['id']);

        return $this->view('booking/confirmation', [
            'title' => 'Booking Confirmed | Graceland Tourism',
            'solidNav' => true,
            'booking' => $details,
        ]);
    }
}
