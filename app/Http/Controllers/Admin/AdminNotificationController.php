<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\admin\Notification;
use App\Models\clients\Booking;
use Illuminate\Http\Request;

class AdminNotificationController extends Controller
{
    // Hiển thị danh sách thông báo
    public function index()
    {
        $notifications = Notification::latest()->get();
        return view('admin.notifications.index', compact('notifications'));
    }

    // Đánh dấu đã đọc + chuyển sang booking chi tiết
    public function show($id)
    {
        $notification = Notification::findOrFail($id);
        $notification->update(['is_read' => true]);

        // Nếu thông báo không có booking_id hoặc = 0
        if (!$notification->booking_id || $notification->booking_id == 0) {
            return redirect()->route('admin.notifications.index')
                ->with('error', 'Thông báo này không liên kết với đơn đặt tour nào.');
        }

        //dd($notification->booking_id);

        //return redirect()->route('admin.bookings.show', ['id' => $notification->booking_id]);
        // Chuyển sang chi tiết booking
        return redirect()->route('admin.bookings.show', ['booking' => $notification->booking_id]);
    }

    // Admin xác nhận booking
    public function confirmBooking($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->bookingStatus = 'confirmed';
        $booking->save();

        return back()->with('success', 'Đã xác nhận tour thành công!');
    }
}
