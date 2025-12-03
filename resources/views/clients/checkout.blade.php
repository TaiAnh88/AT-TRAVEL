@include('clients.blocks.header')

    <div class="booking wcm">
        <div class="booking__ttl">Tổng Quan Về Chuyến Đi</div>
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @if(isset($tourDetail) && $tourDetail)
        <form method="POST" class="c-wrap contactform" id="contactform" action="{{ route('checkout.store') }}" name="contactform">
            @csrf
            <input type="hidden" name="tourid" value="{{ $tourDetail->tourid }}">
            
            <div class="c-wrap__cont">
                <!-- Thong tin lien lac -->
                
                <div class="etrInput etrInput--infoCtc">
                    <div class="etrInput__ttl">Thông Tin Liên Lạc</div>
                    <div class="etrInput__cont">
                        <div class="etrInput__flex">
                            <div class="col50 grInput">
                                <p class="grInput__label">Họ và tên<em>*</em></p>
                                <div class="grInput__value">
                                    <input type="text" class="text" placeholder="Nhập Họ và tên" name="username" value="{{ session('user')['name'] ?? '' }}" required>
                                </div>
                            </div>
                            <div class="col50 grInput">
                                <p class="grInput__label">Email<em>*</em></p>
                                <div class="grInput__value">
                                    <input type="email" class="text" placeholder="sample@gmail.com" name="email" value="{{ session('user')['email'] ?? '' }}" required>
                                </div>
                            </div>
                            <div class="col50 grInput">
                                <p class="grInput__label">Số điện thoại<em>*</em></p>
                                <div class="grInput__value">
                                    <input type="tel" class="text" placeholder="Nhập số điện thoại liên hệ" name="tel" required>
                                </div>
                            </div>
                            <div class="col50 grInput">
                                <p class="grInput__label">Địa chỉ<em>*</em></p>
                                <div class="grInput__value">
                                    <input type="text" class="text" placeholder="Nhập địa chỉ liên hệ" name="dia_chi" required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Hanh khach -->
                <div class="etrInput etrInput--passenger">
                    <div class="etrInput__ttl">Hành Khách</div>
                    <div class="etrInput__cont">
                        <input type="hidden" name="so_hanh_khach" value="0">
                        <div class="etrInput__flex">
                            <div class="col50 grInput grInput--flex">
                                <div class="grInput__ttl grInput__label">
                                Người lớn
                                <p class="note">({{ number_format($tourDetail->priceAdult, 0, ',', '.') }} VNĐ/người)</p>
                            </div>
                            <div class="grInput__number">
                                <p class="btn-tai btn--sub" data-type="adult">-</p>
                                <input type="number" class="number" name="loai_khach0" value="1" min="1" readonly data-price="{{ $tourDetail->priceAdult }}">
                                <p class="btn-tai btn--add" data-type="adult">+</p>
                            </div>
                            </div>
                            <div class="col50 grInput grInput--flex">
                                <div class="grInput__ttl grInput__label">
                                Trẻ em
                                <p class="note">(2 - 11 tuổi) - {{ number_format($tourDetail->priceChild, 0, ',', '.') }} VNĐ/trẻ</p>
                            </div>
                            <div class="grInput__number">
                                <p class="btn-tai btn--sub" data-type="child">-</p>
                                <input type="number" class="number" name="loai_khach1" value="0" min="0" readonly data-price="{{ $tourDetail->priceChild }}">
                                <p class="btn-tai btn--add" data-type="child">+</p>
                            </div>
                            </div>
                            
                        </div>
                    </div>
                </div>

                <!-- Thong tin khach hang -->
                <div class="etrInput etrInput--info">
                    <div class="etrInput__ttl">Thông Tin Hành Khách</div>
                    <div class="etrInput__cont">
                        <div style="margin-bottom: 10px; font-size: 14px;">Quý khách có ghi chú lưu ý gì, hãy nói với chúng tôi!</div>
                        <div class="bgBabyBlue">
                            <ul class="grChkbox">
                                <li>
                                    <label for="note0" class="chkBox chkBox--square">
                                        <input type="checkbox" name="note[]" id="note0" value="Hút thuốc">
                                        <span class="chkmark">Hút thuốc</span>
                                    </label>
                                </li>
                                <li>
                                    <label for="note1" class="chkBox chkBox--square">
                                        <input type="checkbox" name="note[]" id="note1" value="Phòng tầng cao">
                                        <span class="chkmark">Phòng tầng cao</span>
                                    </label>
                                </li>
                                <li>
                                    <label for="note2" class="chkBox chkBox--square">
                                        <input type="checkbox" name="note[]" id="note2" value="Trẻ em hiếu động">
                                        <span class="chkmark">Trẻ em hiếu động</span>
                                    </label>
                                </li>
                                <li>
                                    <label for="note3" class="chkBox chkBox--square">
                                        <input type="checkbox" name="note[]" id="note3" value="Ăn chay">
                                        <span class="chkmark">Ăn chay</span>
                                    </label>
                                </li>
                                <li>
                                    <label for="note4" class="chkBox chkBox--square">
                                        <input type="checkbox" name="note[]" id="note4" value="Có người khuyết tật">
                                        <span class="chkmark">Có người khuyết tật</span>
                                    </label>
                                </li>
                                <li>
                                    <label for="note5" class="chkBox chkBox--square">
                                        <input type="checkbox" name="note[]" id="note5" value="Phụ nữ có thai">
                                        <span class="chkmark">Phụ nữ có thai</span>
                                    </label>
                                </li>
                            </ul>
                            <div class="grInput">
                                <div class="grInput__value">
                                    <textarea name="message" class="text" placeholder="Ghi chú thêm" rows="3"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="privacy">
                    <div class="privacy__txt">Bằng cách nhấp chuột vào nút "ĐỒNG Ý" dưới đây, Khách hàng đồng ý rằng các Điều kiện điều khoản này sẽ được áp dụng. Vui lòng đọc kỹ Điều kiện điều khoản trước khi lựa chọn sử dụng dịch vụ của AT Tour.</div>
                    <div class="privacy__check">
                        <label for="agree" class="chkBox chkBox--square">
                            <input type="checkbox" name="agree" id="agree" required>
                            <span class="chkmark"></span>
                        </label>
                        <div class="txt">Tôi đã đọc và đồng ý với <a href="#" target="_blank">Điều khoản thanh toán</a></div>
                    </div>
                </div>

                <!-- Thanh toan -->
                <div class="etrInput etrInput--payment">
                    <div class="etrInput__ttl">Phương Thức Thanh Toán</div>
                    <div class="etrInput__cont">
                        <ul class="payment-opt">
                            <li>
                                <label for="payment01" class="chkBox chkBox--square">
                                    <input type="radio" name="payment" id="payment01" value="Thanh toán tại văn phòng" required>
                                    <span class="chkmark"><i class="paymentIco">🏢</i>Thanh toán tại văn phòng</span>
                                </label>
                                <div class="payment-note">
                                    <p class="title">Thanh toán trực tiếp tại</p>
                                    <ul class="lst">
                                        <li>
                                            <p class="ttl">Văn phòng HCM</p>
                                            <p class="add add--location">123 Nguyễn Huệ, Quận 1, TP.HCM</p>
                                            <p class="add add--calendar">Từ thứ hai - Thứ bảy (8:00 - 17:30)</p>
                                        </li>
                                        <li>
                                            <p class="ttl">Văn phòng Hà Nội</p>
                                            <p class="add add--location">45 Tràng Tiền, Hoàn Kiếm, Hà Nội</p>
                                            <p class="add add--calendar">Từ thứ hai - Thứ bảy (8:00 - 17:30)</p>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <li>
                                <label for="payment02" class="chkBox chkBox--square">
                                    <input type="radio" name="payment" id="payment02" value="Thu tiền tại nhà" required>
                                    <span class="chkmark"><i class="paymentIco">🏠</i>Thu tiền tại nhà</span>
                                </label>
                            </li>
                            <li>
                                <label for="payment03" class="chkBox chkBox--square">
                                    <input type="radio" name="payment" id="payment03" value="Chuyển khoản" required>
                                    <span class="chkmark"><i class="paymentIco">🏦</i>Chuyển khoản ngân hàng</span>
                                </label>
                            </li>
                            <li>
                                <label for="payment04" class="chkBox chkBox--square">
                                    <input type="radio" name="payment" id="payment04" value="Thanh toán online" required>
                                    <span class="chkmark"><i class="paymentIco">💳</i>Thanh toán online</span>
                                </label>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="c-wrap__side">
                <div class="box-fixed">
                    <div class="tour-choosen">
                        <div class="c-code">
                            <p class="ttl">Mã tour: </p>
                            <p class="txt">{{ $tourDetail->tourid ?? $tourDetail->id }}</p>
                            
                        </div>
                        <div class="title">{{ $tourDetail->title }}</div>
                        <div class="from-to">
                            <p class="from">{{ $tourDetail->startDate }}</p>
                            <p class="to">{{ $tourDetail->endDate }}</p>
                        </div>
                        <div class="tbl js-booking">
                            <div class="row" data-type="loai_khach0" data-name="Người lớn">
                                <p class="ttl">Người lớn:</p>
                                <div class="txt js-price-item" data-type="adult">
                                <p class="number">1</p>
                                <p class="price">{{ number_format($tourDetail->priceAdult, 0, ',', '.') }} VNĐ</p>
                            </div>
                            </div>
                            <div class="row" data-type="loai_khach1" data-name="Trẻ em">
                                <p class="ttl">Trẻ em:</p>
                                <div class="txt js-price-item" data-type="child">
                                <p class="number">0</p>
                                <p class="price">0 VNĐ</p>
                            </div>
                            </div>
                            
                            <div class="row row--red">
                                <p class="ttl">Tổng cộng:</p>
                                <div class="txt">
                                    <div class="c-price"><i class="js-total-price">{{ number_format($tourDetail->priceAdult, 0, ',', '.') }}</i><em>VNĐ</em></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button id="btnConfirm" type="submit" class="c-btn c-btn--red "><span>Xác nhận và thanh toán</span></button>
                </div>
            </div>
        </form>
        @else
            <div class="alert alert-danger">
                Không tìm thấy thông tin tour. Vui lòng quay lại trang tour và thử lại.
            </div>
        @endif
    </div>
