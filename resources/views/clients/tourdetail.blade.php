@include('clients.blocks.header')

<section class="page-banner-two rel z-1">
        <div class="container-fluid">
            <hr class="mt-0">
            <div class="container">
                <div class="banner-inner pt-15 pb-25">
                    <h2 class="page-title mb-10 aos-init aos-animate" data-aos="fade-left" data-aos-duration="1500" data-aos-offset="50">
                        {{ $tourDetail->title }}
                    </h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-20 aos-init aos-animate" 
                            data-aos="fade-right" 
                            data-aos-delay="200" 
                            data-aos-duration="1500" 
                            data-aos-offset="50">
                            <li class="breadcrumb-item">
                                <a href="{{ route('home') }}">Trang chủ</a>  
                            </li>
                            <li class="breadcrumb-item active">Chi tiết Tour</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>
<div class="page-wrapper">
        <div class="tour-gallery">
            <div class="container-fluid">
                <div class="row gap-10 justify-content-center rel">
                    <div class="col-lg-4 col-md-6">
                        <div class="gallery-item">
                            <img src="{{ asset('clients/images/gallery-tour/'.$tourDetail->images[0].'') }}" alt="Destination">
                        </div>


                        <div class="gallery-item">
                            <img src="{{ asset('clients/images/gallery-tour/'.$tourDetail->images[1].'') }}" alt="Destination">
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="gallery-item between">
                            <img src="{{ asset('clients/images/gallery-tour/'.$tourDetail->images[2].'') }}" alt="Destination">
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="gallery-item">
                            <img src="{{ asset('clients/images/gallery-tour/'.$tourDetail->images[3].'') }}" alt="Destination">
                        </div>
                        <div class="gallery-item">
                            <img src="{{ asset('clients/images/gallery-tour/'.$tourDetail->images[4].'') }}" alt="Destination">
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>

        <!-- Tour Header -->
        <section class="tour-header-area pt-70 rel z-1">
            <div class="container">
                <div class="row justify-content-between">
                    <div class="col-xl-6 col-lg-7">
                        <div class="tour-header-content mb-15">
                            <span class="location d-inline-block mb-10">
                                <i class="fal fa-map-marker-alt"></i> {{ $tourDetail->destination }}
                            </span>
                            <div class="section-title pb-5">
                                <h2>{{ $tourDetail->title }}</h2>
                            </div>
                            <div class="ratting">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                                <span>(18 đánh giá)</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-5 text-lg-end">
                        <div class="tour-header-social mb-10">
                            <a href="#"><i class="far fa-share-alt"></i> Chia sẻ</a>
                            <a href="#"><i class="fas fa-heart"></i> Yêu thích</a>
                        </div>
                    </div>
                </div>
                <hr class="mt-50 mb-70">
            </div>
        </section>

        <!-- Tour Details -->
        <section class="tour-details-page pb-100">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="tour-details-content">
                            <h3>Khám Phá Tours</h3>
                            <p>{!! $tourDetail->description !!}</p>
                            
                            <div class="row pb-55">
                                <div class="col-md-6">
                                    <div class="tour-include-exclude mt-30">
                                        <h5>Dịch vụ bao gồm</h5>
                                        <ul class="list-style-one check mt-25">
                                            <li><i class="far fa-check"></i> Vé máy bay khứ hồi</li>
                                            <li><i class="far fa-check"></i> Khách sạn 3-4 sao</li>
                                            <li><i class="far fa-check"></i> Ăn uống theo chương trình</li>
                                            <li><i class="far fa-check"></i> Xe đưa đón tham quan</li>
                                            <li><i class="far fa-check"></i> Hướng dẫn viên tiếng Việt</li>
                                            <li><i class="far fa-check"></i> Bảo hiểm du lịch</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="tour-include-exclude mt-30">
                                        <h5>Dịch vụ không bao gồm</h5>
                                        <ul class="list-style-one mt-25">
                                            <li><i class="far fa-times"></i> Chi phí cá nhân</li>
                                            <li><i class="far fa-times"></i> Phí visa Đài Loan</li>
                                            <li><i class="far fa-times"></i> Tip cho HDV và tài xế</li>
                                            <li><i class="far fa-times"></i> Đồ uống trong bữa ăn</li>
                                            <li><i class="far fa-times"></i> Phụ thu phòng đơn</li>
                                            <li><i class="far fa-times"></i> Thuế VAT</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            
                            <h3>Hoạt động</h3>
                            <div class="tour-activities mt-30 mb-45">
                                <div class="tour-activity-item">
                                    <i class="fas fa-hiking"></i>
                                    <b>Tham quan</b>
                                </div>
                                <div class="tour-activity-item">
                                    <i class="fas fa-utensils"></i>
                                    <b>Ẩm thực</b>
                                </div>
                                <div class="tour-activity-item">
                                    <i class="fas fa-shopping-bag"></i>
                                    <b>Mua sắm</b>
                                </div>
                                <div class="tour-activity-item">
                                    <i class="fas fa-camera"></i>
                                    <b>Chụp ảnh</b>
                                </div>
                                <div class="tour-activity-item">
                                    <i class="fas fa-mountain"></i>
                                    <b>Leo núi</b>
                                </div>
                                <div class="tour-activity-item">
                                    <i class="fas fa-tree"></i>
                                    <b>Khám phá rừng</b>
                                </div>
                                <div class="tour-activity-item">
                                    <i class="fas fa-theater-masks"></i>
                                    <b>Văn hóa</b>
                                </div>
                                <div class="tour-activity-item">
                                    <i class="fas fa-spa"></i>
                                    <b>Thư giãn</b>
                                </div>
                            </div>
                            
                            <h3>Lịch trình</h3>
                            <div class="accordion-two mt-25 mb-60 accordion">
                                @php
                                    $day = 1;
                                @endphp
                                @foreach($tourDetail->timeline as $timeline)
                                    <div class="accordion-item">
                                        <h5 class="accordion-header">
                                            <button class="accordion-button" aria-expanded="true" type="button" data-bs-target="#collapseTwo{{$timeline->timeLineid}}">
                                                
                                                Ngày {{ $day++ }} - {{ $timeline->title }}
                                                <span class="accordion-icon">
                                                    <i class="fas fa-chevron-down"></i> <!-- Icon Font Awesome -->
                                                </span>
                                            </button>
                                        </h5>
                                        <div id="collapseTwo{{ $timeline->timeLineid }}}" class="collapse show">
                                            <div class="accordion-body">
                                                <p>{{ $timeline->description }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                                
                            </div>
                            
                            <h3>Đánh giá từ khách hàng</h3>
                            <div class="clients-reviews bgc-black mt-30 mb-60">
                                <div class="left">
                                    <b>4.8</b>
                                    <span>(18 reviews)</span>
                                    <div class="ratting">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star-half-alt"></i>
                                    </div>
                                </div>
                                <div class="right">
                                    <div class="ratting-item">
                                        <span class="title">Dịch vụ</span>
                                        <span class="line"><span style="width: 90%;"></span></span>
                                        <div class="ratting">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star-half-alt"></i>
                                        </div>
                                    </div>
                                    <div class="ratting-item">
                                        <span class="title">Hướng dẫn viên</span>
                                        <span class="line"><span style="width: 85%;"></span></span>
                                        <div class="ratting">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="far fa-star"></i>
                                        </div>
                                    </div>
                                    <div class="ratting-item">
                                        <span class="title">Giá cả</span>
                                        <span class="line"><span style="width: 80%;"></span></span>
                                        <div class="ratting">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="far fa-star"></i>
                                        </div>
                                    </div>
                                    <div class="ratting-item">
                                        <span class="title">An toàn</span>
                                        <span class="line"><span style="width: 95%;"></span></span>
                                        <div class="ratting">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                        </div>
                                    </div>
                                    <div class="ratting-item">
                                        <span class="title">Ẩm thực</span>
                                        <span class="line"><span style="width: 85%;"></span></span>
                                        <div class="ratting">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="far fa-star"></i>
                                        </div>
                                    </div>
                                    <div class="ratting-item">
                                        <span class="title">Khách sạn</span>
                                        <span class="line"><span style="width: 80%;"></span></span>
                                        <div class="ratting">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="far fa-star"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <h3>Bình luận của khách hàng</h3>
                            <div class="comments mt-30 mb-60">
                                @forelse($reviews as $review)
                                    <div class="comment-body">
                                        <div class="author-thumb">
                                            <img src="https://i.pravatar.cc/100?u={{ $review->userid }}" alt="Author">
                                        </div>
                                        <div class="content">
                                            <h6>{{ $review->user->userName ?? 'Người dùng ẩn danh' }}</h6>
                                            <div class="ratting">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <i class="{{ $i <= $review->rating ? 'fas' : 'far' }} fa-star"></i>
                                                @endfor
                                            </div>
                                            <span class="time">{{ date('d/m/Y H:i', strtotime($review->timestamp)) }}</span>
                                            <p>{{ $review->comment }}</p>
                                        </div>
                                    </div>
                                @empty
                                    <p>Chưa có đánh giá nào cho tour này.</p>
                                @endforelse
                            </div>

                            
                            <h3>Thêm đánh giá</h3>

                            @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif

                           @if(!session()->has('user'))
                                <div class="alert alert-warning">Vui lòng <a href="{{ route('login') }}">đăng nhập</a> để đánh giá tour.</div>
                            @else
                            <form action="{{ route('tour.review.store', $tourDetail->tourid) }}" method="POST" class="comment-form bgc-lighter z-1 rel mt-30">
                                @csrf
                                <div class="form-group">
                                    <label>Chọn số sao:</label>
                                    <select name="rating" class="form-control" required>
                                        <option value="5">⭐⭐⭐⭐⭐ - Rất tốt</option>
                                        <option value="4">⭐⭐⭐⭐ - Tốt</option>
                                        <option value="3">⭐⭐⭐ - Trung bình</option>
                                        <option value="2">⭐⭐ - Kém</option>
                                        <option value="1">⭐ - Tệ</option>
                                    </select>
                                </div>
                                <div class="form-group mt-3">
                                    <label for="comment">Bình luận</label>
                                    <textarea id="comment" name="comment" class="form-control" rows="5" required></textarea>
                                </div>
                                <div class="form-group mt-3">
                                    <button type="submit" class="theme-btn bgc-secondary style-two">
                                        <span data-hover="Gửi đánh giá">Gửi đánh giá</span>
                                        <i class="fal fa-arrow-right"></i>
                                    </button>
                                </div>
                            </form>
                            @endif

                        </div>
                    </div>
                    
                    <!-- Sidebar -->
                    <div class="col-lg-4 col-md-8 col-sm-10 rmt-75">
                        <div class="blog-sidebar tour-sidebar">
                            <div class="widget widget-booking">
                                <h5 class="widget-title">Đặt Tour</h5>
                                 
                               @if(session()->has('user'))
                                    {{-- Nếu đã đăng nhập --}}
                                    <form action="{{ route('checkout', ['id' => $tourDetail->tourid]) }}" method="GET">
                                        @csrf
                                        <div class="date mb-25">
                                            <b>Ngày bắt đầu</b>
                                            <input type="date" value="{{$tourDetail->startDate }}" disabled>
                                        </div>
                                        <hr>
                                        <div class="date mb-25">
                                            <b>Ngày kết thúc</b>
                                            <input type="date" value="{{ $tourDetail->endDate }}" disabled>
                                        </div>
                                        <hr>
                                        <div class="time py-5">
                                            <b>Thời gian :</b>
                                            <p name="time">{{ $tourDetail->time }}</p>
                                        </div>
                                        <hr class="mb-25">
                                        <h6>Vé:</h6>
                                        <ul class="tickets clearfix">
                                            <li>Người lớn <span class="price">{{ number_format($tourDetail->priceAdult,0,',','.') }} VNĐ</span></li>
                                            <li>Trẻ em <span class="price">{{ number_format($tourDetail->priceChild,0,',','.') }} VNĐ</span></li>
                                        </ul>
                                        <hr class="mb-25">
                                        
                                        <button type="submit" class="theme-btn style-two w-100 mt-15 mb-5">
                                            Đặt ngay <i class="fal fa-arrow-right"></i>
                                        </button>
                                        
                                        <div class="text-center">
                                            <a href="{{ route('contact') }}">Bạn cần trợ giúp không?</a>
                                        </div>
                                    </form>
                                @else
                                    {{-- Nếu chưa đăng nhập --}}
                                    <div class="date mb-25">
                                        <b>Ngày bắt đầu</b>
                                        <input type="date" value="{{$tourDetail->startDate }}" disabled>
                                    </div>
                                    <hr>
                                    <div class="date mb-25">
                                        <b>Ngày kết thúc</b>
                                        <input type="date" value="{{ $tourDetail->endDate }}" disabled>
                                    </div>
                                    <hr>
                                    <div class="time py-5">
                                        <b>Thời gian :</b>
                                        <p name="time">{{ $tourDetail->time }}</p>
                                    </div>
                                    <hr class="mb-25">
                                    <h6>Vé:</h6>
                                    <ul class="tickets clearfix">
                                        <li>Người lớn <span class="price">{{ number_format($tourDetail->priceAdult,0,',','.') }} VNĐ</span></li>
                                        <li>Trẻ em <span class="price">{{ number_format($tourDetail->priceChild,0,',','.') }} VNĐ</span></li>
                                    </ul>
                                    <hr class="mb-25">
                                    
                                    <a href="{{ route('login') }}" class="theme-btn style-two w-100 mt-15 mb-5" style="text-decoration: none; display: block;">
                                        Đăng nhập để đặt tour <i class="fal fa-arrow-right"></i>
                                    </a>
                                    
                                    <div class="text-center">
                                        <a href="{{ route('contact') }}">Bạn cần trợ giúp không?</a>
                                    </div>
                                @endif
                                
                            </div>

                            
                            <div class="widget widget-contact">
                                <h5 class="widget-title">Cần hỗ trợ?</h5>
                                <ul class="list-style-one">
                                    <li><i class="far fa-envelope"></i> <a href="mailto:info@travelviet.com">info@travelviet.com</a></li>
                                    <li><i class="far fa-phone-volume"></i> <a href="tel:19001234">1900 1234</a></li>
                                </ul>
                            </div>
                            
                            <div class="widget widget-cta">
                                <div class="content text-white">
                                    <span class="h6">Khám phá thế giới</span>
                                    <h3>Điểm đến tốt nhất</h3>
                                    <a class="theme-btn style-two bgc-secondary" href="tour-grid">
                                        <span data-hover="Khám phá ngay">Khám phá ngay</span>
                                        <i class="fal fa-arrow-right"></i>
                                    </a>
                                </div>
                                <div class="image">
                                    <img src="https://via.placeholder.com/150x150/ffffff/ff7e5f?text=Travel" alt="CTA">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Newsletter -->
        <section class="newsletter-three bgc-primary py-100 rel z-1">
            <div class="container container-1500">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="newsletter-content-part text-white rmb-55">
                            <div class="section-title counter-text-wrap mb-45">
                                <h2>Đăng ký nhận tin để nhận ưu đãi & mẹo du lịch</h2>
                                <p>Hơn <span class="count-text plus">34,500</span> trải nghiệm phổ biến bạn sẽ nhớ mãi</p>
                            </div>
                            <form class="newsletter-form mb-15" action="#">
                                <input id="news-email" placeholder="Địa chỉ email" type="email">
                                
                                   <button type="submit" class="theme-btn bgc-secondary style-two">
                                        <span data-hover="Đăng ký">Đăng ký</span>
                                        <i class="fal fa-arrow-right"></i>
                                    </button> 
                                
                                
                            </form>
                            <p>Không yêu cầu thẻ tín dụng. Không ràng buộc</p>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="newsletter-image-part bgs-cover" style="background-image: url('https://images.unsplash.com/photo-1488646953014-85cb44e25828?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80');"></div>
                    </div>
                </div>
            </div>
        </section>
        
        @include('clients.blocks.footer')
</div>
    <script>
        // Accordion functionality
        document.querySelectorAll('.accordion-header button').forEach(button => {
            button.addEventListener('click', () => {
                const item = button.closest('.accordion-item');
                const isActive = item.classList.contains('active');
                
                // Close all accordion items
                document.querySelectorAll('.accordion-item').forEach(el => {
                    el.classList.remove('active');
                    el.querySelector('.collapse').classList.remove('show');
                    el.querySelector('.accordion-button').setAttribute('aria-expanded', 'false');
                });
                
                // Open clicked item if it wasn't active
                if (!isActive) {
                    item.classList.add('active');
                    item.querySelector('.collapse').classList.add('show');
                    button.setAttribute('aria-expanded', 'true');
                }
            });
        });
        
    
    
        
        
    </script>


     