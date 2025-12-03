@include('clients.blocks.header')

<div class="booking-history">
    <div class="history-container">
        <h1 class="page-title">Lịch Sử Đặt</h1>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @if($bookings->count() > 0)
            <div class="table-responsive">
                <table class="booking-table">
                    <thead>
                        <tr>
                            <th>Mã Tour</th>
                            <th>Tour</th>
                            <th>Ngày đi</th>
                            <th>Ngày về</th>
                            <th>Người lớn</th>
                            <th>Trẻ em</th>
                            <th>Tổng tiền</th>
                            <th>Thanh toán</th>
                            <th>Trạng thái</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bookings as $booking)
                        <tr id="booking-{{ $booking->bookingid }}">
                            <td>#{{ $booking->bookingid }}</td>
                            <td>{{ $booking->title }}</td>
                            <td>{{ date('d/m/Y', strtotime($booking->startDate)) }}</td>
                            <td>{{ date('d/m/Y', strtotime($booking->endDate)) }}</td>
                            <td>{{ $booking->numAdults }}</td>
                            <td>{{ $booking->numChildren }}</td>
                            <td>{{ number_format($booking->totalPrice,0,',','.') }} VNĐ</td>
                            <td>{{ $booking->payment_method }}</td>
                            <td class="text-center">
                                <span class="status-badge {{ $booking->status_class }}">
                                    {{ $booking->status_text }}
                                </span>
                            </td>
                            <td>
                                @if($booking->canBeCancelled())
                                    <button class="btn-cancel" onclick="showCancelModal({{ $booking->bookingid }}, '{{ $booking->title }}')">
                                        Hủy
                                    </button>
                                
                                @else
                                    <button class="btn-cancel" disabled>Không thể hủy</button>
                                @endif
                                <!-- Nút XÓA -->
                                <button class="btn-delete" onclick="showDeleteModal({{ $booking->bookingid }}, '{{ $booking->title }}')">
                                    Xóa
                                </button>
                                <a href="#" class="btn-details">Chi tiết</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- Phân trang đẹp - tiếng Việt -->
                @if ($bookings->hasPages())
                <div class="pagination-wrapper">
                    <div class="pagination-info mb-3 text-center">
                        Hiển thị {{ $bookings->firstItem() }} - {{ $bookings->lastItem() }} 
                        trong tổng số <strong>{{ $bookings->total() }}</strong> đơn đặt tour
                    </div>

                    <nav aria-label="Phân trang lịch sử đặt tour">
                        <ul class="pagination justify-content-center flex-wrap">
                            {{-- Nút Previous --}}
                            @if ($bookings->onFirstPage())
                                <li class="page-item disabled">
                                    <span class="page-link">Trước</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $bookings->previousPageUrl() }}" rel="prev">Trước</a>
                                </li>
                            @endif

                            {{-- Các số trang xung quanh trang hiện tại --}}
                            @foreach ($bookings->getUrlRange(1, $bookings->lastPage()) as $page => $url)
                                @if ($page == $bookings->currentPage())
                                    <li class="page-item active" aria-current="page">
                                        <span class="page-link">{{ $page }}</span>
                                    </li>
                                @else
                                    @if ($page <= 3 || $page > $bookings->lastPage() - 3 || 
                                        (abs($page - $bookings->currentPage()) <= 2))
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                        </li>
                                    @elseif (abs($page - $bookings->currentPage()) == 3)
                                        <li class="page-item disabled">
                                            <span class="page-link">...</span>
                                        </li>
                                    @endif
                                @endif
                            @endforeach

                            {{-- Nút Next --}}
                            @if ($bookings->hasMorePages())
                                <li class="page-item">
                                    <a class="page-link" href="{{ $bookings->nextPageUrl() }}" rel="next">Sau</a>
                                </li>
                            @else
                                <li class="page-item disabled">
                                    <span class="page-link">Sau</span>
                                </li>
                            @endif
                        </ul>
                    </nav>
                </div>
                @endif
            </div>
        @else
            <div class="empty-state">
                <i>📝</i>
                <h3>Chưa có đơn đặt tour nào</h3>
                <p>Bạn chưa đặt tour nào. Hãy khám phá và đặt tour đầu tiên của bạn!</p>
                <a href="{{ route('tour') }}" class="c-btn c-btn--red">Khám phá tour</a>
            </div>
        @endif
    </div>