@if(isset($tourDetail) && $tourDetail)
    <script>
document.addEventListener('DOMContentLoaded', function() {
    // Passenger counter functionality
    const counters = document.querySelectorAll('.grInput__number');
    
    counters.forEach(counter => {
        const subBtn = counter.querySelector('.btn--sub');
        const addBtn = counter.querySelector('.btn--add');
        const numberInput = counter.querySelector('.number');
        const passengerType = subBtn.getAttribute('data-type');
        
        subBtn.addEventListener('click', function() {
            let currentValue = parseInt(numberInput.value);
            if (currentValue > (passengerType === 'adult' ? 1 : 0)) {
                numberInput.value = currentValue - 1;
                updateTotalPrice();
            }
        });
        
        addBtn.addEventListener('click', function() {
            let currentValue = parseInt(numberInput.value);
            numberInput.value = currentValue + 1;
            updateTotalPrice();
        });
    });
    
    // Update total price function
    function updateTotalPrice() {
        let total = 0;
        
        // Cập nhật số lượng và tính tổng
        const adultCount = parseInt(document.querySelector('input[name="loai_khach0"]').value);
        const childCount = parseInt(document.querySelector('input[name="loai_khach1"]').value);
        
        const adultPrice = {{ $tourDetail->priceAdult }};
        const childPrice = {{ $tourDetail->priceChild }};
        
        total = (adultCount * adultPrice) + (childCount * childPrice);
        
        // Update individual row displays
        document.querySelector('.js-price-item[data-type="adult"] .number').textContent = adultCount;
        document.querySelector('.js-price-item[data-type="adult"] .price').textContent = (adultCount * adultPrice).toLocaleString('vi-VN') + ' VNĐ';
        
        document.querySelector('.js-price-item[data-type="child"] .number').textContent = childCount;
        document.querySelector('.js-price-item[data-type="child"] .price').textContent = (childCount * childPrice).toLocaleString('vi-VN') + ' VNĐ';
        
        // Update total display
        document.querySelector('.js-total-price').textContent = total.toLocaleString('vi-VN');
        
        // Enable/disable submit button
        const submitBtn = document.getElementById('btnConfirm');
        if (adultCount > 0) {
            submitBtn.classList.remove('disabled');
        } else {
            submitBtn.classList.add('disabled');
        }
    }
    
    // Form submission
    document.getElementById('contactform').addEventListener('submit', function(e) {
        const adultCount = parseInt(document.querySelector('input[name="loai_khach0"]').value);
        if (adultCount < 1) {
            e.preventDefault();
            alert('Vui lòng chọn ít nhất 1 người lớn.');
            return false;
        }
        
        // Hiển thị loading
        const submitBtn = document.getElementById('btnConfirm');
        submitBtn.innerHTML = '<span>Đang xử lý...</span>';
        submitBtn.disabled = true;
    });
    
    // Initialize total price
    updateTotalPrice();
});
</script>
@endif
@include('clients.blocks.footer')