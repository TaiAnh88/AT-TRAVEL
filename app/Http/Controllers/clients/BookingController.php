<?php

namespace App\Http\Controllers\clients;

use App\Http\Controllers\Controller;
use App\Models\clients\Booking;
use Illuminate\Http\Request;
use App\Models\admin\Notification;
use Illuminate\Support\Facades\Session;


class BookingController extends Controller
{
     private $booking;

    public function __construct()
    {
        $this->booking = new Booking();
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Thành công';
        return view('clients.booking-success',compact('title'));
    }

   public function history()
{
    $title = 'Lịch sử đặt tour';
    
    $user = Session::get('user');
    if (!$user) {
        return redirect()->route('login')->with('error', 'Vui lòng đăng nhập để xem lịch sử đặt tour.');
    }

    // Trả về query builder → có thể orderBy + paginate
    $bookings = $this->booking->getUserBookings($user['userid'])
                              ->orderBy('bookingDate', 'desc')
                              ->paginate(10);

    return view('clients.booking-history', compact('title', 'bookings'));
}



    /**
     * Cancel booking
     */
    public function cancel($id)
{
    try {
        $user = Session::get('user');
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng đăng nhập để thực hiện thao tác.'
            ]);
        }

        $booking = Booking::where('bookingid', $id)
                          ->where('userid', $user['userid'])
                          ->first();

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy đơn đặt tour.'
            ]);
        }

        // SỬA: So sánh đúng với tiếng Việt có dấu
        if ($booking->bookingStatus === 'Đã hủy') {
            return response()->json([
                'success' => false,
                'message' => 'Tour này đã được hủy trước đó.'
            ]);
        }

        if ($booking->bookingStatus === 'Đã xác nhận') {
            return response()->json([
                'success' => false,
                'message' => 'Không thể hủy tour đã được xác nhận. Vui lòng liên hệ hỗ trợ.'
            ]);
        }

        // Cho phép hủy nếu là: Chờ xác nhận, pending, hoặc null
        $allowedStatuses = ['Chờ xác nhận', 'pending', null, ''];
        if (!in_array($booking->bookingStatus, $allowedStatuses)) {
            return response()->json([
                'success' => false,
                'message' => 'Trạng thái đơn không cho phép hủy.'
            ]);
        }

        // Cập nhật trạng thái
        $booking->bookingStatus = 'Đã hủy';
        $booking->save();

        return response()->json([
            'success' => true,
            'message' => 'Hủy tour thành công!',
            'status' => 'Đã hủy'
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Có lỗi xảy ra. Vui lòng thử lại!'
        ]);
    }
}

    public function success()
    {
        if (!Session::has('booking_success')) {
            return redirect()->route('home');
        }
        
        $title = 'Đặt tour thành công';
        return view('clients.booking-success', compact('title'));
    }
    public function delete($id)
{
    try {
        $user = Session::get('user');
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng đăng nhập để thực hiện thao tác.'
            ]);
        }

        $booking = Booking::where('bookingid', $id)
                          ->where('userid', $user['userid'])
                          ->first();

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy đơn đặt tour.'
            ]);
        }

        // Không cho xóa khi đã xác nhận hoặc đã hủy?
        if ($booking->bookingStatus === 'confirmed') {
            return response()->json([
                'success' => false,
                'message' => 'Không thể xóa tour đã được xác nhận.'
            ]);
        }

        $booking->delete();

        return response()->json([
            'success' => true,
            'message' => 'Xóa tour thành công!'
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
        ]);
    }
}

}
