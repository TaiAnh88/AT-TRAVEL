@extends('admin.master')

@section('title', 'Quản lý Tour - Travel Admin')
@section('page_title', 'Quản lý Tour')

@section('breadcrumb')
<li class="breadcrumb-item active">Quản lý Tour</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Danh sách Tour</h3>
        <div class="card-tools">
            <a href="{{ route('admin.tours.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Thêm Tour mới
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="toursTable" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th width="60">ID</th>
                        <th>Tên Tour</th>
                        <th width="150">Ảnh</th>
                        <th width="120">Thời gian</th>                        
                        <th width="120">Điểm đến</th>
                        <th width="100">Miền</th>
                        <th width="100">Giá người lớn</th>
                        <th width="100">Giá trẻ em</th>
                        <th width="80">Số chỗ</th>
                        <th width="100">Trạng thái</th>
                        <th width="100">Ngày đi</th>
                        <th width="120">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tours as $tour)
                    <tr>
                        <td>{{ $tour->tourid }}</td>
                        <td>
                            <strong>{{ $tour->title }}</strong>
                            <br>
                            
                        </td>
                        <td>
                            @if($tour->images->count() > 0)
                                <img src="{{ asset('clients/images/gallery-tour/' . $tour->images->first()->imageURL) }}" 
                                    alt="Ảnh tour" 
                                    width="120"
                                    height="120" 
                                    class="img-thumbnail">
                            @else
                                <span class="text-muted">Chưa có ảnh</span>
                            @endif

                        </td>

                        <td>{{ $tour->time }}</td>
                        <td>{{ $tour->destination }}</td>
                        <td>
                            <span class="badge badge-{{ $tour->domain_color }}">
                                {{ $tour->domain_text }}
                            </span>
                        </td>
                        <td class="text-right">{{ $tour->final_price_adult }}</td>
                        <td class="text-right">{{ $tour->final_price_child }}</td>
                        <td class="text-center">{{ $tour->quantity }}</td>
                        <td>
                            <span class="badge badge-{{ $tour->availability_color }}">
                                {{ $tour->availability_text }}
                            </span>
                        </td>
                        <td>{{ $tour->startDate ? \Carbon\Carbon::parse($tour->startDate)->format('d/m/Y') : 'N/A' }}</td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('admin.tours.show', $tour->tourid) }}" 
                                   class="btn btn-sm btn-info" title="Xem chi tiết">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.tours.edit', $tour->tourid) }}" 
                                   class="btn btn-sm btn-primary" title="Chỉnh sửa">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" 
                                        class="btn btn-sm btn-danger" 
                                        title="Xóa" 
                                        onclick="confirmDelete({{ $tour->tourid }}, event)">
                                    <i class="fas fa-trash"></i>
                                </button>

                            </div>
                            <form id="delete-form-{{ $tour->tourid }}" 
                                  action="{{ route('admin.tours.destroy', $tour->tourid) }}" 
                                  method="POST" style="display: none;">
                                @csrf
                                @method('DELETE')
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="11" class="text-center">Không có tour nào.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3 d-flex justify-content-center">
            {{ $tours->links() }}
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    function confirmDelete(tourId, event) {
        event.preventDefault();
        if (confirm('⚠️ Bạn có chắc chắn muốn xóa tour này? Hành động này không thể hoàn tác.')) {
            document.getElementById('delete-form-' + tourId).submit();
        }
    }

    $(function () {
        $('#toursTable').DataTable({
            "paging": false,
            "lengthChange": false,
            "searching": true,
            "ordering": true,
            "info": false,
            "autoWidth": false,
            "responsive": true,
            "language": {
                "search": "Tìm kiếm:",
                "zeroRecords": "Không tìm thấy kết quả phù hợp",
                "infoEmpty": "Không có dữ liệu",
                "infoFiltered": "(lọc từ _MAX_ tổng số tour)"
            }
        });
    });
</script>
@endpush
