@include('clients.blocks.header')

<div class="hero-wrap js-fullheight" style="background-image: url({{ asset('clients/images/bg_2.jpg') }});">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-center justify-content-center" data-scrollax-parent="true">
            <div class="col-md-9 ftco-animate text-center" data-scrollax=" properties: { translateY: '70%' }">
                <p class="breadcrumbs" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">
                    <span class="mr-2"><a href="{{ route('home') }}">Trang chủ</a></span> 
                    <span class="mr-2"><a href="{{ route('tour') }}">Du lịch</a></span> 
                    <span>{{ $destination }}</span>
                </p>
                <h1 class="mb-3 bread" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">Du Lịch {{ $destination }}</h1>
            </div>
        </div>
    </div>
</div>

<section class="ftco-section">
    <div class="container">
        <!-- Filter Section -->
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="filter-section p-4 bg-light rounded">
                    <h4 class="mb-3">Tìm kiếm tour {{ $destination }}</h4>
                    <div class="row">
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Điểm đi</label>
                            <select class="form-select">
                                <option selected>Chọn điểm đi</option>
                                <option>TP Hồ Chí Minh</option>
                                <option>Hà Nội</option>
                                <option>Đà Nẵng</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Thời lượng</label>
                            <select class="form-select">
                                <option selected>Chọn thời lượng</option>
                                <option>2N1D</option>
                                <option>3N2D</option>
                                <option>4N3D</option>
                                <option>5N4D</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Ngân sách</label>
                            <select class="form-select">
                                <option selected>Chọn ngân sách</option>
                                <option>Dưới 3 triệu</option>
                                <option>3-5 triệu</option>
                                <option>5-10 triệu</option>
                                <option>Trên 10 triệu</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">&nbsp;</label>
                            <button class="btn btn-primary w-100">Tìm kiếm</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tour List -->
        <div class="row">
            <div class="col-md-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3>Danh sách tour {{ $destination }}</h3>
                    <div class="sort-section">
                        <select class="form-select">
                            <option selected>Sắp xếp theo</option>
                            <option>Giá thấp đến cao</option>
                            <option>Giá cao đến thấp</option>
                            <option>Thời lượng</option>
                        </select>
                    </div>
                </div>

                @if($tours && count($tours) > 0)
                    <div class="row">
                        @foreach($tours as $tour)
                        <div class="col-md-4 mb-4">
                            <div class="card tour-card h-100">
                                @if(!empty($tour->images) && count($tour->images) > 0)
                                    <img src="{{ asset('clients/images/gallery-tour/' . $tour->images[0]) }}" 
                                         class="card-img-top" 
                                         alt="{{ $tour->title }}"
                                         style="height: 250px; object-fit: cover;">
                                @else
                                    <img src="{{ asset('clients/images/default-tour.jpg') }}" 
                                         class="card-img-top" 
                                         alt="Default tour image"
                                         style="height: 250px; object-fit: cover;">
                                @endif
                                
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        @if($tour->availability)
                                            <span class="badge bg-success">Còn chỗ</span>
                                        @else
                                            <span class="badge bg-danger">Hết chỗ</span>
                                        @endif
                                        <span class="badge bg-warning">{{ $tour->reviews ?? '4.5/5' }}</span>
                                    </div>
                                    
                                    <h5 class="card-title">{{ $tour->title }}</h5>
                                    <p class="card-text text-muted small">
                                        <i class="fas fa-clock"></i> {{ $tour->time }}<br>
                                        <i class="fas fa-map-marker-alt"></i> {{ $tour->destination }}<br>
                                        <i class="fas fa-users"></i> {{ $tour->quantity }} chỗ<br>
                                        <i class="fas fa-calendar"></i> {{ date('d/m/Y', strtotime($tour->startDate)) }}
                                    </p>
                                    
                                    <div class="tour-price mt-3">
                                        <span class="text-danger fw-bold fs-5">
                                            {{ number_format($tour->priceAdult, 0, ',', '.') }} VND
                                        </span>
                                        <small class="text-muted d-block">Người lớn</small>
                                    </div>
                                    
                                    <div class="tour-actions mt-3">
                                        <a href="{{ route('tourdetail', ['id' => $tour->tourid]) }}" 
                                           class="btn btn-primary btn-sm">Xem chi tiết</a>
                                        <button class="btn btn-outline-primary btn-sm">Đặt ngay</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-search fa-3x text-muted mb-3"></i>
                        <h4 class="text-muted">Chưa có tour nào cho {{ $destination }}</h4>
                        <p class="text-muted">Vui lòng quay lại sau hoặc liên hệ với chúng tôi</p>
                        <a href="{{ route('tour') }}" class="btn btn-primary mt-3">Quay lại trang du lịch</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

@include('clients.blocks.footer')