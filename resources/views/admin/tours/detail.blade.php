@extends('admin.master')

@section('title', 'Chi tiết Tour - Travel Admin')
@section('page_title', 'Chi tiết Tour: ' . $tour->title)

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.tours.index') }}">Quản lý Tour</a></li>
<li class="breadcrumb-item active">Chi tiết</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Thông tin Tour</h3>
        <div class="card-tools">
            <a href="{{ route('admin.tours.edit', $tour->tourid) }}" class="btn btn-primary">
                <i class="fas fa-edit"></i> Chỉnh sửa
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-bordered">
                    <tr>
                        <th width="40%">ID Tour:</th>
                        <td>{{ $tour->tourid }}</td>
                    </tr>
                    <tr>
                        <th>Tên Tour:</th>
                        <td>{{ $tour->title }}</td>
                    </tr>
                    <tr>
                        <th>Thời gian:</th>
                        <td>{{ $tour->time }}</td>
                    </tr>
                    <tr>
                        <th>Điểm đến:</th>
                        <td>{{ $tour->destination }}</td>
                    </tr>
                    <tr>
                        <th>Miền:</th>
                        <td>
                            <span class="badge badge-{{ $tour->domain_color }}">
                                {{ $tour->domain_text }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Số chỗ:</th>
                        <td>{{ $tour->quantity }} chỗ</td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-bordered">
                    <tr>
                        <th width="40%">Giá người lớn:</th>
                        <td class="text-success font-weight-bold">{{ $tour->final_price_adult }}</td>
                    </tr>
                    <tr>
                        <th>Giá trẻ em:</th>
                        <td class="text-success font-weight-bold">{{ $tour->final_price_child }}</td>
                    </tr>
                    <tr>
                        <th>Trạng thái:</th>
                        <td>
                            <span class="badge badge-{{ $tour->availability_color }}">
                                {{ $tour->availability_text }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Ngày khởi hành:</th>
                        <td>{{ $tour->startDate ? $tour->startDate->format('d/m/Y') : 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Ngày kết thúc:</th>
                        <td>{{ $tour->endDate ? $tour->endDate->format('d/m/Y') : 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Thời lượng:</th>
                        <td>{{ $tour->duration }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-12">
                <h5>Mô tả chi tiết:</h5>
                <div class="border p-3 bg-light">
                    {!! nl2br(e($tour->description)) !!}
                </div>
            </div>
        </div>

        @if($tour->reviews)
        <div class="row mt-3">
            <div class="col-12">
                <h5>Đánh giá:</h5>
                <div class="border p-3 bg-light">
                    {{ $tour->reviews }}
                </div>
            </div>
        </div>
        @endif
    </div>
    <div class="card-footer">
        <a href="{{ route('admin.tours.index') }}" class="btn btn-default">
            <i class="fas fa-arrow-left"></i> Quay lại danh sách
        </a>
    </div>
</div>
@endsection