@include('clients.blocks.header')

<div class="success-page wcm">
    <div class="success-box">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        
        <h2>🎉 Đặt tour thành công!</h2>
        <p>Cảm ơn <strong>{{ session('customer_name', 'Quý khách') }}</strong> đã tin tưởng và đặt tour tại <strong>AT Tour</strong>.</p>
        <p>Mã đặt chỗ của bạn: <strong>#{{ session('bookingid') }}</strong></p>
        <p>Phương thức thanh toán: <strong>{{ session('payment_method') }}</strong></p>
        <p>Chúng tôi sẽ liên hệ với bạn trong thời gian sớm nhất để xác nhận đơn hàng.</p>
        
        <div class="success-actions">
            <a href="{{ route('home') }}" class="c-btn c-btn--red">Về trang chủ</a>
            <a href="{{ route('tour') }}" class="c-btn c-btn--outline">Xem thêm tour khác</a>
        </div>
    </div>
</div>

@include('clients.blocks.footer')