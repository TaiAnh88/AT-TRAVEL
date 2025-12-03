@extends('admin.master')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4">Chi tiết đơn đặt tour</h3>

    <div class="card">
        <div class="card-body">
            <h5>Khách hàng: <strong>{{ $booking->customer_name }}</strong></h5>
            <p>Email: {{ $booking->customer_email }}</p>
            <p>Số điện thoại: {{ $booking->customer_phone }}</p>
            <p>Địa chỉ: {{ $booking->customer_address }}</p>
            <hr>
            <h5>Thông tin tour</h5>
            <p><strong>{{ $booking->tour->title ?? 'Không xác định' }}</strong></p>
            <p>Ngày đặt: {{ \Carbon\Carbon::parse($booking->bookingDate)->format('d/m/Y') }}</p>
            <p>Người lớn: {{ $booking->numAdults }} | Trẻ em: {{ $booking->numChildren }}</p>
            <p>Tổng tiền: <strong>{{ number_format($booking->totalPrice, 0, ',', '.') }}đ</strong></p>
            <p>Phương thức thanh toán: {{ $booking->payment_method }}</p>
            <p>Ghi chú: {{ $booking->specialRequests ?: 'Không có' }}</p>
            <p>Trạng thái: 
                @if($booking->bookingStatus == 'pending')
                    <span class="badge badge-warning">Chờ xác nhận</span>
                @elseif($booking->bookingStatus == 'confirmed')
                    <span class="badge badge-success">Đã xác nhận</span>
                @elseif($booking->bookingStatus == 'cancelled')              
                    <span class="badge badge-danger">Đã hủy</span>
                @endif
            </p>

            @if($booking->bookingStatus == 'pending')
            <form action="{{ route('admin.bookings.confirm', $booking->bookingid) }}" method="POST">
                @csrf
                <button class="btn btn-success">✅ Xác nhận tour</button>
            </form>
            @endif
        </div>
    </div>

    <a href="{{ route('admin.notifications.index') }}" class="btn btn-secondary mt-3">← Quay lại danh sách</a>
</div>
@endsection
