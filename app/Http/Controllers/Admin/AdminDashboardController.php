<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Contact;
use App\Models\Destination;
use App\Models\Review;

use App\Models\Schedule;
use App\Models\User;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::where('role', 'user')->count(),
            'total_destinations' => Destination::count(),
            'total_bookings' => Booking::count(),
            'total_revenue' => Booking::whereIn('status', ['paid', 'completed'])->sum('total_price'),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'pending_reviews' => Review::where('is_approved', false)->count(),

            'unread_contacts' => Contact::where('is_read', false)->count(),
            'active_schedules' => Schedule::where('status', 'open')->where('departure_date', '>=', now())->count(),
        ];

        $recentBookings = Booking::with(['user', 'schedule.destination'])
            ->latest()
            ->take(5)
            ->get();

        $recentContacts = Contact::latest()->take(5)->get();

        $months = collect(range(5, 0))->map(function (int $monthsAgo) {
            return now()->subMonths($monthsAgo)->startOfMonth();
        });

        $bookingTrend = $months->map(function (Carbon $month) {
            $nextMonth = $month->copy()->addMonth();

            return [
                'label' => $month->format('M'),
                'bookings' => Booking::where('created_at', '>=', $month)
                    ->where('created_at', '<', $nextMonth)
                    ->count(),
                'revenue' => Booking::whereIn('status', ['paid', 'completed'])
                    ->where('created_at', '>=', $month)
                    ->where('created_at', '<', $nextMonth)
                    ->sum('total_price'),
            ];
        })->values();

        $bookingMax = max($bookingTrend->max('bookings'), 1);
        $bookingPoints = $bookingTrend->map(function (array $item, int $index) use ($bookingMax) {
            $x = 30 + ($index * 50.4);
            $y = 142 - (($item['bookings'] / $bookingMax) * 112);

            return round($x, 2) . ',' . round($y, 2);
        })->implode(' ');

        $bookingStatuses = collect([
            ['label' => 'Pending', 'status' => 'pending', 'color' => '#f59e0b'],
            ['label' => 'Dibayar', 'status' => 'paid', 'color' => '#10b981'],
            ['label' => 'Dikonfirmasi', 'status' => 'confirmed', 'color' => '#3b82f6'],
            ['label' => 'Selesai', 'status' => 'completed', 'color' => '#8b5cf6'],
        ])->map(function (array $item) {
            $item['count'] = Booking::where('status', $item['status'])->count();

            return $item;
        });

        return view('admin.dashboard', compact(
            'stats',
            'recentBookings',
            'recentContacts',
            'bookingTrend',
            'bookingPoints',
            'bookingMax',
            'bookingStatuses'
        ));
    }
}
