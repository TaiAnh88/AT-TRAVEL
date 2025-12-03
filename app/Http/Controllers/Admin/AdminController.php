<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\clients\Tours;
use App\Models\clients\Booking;
use App\Models\clients\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Quản lý du lịch';
        return view('admin.master',compact('title'));

        $stats = [
            'total_tours' => Tours::count(),
            'total_bookings' => Booking::count(),
            'total_users' => User::where('role', 'user')->count(),
            //'total_destinations' => Destination::count(),
            'revenue' => Booking::where('status', 'completed')->sum('total_amount'),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
        ];

        $recentBookings = Booking::with(['user', 'tour'])
            ->latest()
            ->take(5)
            ->get();

        $popularTours = Tours::withCount('bookings')
            ->orderBy('bookings_count', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard.index', compact('stats', 'recentBookings', 'popularTours'));
    }

    public function reports()
    {
        // Thống kê doanh thu theo tháng
        $monthlyRevenue = Booking::where('status', 'completed')
            ->selectRaw('YEAR(created_at) year, MONTH(created_at) month, SUM(total_amount) as total')
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->take(12)
            ->get();

        return view('admin.reports.index', compact('monthlyRevenue'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
