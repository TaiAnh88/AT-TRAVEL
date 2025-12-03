<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\admin\Booking;

class AdminBookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bookings = Booking::with('tour')->orderByDesc('bookingid')->paginate(10);
        return view('admin.bookings.index', compact('bookings'));
    }

    // Xem chi tiết đơn
    public function show($id)
    {
        $booking = Booking::with('tour')->findOrFail($id);
        return view('admin.bookings.show', compact('booking'));
    }

    // Cập nhật trạng thái đơn
    public function update(Request $request, $id)
    {
        // Danh sách trạng thái hợp lệ bằng tiếng Việt
        $validStatuses = ['Chờ xác nhận', 'Đã xác nhận', 'Đã hủy', 'Hoàn thành'];

        $request->validate([
            'bookingStatus' => 'required|in:' . implode(',', $validStatuses)
        ]);
        $booking = Booking::findOrFail($id);
        $oldStatus = $booking->bookingStatus;
        $newStatus = $request->bookingStatus;
        // Cập nhật trạng thái
        $booking->update([
            'bookingStatus' => $newStatus
        ]);

        // Nếu admin vừa xác nhận tour
        if ($oldStatus != 'Đã xác nhận' && $newStatus == 'Đã xác nhận') {
            \App\Models\admin\Notification::create([
                'title' => 'Tour đã được xác nhận',
                'message' => 'Đơn đặt tour #' . $booking->bookingid . ' của bạn đã được xác nhận.',
                'booking_id' => $booking->bookingid,
                'user_id'     => $booking->userid ?? null,
                'is_read' => false
            ]);
        }

        return redirect()
            ->route('admin.bookings.index')
            ->with('success', 'Cập nhật trạng thái thành công!');
        //$booking->update([
            //'bookingStatus' => $request->bookingStatus
        //]);
        //return redirect()->route('admin.bookings.index')->with('success', 'Cập nhật trạng thái thành công!');
    }

    // Xóa đơn
    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->delete();
        return redirect()->route('admin.bookings.index')->with('success', 'Đã xóa đơn đặt tour.');
    }
    public function create()
    {
        //
    }

    


}
