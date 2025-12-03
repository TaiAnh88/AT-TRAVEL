@include('clients.blocks.header')

<div class="hero-wrap js-fullheight" style="background-image: url({{ asset('clients/images/bg_2.jpg') }});">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-center justify-content-center" data-scrollax-parent="true">
      <div class="col-md-9 ftco-animate text-center" data-scrollax=" properties: { translateY: '70%' }">
        <p class="breadcrumbs" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">
          <span class="mr-2"><a href="{{route('home') }}">Trang chủ</a></span> <span>Đăng ký</span>
        </p>
        <h1 class="mb-3 bread" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">Tạo tài khoản</h1>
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
        <h5 class="modal-title fw-bold text-uppercase" id="exampleModalLabel">Đăng ký tài khoản</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <form id="registerForm" method="POST" action="{{ route('registration.store') }}" class="p-3">
          @csrf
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
          <div class="mb-3">
            <label for="fullname" class="form-label fw-bold text-uppercase text-black">Họ và tên</label>
            <input type="text" id="fullname" name="userName" class="form-control ps-3" placeholder="Nhập họ và tên" value="{{ old('userName') }}" required>
          </div>

          <div class="mb-3">
            <label for="email" class="form-label fw-bold text-uppercase text-black">Email</label>
            <input type="email" id="email" name="email" class="form-control ps-3" placeholder="Nhập địa chỉ email" {{ old('userName') }} required>
          </div>

          <div class="mb-3">
            <label for="password" class="form-label fw-bold text-uppercase text-black">Mật khẩu</label>
            <input type="password" id="password" name="passWord" class="form-control ps-3" placeholder="Nhập mật khẩu" required>
          </div>

          <div class="mb-3">
            <label for="password_confirmation" class="form-label fw-bold text-uppercase text-black">Xác nhận mật khẩu</label>
            <input type="password" id="password_confirmation" name="passWord_confirmation" class="form-control ps-3" placeholder="Nhập lại mật khẩu" required>
          </div>

          <div class="form-check mb-3">
            <input type="checkbox" class="form-check-input" id="agree" required>
            <label class="form-check-label text-black" for="agree">
              Tôi đồng ý với <a href="#" class="text-black border-bottom">Chính sách bảo mật</a>
            </label>
          </div>

          <div class="d-grid">
            <button type="submit" class="btn btn-primary btn-lg text-uppercase btn-rounded-none fs-6">
              Đăng ký ngay
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var myModalEl = document.getElementById('exampleModal');
    var myModal = new bootstrap.Modal(myModalEl);
    myModal.show();

    // Khi đóng modal, có thể chuyển hướng (nếu cần)
    myModalEl.addEventListener('hidden.bs.modal', function (event) {
        window.location.href = "{{ url('/') }}";
    });
});
</script>

@include('clients.blocks.footer')
