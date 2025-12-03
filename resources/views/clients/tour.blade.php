@include('clients.blocks.header')

<div class="hero-wrap js-fullheight" style="background-image: url({{ asset('clients/images/bg_3.jpg') }});">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-center justify-content-center" data-scrollax-parent="true">
            <div class="col-md-9 ftco-animate text-center" data-scrollax=" properties: { translateY: '70%' }">
                <p class="breadcrumbs" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">
                    <span class="mr-2"><a href="{{ route('home') }}">Trang chủ</a></span> 
                    <span>{{ $title }}</span>
                </p>
                <h1 class="mb-3 bread" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">{{ $title }}</h1>
            </div>
        </div>
    </div>
</div>

<section class="ftco-section ftco-degree-bg">
    <div class="container">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-3 sidebar ftco-animate">
                <div class="sidebar-wrap bg-light ftco-animate">
                    <h3 class="heading mb-4">Tìm điểm đến</h3>
                    <form action="{{ route('tour') }}" method="GET" id="searchForm">
                        <div class="fields">

                            <!-- ===== Chọn miền ===== -->
                            <div class="detail-radio beo mb-3">
                                @php
                                    $domains = ['b'=>'Miền Bắc','t'=>'Miền Trung','n'=>'Miền Nam'];
                                @endphp
                                @foreach($domains as $key => $label)
                                    <label class="taiOk taiOk--circle taiOk--blue">
                                        <input type="radio" name="domain" value="{{ $key }}" 
                                            {{ (isset($activeDomain) && $activeDomain == $key) ? 'checked' : '' }}
                                            onchange="this.form.submit();">
                                        <span class="{{ (isset($activeDomain) && $activeDomain == $key) ? 'active-domain-link' : '' }}">{{ 'Tour '.$label }}</span>
                                    </label>
                                @endforeach
                            </div>

                            <!-- ===== Chọn địa điểm ===== -->
                            <div class="form-group">
                                <div class="select-wrap one-third">
                                    <div class="icon"><span class="ion-ios-arrow-down"></span></div>
                                    <select name="location" class="form-control" onchange="this.form.submit();">
                                        <option value="">Chọn địa điểm</option>
                                        @foreach($locations as $location)
                                            <option value="{{ $location }}" {{ request('location') == $location ? 'selected' : '' }}>
                                                {{ $location }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- ===== Khoảng giá ===== -->
                            <input type="hidden" name="min_price" value="{{ request('min_price', 0) }}">
                            <input type="hidden" name="max_price" value="{{ request('max_price', 5000000) }}">
                            <div class="form-group">
                                <div class="range-slider">
                                    <span>
                                        <input type="number" id="min_price_display" value="{{ request('min_price', 0) }}" min="0" max="10000000"/> - 
                                        <input type="number" id="max_price_display" value="{{ request('max_price', 5000000) }}" min="0" max="10000000"/>
                                    </span>
                                    <input id="min_price_range" type="range" value="{{ request('min_price', 0) }}" min="0" max="10000000" step="100000">
                                    <input id="max_price_range" type="range" value="{{ request('max_price', 5000000) }}" min="0" max="10000000" step="100000">
                                </div>
                            </div>

                            <!-- ===== Đánh giá sao ===== -->
                            <div class="form-group">
                                <h5 class="mb-3">Đánh giá sao</h5>
                                @for($i = 5; $i >= 1; $i--)
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" name="stars[]" value="{{ $i }}" 
                                            id="star{{ $i }}" {{ in_array($i, request('stars', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="star{{ $i }}">
                                            <p class="rate mb-1">
                                                <span>
                                                    @for($j = 1; $j <= 5; $j++)
                                                        <i class="icon-star{{ $j <= $i ? '' : '-o' }}"></i>
                                                    @endfor
                                                </span>
                                            </p>
                                        </label>
                                    </div>
                                @endfor
                            </div>

                            <div class="form-group mt-3">
                                <input type="submit" value="Tìm kiếm" class="btn btn-primary py-3 px-5">
                                @if(request()->hasAny(['location','min_price','max_price','stars']))
                                    <a href="{{ route('tour') }}" class="btn btn-secondary py-3 px-5">Xóa tìm kiếm</a>
                                @endif
                            </div>

                        </div>
                    </form>
                </div>
            </div>

            <!-- Nội dung chính -->
            <div class="col-lg-9 ">
                <!-- Hiển thị thông báo kết quả tìm kiếm -->
                @if(request()->hasAny(['location','min_price','max_price','stars']))
                    <div class="alert alert-info mb-4">
                        <h5 class="mb-2">Kết quả tìm kiếm</h5>
                        <div class="search-criteria">
                            @if(request('location'))
                                <span class="badge badge-primary mr-2">Địa điểm: {{ request('location') }}</span>
                            @endif
                            @if(request('min_price') || request('max_price'))
                                <span class="badge badge-primary mr-2">
                                    Giá: 
                                    @if(request('min_price')) từ {{ number_format(request('min_price'),0,',','.') }} VNĐ @endif
                                    @if(request('max_price')) đến {{ number_format(request('max_price'),0,',','.') }} VNĐ @endif
                                </span>
                            @endif
                            @if(request('stars'))
                                <span class="badge badge-primary mr-2">
                                    Đánh giá: @foreach(request('stars') as $star) {{ $star }} sao{{ !$loop->last ? ',' : '' }} @endforeach
                                </span>
                            @endif
                        </div>
                    </div>
                @endif

                @if($tours->count() > 0)
                    <div class="row-tai">
                        @foreach ($tours as $tour)
                            <div class="col-md-4 ftco-animate">
                                <div class="destination-tai">
                                    <a href="{{ route('tourdetail',['id' => $tour->tourid]) }}" class="img img-2 d-flex justify-content-center align-items-center" style="background-image: url({{ asset('clients/images/gallery-tour/'.$tour->images[0]) }});">
                                        <div class="icon d-flex justify-content-center align-items-center">
                                            <span class="icon-search2"></span>
                                        </div>
                                    </a>
                                    <div class="text p-3">
                                        <div class="d-flex">
                                            <div class="one">
                                                <h3><a class="taianh" href="{{ route('tourdetail',['id' => $tour->tourid]) }}">{{ $tour->title }}</a></h3>
                                                <p class="rate">
                                                    @for($i = 1; $i <= 5; $i++)
                                                        <i class="icon-star{{ $i <= ($tour->rating ?? 4) ? '' : '-o' }}"></i>
                                                    @endfor
                                                    <span>{{ $tour->rating ?? 4 }} Rating</span>
                                                </p>
                                            </div>
                                        </div>
                                        <p>{{ Str::limit($tour->description ?? 'Far far away, behind the word mountains', 100) }}</p>
                                        <p class="days"><span>{{ $tour->time }}</span></p>
                                        <hr>
                                        <div class="two">
                                            <span class="price">{{ number_format($tour->priceAdult,0,',','.') }} VNĐ</span>
                                        </div>
                                        <p class="bottom-area d-flex">
                                            <span><i class="icon-map-o"></i> {{ $tour->destination }}</span> 
                                            <span class="ml-auto"><a href="{{ route('tourdetail',['id' => $tour->tourid]) }}">Đặt ngay</a></span>
                                        </p>
                                    </div>
                                </div>
                            </div>      
                        @endforeach                 
                    </div>
                @else
                    <div class="alert alert-warning text-center">
                        <h4>Không tìm thấy tour nào phù hợp</h4>
                        <p>Vui lòng thử lại với tiêu chí tìm kiếm khác.</p>
                        <a href="{{ route('tour') }}" class="btn btn-primary mt-2">Xem tất cả tour</a>
                    </div>
                @endif

                <!-- Phân trang -->
                @if($tours->hasPages())
                    <div class="row mt-5">
                        <div class="col text-center">
                            <div class="block-27">
                                <ul class="pagination justify-content-center">
                                    @if ($tours->onFirstPage())
                                        <li class="page-item disabled"><span class="page-link">&laquo;</span></li>
                                    @else
                                        <li class="page-item"><a class="page-link" href="{{ $tours->previousPageUrl() }}" rel="prev">&laquo;</a></li>
                                    @endif

                                    @foreach ($tours->getUrlRange(1, $tours->lastPage()) as $page => $url)
                                        @if ($page == $tours->currentPage())
                                            <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                                        @else
                                            <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                                        @endif
                                    @endforeach

                                    @if ($tours->hasMorePages())
                                        <li class="page-item"><a class="page-link" href="{{ $tours->nextPageUrl() }}" rel="next">&raquo;</a></li>
                                    @else
                                        <li class="page-item disabled"><span class="page-link">&raquo;</span></li>
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const minPriceRange = document.getElementById('min_price_range');
    const maxPriceRange = document.getElementById('max_price_range');
    const minPriceDisplay = document.getElementById('min_price_display');
    const maxPriceDisplay = document.getElementById('max_price_display');
    
    function updatePriceDisplay() {
        minPriceDisplay.value = parseInt(minPriceRange.value).toLocaleString();
        maxPriceDisplay.value = parseInt(maxPriceRange.value).toLocaleString();
        document.querySelector('input[name="min_price"]').value = minPriceRange.value;
        document.querySelector('input[name="max_price"]').value = maxPriceRange.value;
    }
    
    if (minPriceRange && maxPriceRange) {
        minPriceRange.addEventListener('input', updatePriceDisplay);
        maxPriceRange.addEventListener('input', updatePriceDisplay);
        updatePriceDisplay();
    }

    document.querySelectorAll('input[name="stars[]"]').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            document.getElementById('searchForm').submit();
        });
    });
});
</script>

@include('clients.blocks.footer')
