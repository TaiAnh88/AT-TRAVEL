@extends('admin.master')

@section('content')
<div class="container mt-3">
    <h2 class="mb-4">📅 Danh Sách Đơn Đặt Tour</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-hover">
        <thead class="thead-dark">
            <tr>
                <th>ID</th>
                <th>Tên khách hàng</th>
                <th>Email</th>
                <th>Số điện thoại</th>
                <th>Tour</th>
                <th>Ngày đặt</th>
                <th>Tổng tiền</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($bookings as $booking)
                <tr>
                    <td>{{ $booking->bookingid }}</td>
                    <td>{{ $booking->customer_name }}</td>
                    <td>{{ $booking->customer_email }}</td>
                    <td>{{ $booking->customer_phone }}</td>
                    <td>{{ $booking->tour->title ?? 'Không có' }}</td>
                    <td>{{ $booking->bookingDate }}</td>
                    <td>{{ number_format($booking->totalPrice, 0, ',', '.') }}đ</td>
                    <td>
                        <form action="{{ route('admin.bookings.update', $booking->bookingid) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <select name="bookingStatus" class="form-control form-control-sm" onchange="this.form.submit()">
                                <option value="Chờ xử lý" {{ $booking->bookingStatus == 'Chờ xử lý' ? 'selected' : '' }}>Chờ xử lý</option>
                                <option value="Đã xác nhận" {{ $booking->bookingStatus == 'Đã xác nhận' ? 'selected' : '' }}>Đã xác nhận</option>
                                <option value="Đã hủy" {{ $booking->bookingStatus == 'Đã hủy' ? 'selected' : '' }}>Đã hủy</option>
                                <option value="Hoàn thành"    {{ $booking->bookingStatus == 'Hoàn thành' ? 'selected' : '' }}>Hoàn thành</option>
                            </select>
                        </form>
                    </td>
                    <td>
                        <a href="{{ route('admin.bookings.show', $booking->bookingid) }}" class="btn btn-info btn-sm">Xem</a>
                        <form action="{{ route('admin.bookings.destroy', $booking->bookingid) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa đơn này?')">Xóa</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Phân trang -->
    <div class="mt-3">
        {{ $bookings->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
