@include('clients.blocks.header')
 <div class="hero-wrap js-fullheight" style="background-image: url({{ asset('clients/images/bg_2.jpg') }});">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-center justify-content-center" data-scrollax-parent="true">
          <div class="col-md-9 ftco-animate text-center" data-scrollax=" properties: { translateY: '70%' }">
            <p class="breadcrumbs" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }"><span class="mr-2"><a href="index.html">Trang chủ</a></span> <span>Đăng nhập</span></p>
            <h1 class="mb-3 bread" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">Đăng nhập</h1>
          </div>
        </div>
      </div>
    </div>

              <!-- Modal -->
              <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                aria-hidden="true">
                <div class="modal-dialog-ok">
                  <div class="modal-content-ok">
                    <div class="modal-header-ok">
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body-ok">
                      <!-- Hiển thị thông báo lỗi -->
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Hiển thị thông báo thành công -->
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif
                      <div class="tabs-listing mt-4">
                        <nav>
                          <div class="nav nav-tabs d-flex justify-content-center border-0" id="nav-tab" role="tablist">
                            <button class="btn btn-outline-primary text-uppercase me-3 active" id="nav-sign-in-tab"
                              data-bs-toggle="tab" data-bs-target="#nav-sign-in" type="button" role="tab"
                              aria-controls="nav-sign-in" aria-selected="true">Đăng nhập</button>

                          </div>
                        </nav>
                        <div class="tab-content" id="nav-tabContent">
                          <div class="tab-pane fade active show" id="nav-sign-in" role="tabpanel"
                            aria-labelledby="nav-sign-in-tab">
                            <form method="POST" action="{{ route('login.post') }}" class="form-group flex-wrap p-3">
                              @csrf
                              <div class="form-input col-lg-12 my-4">
                                <label class="form-label fw-bold text-uppercase text-black">Email</label>
                                <input type="email" name="email" class="form-control ps-3" placeholder="Email" required>
                                 @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                              </div>
                              <div class="form-input col-lg-12 my-4">
                                <label class="form-label fw-bold text-uppercase text-black">Mật khẩu</label>
                                <input type="password" name="passWord" class="form-control ps-3" placeholder="Password" required>
                                 @error('passWord')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                              </div>
                              <div class="d-grid my-3">
                                <button type="submit" class="btn btn-primary btn-lg btn-dark text-uppercase fs-6">Đăng nhập</button>
                              </div>
                              <div class="text-center">
                                    <p class="text-black">Chưa có tài khoản? 
                                        <a href="{{ route('registration') }}" class="text-primary">Đăng ký ngay</a>
                                    </p>
                                </div>
                            </form>
                          </div>
                          
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <script>
    // Chờ cho đến khi tài liệu HTML được tải xong
    document.addEventListener('DOMContentLoaded', function () {
        // Lấy Modal element
        var myModalEl = document.getElementById('exampleModal');
        
        // Khởi tạo đối tượng Modal của Bootstrap
        var myModal = new bootstrap.Modal(myModalEl);

        
        // Hiển thị Modal
        myModal.show();
        
        // Tùy chọn: Để Modal tự đóng khi người dùng nhấn nút ESC
        myModalEl.addEventListener('hidden.bs.modal', function (event) {
            // Chuyển hướng người dùng về trang chủ hoặc trang khác khi Modal đóng
            window.location.href = "{{ url('/') }}"; 
        });
    });
</script>
@include('clients.blocks.footer')