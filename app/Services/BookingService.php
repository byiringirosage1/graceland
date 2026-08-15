<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Booking;
use App\Models\Invoice;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Coupon;
use Core\Database;

class BookingService
{
    private Booking $bookings;
    private Package $packages;
    private Payment $payments;
    private Invoice $invoices;

    public function __construct()
    {
        $this->bookings = new Booking();
        $this->packages = new Package();
        $this->payments = new Payment();
        $this->invoices = new Invoice();
    }

    public function calculate(array $package, int $adults, int $children = 0, array $extras = [], ?string $couponCode = null): array
    {
        $unitPrice = $this->packages->getPrice($package);
        $subtotal = ($adults * $unitPrice) + ($children * $unitPrice * 0.5);

        $extrasAmount = 0.0;
        $extrasLines = [];
        foreach ($extras as $extra) {
            $qty = (int) ($extra['quantity'] ?? 1);
            $price = (float) ($extra['price'] ?? 0);
            $line = $qty * $price;
            $extrasAmount += $line;
            $extrasLines[] = [
                'name' => $extra['name'],
                'quantity' => $qty,
                'unit_price' => $price,
                'total_price' => $line,
                'extra_id' => $extra['id'] ?? null,
            ];
        }

        $discount = 0.0;
        $couponId = null;
        if ($couponCode) {
            $couponModel = new Coupon();
            $coupon = $couponModel->findValid($couponCode);
            if ($coupon) {
                $couponId = (int) $coupon['id'];
                if ($coupon['type'] === 'percentage') {
                    $discount = $subtotal * ((float) $coupon['value'] / 100);
                    if ($coupon['max_discount']) {
                        $discount = min($discount, (float) $coupon['max_discount']);
                    }
                } else {
                    $discount = (float) $coupon['value'];
                }
            }
        }

        $taxable = max(0, $subtotal + $extrasAmount - $discount);
        $taxRate = 18.0; // Rwanda VAT
        $tax = round($taxable * ($taxRate / 100), 2);
        $total = round($taxable + $tax, 2);

        return [
            'subtotal' => round($subtotal, 2),
            'extras_amount' => round($extrasAmount, 2),
            'discount_amount' => round($discount, 2),
            'tax_amount' => $tax,
            'total_amount' => $total,
            'extras_lines' => $extrasLines,
            'coupon_id' => $couponId,
            'currency' => $package['currency'] ?? 'USD',
        ];
    }

    public function create(array $input): array
    {
        $package = $this->packages->find((int) $input['package_id']);
        if (!$package) {
            throw new \RuntimeException('Package not found');
        }

        $adults = max(1, (int) ($input['adults'] ?? 1));
        $children = max(0, (int) ($input['children'] ?? 0));
        $calc = $this->calculate(
            $package,
            $adults,
            $children,
            $input['extras'] ?? [],
            $input['coupon_code'] ?? null
        );

        $travelDate = $input['travel_date'];
        $endDate = date('Y-m-d', strtotime($travelDate . ' +' . ((int) $package['duration_days'] - 1) . ' days'));

        $db = Database::getInstance();
        $db->beginTransaction();

        try {
            $bookingId = $this->bookings->createBooking([
                'user_id' => $input['user_id'] ?? null,
                'package_id' => (int) $package['id'],
                'availability_id' => $input['availability_id'] ?? null,
                'guest_first_name' => $input['guest_first_name'],
                'guest_last_name' => $input['guest_last_name'],
                'guest_email' => $input['guest_email'],
                'guest_phone' => $input['guest_phone'] ?? null,
                'travel_date' => $travelDate,
                'end_date' => $endDate,
                'adults' => $adults,
                'children' => $children,
                'infants' => (int) ($input['infants'] ?? 0),
                'special_requests' => $input['special_requests'] ?? null,
                'subtotal' => $calc['subtotal'],
                'discount_amount' => $calc['discount_amount'],
                'tax_amount' => $calc['tax_amount'],
                'extras_amount' => $calc['extras_amount'],
                'total_amount' => $calc['total_amount'],
                'currency' => $calc['currency'],
                'coupon_id' => $calc['coupon_id'],
                'source' => $input['source'] ?? 'website',
            ]);

            foreach ($calc['extras_lines'] as $line) {
                $db->insert('booking_extras', [
                    'booking_id' => $bookingId,
                    'extra_id' => $line['extra_id'],
                    'name' => $line['name'],
                    'quantity' => $line['quantity'],
                    'unit_price' => $line['unit_price'],
                    'total_price' => $line['total_price'],
                ]);
            }

            $invoiceId = $this->invoices->create([
                'uuid' => uuid(),
                'invoice_number' => invoice_number(),
                'booking_id' => $bookingId,
                'user_id' => $input['user_id'] ?? null,
                'subtotal' => $calc['subtotal'] + $calc['extras_amount'],
                'tax_amount' => $calc['tax_amount'],
                'discount_amount' => $calc['discount_amount'],
                'total_amount' => $calc['total_amount'],
                'currency' => $calc['currency'],
                'status' => 'sent',
                'due_date' => date('Y-m-d', strtotime('+7 days')),
                'sent_at' => now(),
            ]);

            $db->commit();

            $booking = $this->bookings->withDetails($bookingId);
            return [
                'booking' => $booking,
                'invoice_id' => $invoiceId,
                'calculation' => $calc,
            ];
        } catch (\Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    public function processPayment(int $bookingId, string $method, array $gatewayData = []): array
    {
        $booking = $this->bookings->find($bookingId);
        if (!$booking) {
            throw new \RuntimeException('Booking not found');
        }

        $paymentId = $this->payments->create([
            'uuid' => uuid(),
            'booking_id' => $bookingId,
            'user_id' => $booking['user_id'],
            'transaction_id' => $gatewayData['transaction_id'] ?? ('TXN-' . strtoupper(bin2hex(random_bytes(6)))),
            'payment_method' => $method,
            'amount' => $booking['total_amount'],
            'currency' => $booking['currency'],
            'status' => 'completed',
            'gateway_response' => json_encode($gatewayData),
            'paid_at' => now(),
        ]);

        $this->bookings->update($bookingId, [
            'status' => 'paid',
            'payment_status' => 'paid',
            'confirmed_at' => now(),
        ]);

        Database::getInstance()->update(
            'invoices',
            ['status' => 'paid', 'paid_at' => now()],
            'booking_id = ?',
            [$bookingId]
        );

        return $this->payments->find($paymentId) ?? [];
    }
}
