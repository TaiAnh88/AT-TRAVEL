<?php

namespace App\Http\Controllers\clients;

use App\Http\Controllers\Controller;
use App\Models\clients\Tours;
use App\Models\clients\Booking;
use Illuminate\Http\Request;
use App\Models\admin\Notification;
use Illuminate\Support\Facades\Session;

class CheckoutController extends Controller
{
    private $tour;
    public function __construct()
    {
        $this->tour = new Tours();
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, $id = null)
    {
        

        $title = 'Thanh toán';
        
        // Lấy tour_id từ URL parameter hoặc từ form
        $tourId = $id ?? $request->input('tourid');
        
        // Debug: kiểm tra tourId
        if (!$tourId) {
            // Nếu không có tourId, lấy từ session hoặc redirect về trang tour
            return redirect()->route('tour')->with('error', 'Vui lòng chọn tour để đặt.');
        }

        $tourDetail = $this->tour->getTourDetail($tourId);
        if (!$tourDetail) {
            return redirect()->route('tour')->with('error', 'Không tìm thấy tour này.');
        }
        

        return view('clients.checkout', compact('title', 'tourDetail'));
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
        // Validate dữ liệu
        $request->validate([
            'username' => 'required|string|max:255',
            'email' => 'required|email',
            'tel' => 'required|string|max:20',
            'dia_chi' => 'required|string|max:500',
            'loai_khach0' => 'required|integer|min:1',
            'loai_khach1' => 'required|integer|min:0',
            'payment' => 'required|string',
            'agree' => 'required'
        ], [
            'loai_khach0.required' => 'Vui lòng chọn số lượng người lớn',
            'loai_khach0.min' => 'Số lượng người lớn phải lớn hơn 0',
            'agree.required' => 'Vui lòng đồng ý với điều khoản thanh toán'
        ]);
        //dd($request->all());
        try {
            // Lấy thông tin tour
            $tourId = $request->input('tourid');
            $tourDetail = $this->tour->getTourDetail($tourId);
            
            if (!$tourDetail) {
                return back()->with('error', 'Tour không tồn tại.');
            }

            // Tính tổng tiền
            $adultCount = $request->input('loai_khach0', 0);
            $childCount = $request->input('loai_khach1', 0);
            
            $totalPrice = ($adultCount * $tourDetail->priceAdult) + 
                         ($childCount * $tourDetail->priceChild) ;
            
            // Xử lý special requests từ checkbox và textarea
            $specialRequests = '';
            $notes = $request->input('note', []);
            if (!empty($notes)) {
                $specialRequests .= implode(', ', $notes);
            }
            
            $message = $request->input('message', '');
            if (!empty($message)) {
                if (!empty($specialRequests)) {
                    $specialRequests .= ' | ';
                }
                $specialRequests .= $message;
            }
            // Tạo booking
            $booking = new Booking();
            $booking->tourid = $tourId;
            $user = Session::get('user');
            $booking->userid = $user['userid'] ?? null;
            $booking->customer_name = $request->input('username');
            $booking->customer_email = $request->input('email');
            $booking->customer_phone = $request->input('tel');
            $booking->customer_address = $request->input('dia_chi');
            $booking->bookingDate = now()->format('Y-m-d');
            $booking->numAdults = $adultCount;
            $booking->numChildren = $childCount;
            $booking->totalPrice = $totalPrice;
            $booking->bookingStatus = 'pending';
            $booking->specialRequests = $specialRequests;
            $booking->payment_method = $request->input('payment');
            
            $booking->save();

            // 🔔 Gửi thông báo đến admin
            Notification::create([
                'title' => 'Đơn đặt tour mới',
                'message' => 'Khách hàng ' . $booking->customer_name . ' vừa đặt tour "' . $tourDetail->title . '"',
                'booking_id' => $booking->bookingid,
                'is_read' => false,
            ]);

            // Lưu thông tin thanh toán vào session để hiển thị trang thành công
            Session::flash('booking_success', true);
            Session::flash('payment_method', $request->input('payment'));
            Session::flash('bookingid', $booking->bookingid);
            Session::flash('customer_name', $request->input('username'));

            // Gửi email xác nhận (có thể thêm sau)
            
            return redirect()->route('booking.success')->with('success', 'Đặt tour thành công! Chúng tôi sẽ liên hệ với bạn trong thời gian sớm nhất.');

        } catch (\Exception $e) {
            return back()->with('error', 'Có lỗi xảy ra khi đặt tour:'. $e->getMessage());
        }

        
                      
    }

    public function success()
    {
        $title = 'Đặt tour thành công';
        return view('clients.booking-success', compact('title'));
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