</div>

<!-- Modal hủy tour -->
<div class="modal" id="cancelModal">
    <div class="modal-content">
        <h3>Xác nhận hủy tour</h3>
        <p>Bạn có chắc chắn muốn hủy tour "<span id="tourTitle"></span>"?</p>
        <div class="modal-actions">
            <button class="btn-confirm" id="confirmCancel">Đồng ý hủy</button>
            <button class="btn-cancel-modal" onclick="hideCancelModal()">Hủy bỏ</button>
        </div>
    </div>
</div>
<!-- Modal xóa tour -->
<div class="modal" id="deleteModal">
    <div class="modal-content">
        <h3>Xác nhận xóa tour</h3>
        <p>Bạn có chắc chắn muốn xóa tour "<span id="deleteTourTitle"></span>"?</p>
        <div class="modal-actions">
            <button class="btn-confirm" id="confirmDelete">Xóa</button>
            <button class="btn-cancel-modal" onclick="hideDeleteModal()">Hủy</button>
        </div>
    </div>
</div>

<script>
let currentBookingId = null;

function showCancelModal(bookingId, tourTitle) {
    currentBookingId = bookingId;
    document.getElementById('tourTitle').textContent = tourTitle;
    document.getElementById('cancelModal').classList.add('show');
}

function hideCancelModal() {
    document.getElementById('cancelModal').classList.remove('show');
    currentBookingId = null;
}

const confirmBtn = document.getElementById('confirmCancel');
if(confirmBtn){
    confirmBtn.addEventListener('click', function() {
        if (!currentBookingId) return;

        const button = this;
        const originalText = button.textContent;
        button.textContent = 'Đang xử lý...';
        button.disabled = true;

        fetch(`/booking/${currentBookingId}/cancel`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(res => res.json())
        .then(data => {
            // Trong phần fetch hủy tour thành công
            if(data.success){
                const row = document.getElementById(`booking-${currentBookingId}`);
                const statusCell = row.querySelector('td.text-center');
                statusCell.innerHTML = '<span class="status-badge cancelled">ĐÃ HỦY</span>';
                
                // Vô hiệu hóa nút hủy
                const cancelBtn = row.querySelector('.btn-cancel');
                if(cancelBtn){
                    cancelBtn.textContent = 'Đã hủy';
                    cancelBtn.disabled = true;
                    cancelBtn.style.opacity = '0.6';
                }
                
                alert('Hủy tour thành công!');
            } else {
                alert('Lỗi: ' + data.message);
            }
        })
        .catch(err => {
            console.error(err);
            alert('Có lỗi xảy ra khi hủy tour.');
        })
        .finally(() => {
            hideCancelModal();
            button.textContent = originalText;
            button.disabled = false;
        });
    });
}

// click ngoài modal để đóng
document.getElementById('cancelModal').addEventListener('click', function(e){
    if(e.target === this) hideCancelModal();
});

let deleteBookingId = null;

function showDeleteModal(bookingId, tourTitle) {
    deleteBookingId = bookingId;
    document.getElementById('deleteTourTitle').textContent = tourTitle;
    document.getElementById('deleteModal').classList.add('show');
}

function hideDeleteModal() {
    deleteBookingId = null;
    document.getElementById('deleteModal').classList.remove('show');
}

document.getElementById('confirmDelete').addEventListener('click', function() {
    if (!deleteBookingId) return;

    fetch(`/booking/${deleteBookingId}/delete`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(res => res.json())
    .then(data => {
        if(data.success){
            document.getElementById(`booking-${deleteBookingId}`).remove();
            alert('Xóa tour thành công!');
        } else {
            alert('Lỗi: ' + data.message);
        }
    })
    .catch(err => {
        console.error(err);
        alert('Có lỗi xảy ra khi xóa tour.');
    })
    .finally(() => {
        hideDeleteModal();
    });
});

// Click ngoài modal để đóng
document.getElementById('deleteModal').addEventListener('click', function(e){
    if(e.target === this) hideDeleteModal();
});

</script>

@include('clients.blocks.footer')
