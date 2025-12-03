@extends('admin.master')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4">Danh sách thông báo</h3>
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Tiêu đề</th>
                        <th>Nội dung</th>
                        <th>Thời gian</th>
                        <th>Trạng thái</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($notifications as $n)
                    <tr @if(!$n->is_read) style="background-color:#f9f9f9;" @endif>
                        <td>{{ $n->title }}</td>
                        <td>{{ $n->message }}</td>
                        <td>{{ $n->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            @if($n->is_read)
                                <span class="badge badge-success">Đã đọc</span>
                            @else
                                <span class="badge badge-warning">Chưa đọc</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.notifications.show', $n->id) }}" class="btn btn-info btn-sm">Xem</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
