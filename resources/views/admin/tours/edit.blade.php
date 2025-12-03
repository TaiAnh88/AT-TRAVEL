@extends('admin.master')

@section('title', 'Chỉnh sửa Tour - Travel Admin')
@section('page_title', 'Chỉnh sửa Tour: ' . $tour->title)

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.tours.index') }}">Quản lý Tour</a></li>
<li class="breadcrumb-item active">Chỉnh sửa</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Chỉnh sửa Tour</h3>
    </div>
    <form action="{{ route('admin.tours.update', $tour->tourid) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="title">Tên Tour <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                               id="title" name="title" value="{{ old('title', $tour->title) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="time">Thời gian <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('time') is-invalid @enderror" 
                               id="time" name="time" value="{{ old('time', $tour->time) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="destination">Điểm đến <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('destination') is-invalid @enderror" 
                               id="destination" name="destination" value="{{ old('destination', $tour->destination) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="domain">Miền <span class="text-danger">*</span></label>
                        <select class="form-control @error('domain') is-invalid @enderror" 
                                id="domain" name="domain" required>
                            <option value="b" {{ old('domain', $tour->domain) == 'b' ? 'selected' : '' }}>Miền Bắc</option>
                            <option value="t" {{ old('domain', $tour->domain) == 't' ? 'selected' : '' }}>Miền Trung</option>
                            <option value="n" {{ old('domain', $tour->domain) == 'n' ? 'selected' : '' }}>Miền Nam</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="quantity">Số chỗ <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('quantity') is-invalid @enderror" 
                               id="quantity" name="quantity" value="{{ old('quantity', $tour->quantity) }}" min="1" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="priceAdult">Giá người lớn (VND) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" class="form-control @error('priceAdult') is-invalid @enderror" 
                                   id="priceAdult" name="priceAdult" value="{{ old('priceAdult', $tour->priceAdult) }}" 
                                   min="0" step="1000" required>
                            <div class="input-group-append">
                                <span class="input-group-text">₫</span>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="priceChild">Giá trẻ em (VND) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" class="form-control @error('priceChild') is-invalid @enderror" 
                                   id="priceChild" name="priceChild" value="{{ old('priceChild', $tour->priceChild) }}" 
                                   min="0" step="1000" required>
                            <div class="input-group-append">
                                <span class="input-group-text">₫</span>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="startDate">Ngày khởi hành <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('startDate') is-invalid @enderror" 
                               id="startDate" name="startDate" 
                               value="{{ old('startDate', $tour->startDate ? $tour->startDate->format('Y-m-d') : '') }}" required>
                    </div>

                    <div class="form-group">
                        <label for="endDate">Ngày kết thúc <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('endDate') is-invalid @enderror" 
                               id="endDate" name="endDate" 
                               value="{{ old('endDate', $tour->endDate ? $tour->endDate->format('Y-m-d') : '') }}" required>
                    </div>

                    <div class="form-group">
                        <label for="availability">Trạng thái <span class="text-danger">*</span></label>
                        <select class="form-control @error('availability') is-invalid @enderror" 
                                id="availability" name="availability" required>
                            <option value="1" {{ old('availability', $tour->availability) == 1 ? 'selected' : '' }}>Còn chỗ</option>
                            <option value="0" {{ old('availability', $tour->availability) == 0 ? 'selected' : '' }}>Hết chỗ</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="description">Mô tả chi tiết <span class="text-danger">*</span></label>
                <textarea class="form-control @error('description') is-invalid @enderror" 
                          id="description" name="description" rows="6" required>{{ old('description', $tour->description) }}</textarea>
            </div>

            <div class="form-group">
                <label for="reviews">Đánh giá</label>
                <input type="text" class="form-control @error('reviews') is-invalid @enderror" 
                       id="reviews" name="reviews" value="{{ old('reviews', $tour->reviews) }}">
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Cập nhật Tour
            </button>
            <a href="{{ route('admin.tours.index') }}" class="btn btn-default">
                <i class="fas fa-arrow-left"></i> Quay lại
            </a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    // Update endDate min date when startDate changes
    document.getElementById('startDate').addEventListener('change', function() {
        document.getElementById('endDate').min = this.value;
    });
</script>
@endpush