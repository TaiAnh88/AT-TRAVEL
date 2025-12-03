<footer class="ftco-footer ftco-bg-dark ftco-section">
      <div class="container">
        <div class="row mb-5">
          <div class="col-md">
            <div class="ftco-footer-widget mb-4">
              <h2 class="ftco-heading-2">AT Tour</h2>
              <p>Ở một nơi rất xa, phía sau những ngọn núi ngôn từ, cách xa các quốc gia Vokalia và Consonantia, có những văn bản mù mờ sinh sống.</p>
              <ul class="ftco-footer-social list-unstyled float-md-left float-lft mt-5">
                <li class="ftco-animate"><a href="#"><span class="icon-twitter"></span></a></li>
                <li class="ftco-animate"><a href="#"><span class="icon-facebook"></span></a></li>
                <li class="ftco-animate"><a href="#"><span class="icon-instagram"></span></a></li>
              </ul>
            </div>
          </div>
          <div class="col-md">
            <div class="ftco-footer-widget mb-4 ml-md-5">
              <h2 class="ftco-heading-2">Thông Tin</h2>
              <ul class="list-unstyled">
                <li><a href="#" class="py-2 d-block">Giới thiệu</a></li>
                <li><a href="#" class="py-2 d-block">Dịch vụ</a></li>
                <li><a href="#" class="py-2 d-block">Điều khoản và Điều kiện</a></li>
                <li><a href="#" class="py-2 d-block">Trở thành đối tác</a></li>
                <li><a href="#" class="py-2 d-block">Đảm bảo giá tốt nhất</a></li>
                <li><a href="#" class="py-2 d-block">Chính sách bảo mật</a></li>
              </ul>
            </div>
          </div>
          <div class="col-md">
             <div class="ftco-footer-widget mb-4">
              <h2 class="ftco-heading-2">Hỗ Trợ Khách Hàng</h2>
              <ul class="list-unstyled">
                <li><a href="#" class="py-2 d-block">Câu hỏi thường gặp</a></li>
                <li><a href="#" class="py-2 d-block">Phương thức thanh toán</a></li>
                <li><a href="#" class="py-2 d-block">Mẹo đặt phòng</a></li>
                <li><a href="#" class="py-2 d-block">Cách hoạt động</a></li>
                <li><a href="#" class="py-2 d-block">Liên hệ</a></li>
              </ul>
            </div>
          </div>
          <div class="col-md">
            <div class="ftco-footer-widget mb-4">
              <h2 class="ftco-heading-2">Bạn Có Thắc Mắc?</h2>
              <div class="block-23 mb-3">
                <ul>
                  <li><span class="icon icon-map-marker"></span><span class="text">203 Fake St. Mountain View, San Francisco, California, USA</span></li>
                  <li><a href="#"><span class="icon icon-phone"></span><span class="text">+2 392 3929 210</span></a></li>
                  <li><a href="#"><span class="icon icon-envelope"></span><span class="text">info@yourdomain.com</span></a></li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      
        </div>
      </div>
    </footer>
    
  

  <!-- loader -->
  <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px"><circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee"/><circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00"/></svg></div>


  <script src="{{ asset('clients/js/jquery.min.js') }}"></script>
  <script src="{{ asset('clients/js/jquery-migrate-3.0.1.min.js') }}"></script>
  <script src="{{ asset('clients/js/popper.min.js') }}"></script>
  <script src="{{ asset('clients/js/bootstrap.min.js') }}"></script>
  <script src="{{ asset('clients/js/jquery.easing.1.3.js') }}"></script>
  <script src="{{ asset('clients/js/jquery.waypoints.min.js') }}"></script>
  <script src="{{ asset('clients/js/jquery.stellar.min.js') }}"></script>
  <script src="{{ asset('clients/js/owl.carousel.min.js') }}"></script>
  <script src="{{ asset('clients/js/jquery.magnific-popup.min.js') }}"></script>
  <script src="{{ asset('clients/js/aos.js') }}"></script>
  <script src="{{ asset('clients/js/jquery.animateNumber.min.js') }}"></script>
  <script src="{{ asset('clients/js/bootstrap-datepicker.js') }}"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.js"></script>
  <script src="{{ asset('clients/js/scrollax.min.js') }}"></script>
  
  <script src="{{ asset('clients/js/main.js') }}"></script>
    <!-- jQuery & Owl Carousel JS -->

<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<script>
$(document).ready(function(){
    $('.js-owl-slider').owlCarousel({
        loop: true,
        margin: 20,
        nav: true,
        dots: true,
        autoplay: true,
        autoplayTimeout: 5000,
        autoplayHoverPause: true,
        responsive: {
            0: {
                items: 1
            },
            576: {
                items: 2
            },
            768: {
                items: 3
            },
            992: {
                items: 4
            },
            1200: {
                items: 5
            }
        }
    });
});
function initMap() {
    var map = new google.maps.Map(document.getElementById('map'), {
        zoom: 14,
        center: { lat: 21.0278, lng: 105.8342 } // Hà Nội
    });

    new google.maps.Marker({
        position: { lat: 21.0278, lng: 105.8342 },
        map: map
    });
}
</script>
<script async defer src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAP_KEY') }}&callback=initMap"></script>

  </body>
</html>