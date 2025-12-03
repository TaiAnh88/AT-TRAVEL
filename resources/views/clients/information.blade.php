@include('clients.blocks.header')

<div class="container-tai">
    <header><h1>Cập Nhật Thông Tin Cá Nhân</h1></header>

    <div class="content-tai">
        <div class="profile-section">
            <!-- Avatar -->
            <div class="profile-picture">
                <img id="avatarPreview" src="{{ Auth::user()->avatar ? Storage::url(Auth::user()->avatar) : 'https://via.placeholder.com/150' }}" class="profile-img">
                <input type="file" id="avatarInput" accept="image/*" style="display:none;">
                <button type="button" class="btn-taianh">Chọn ảnh mới</button>
            </div>

            <!-- Change password -->
            <div class="password-section">
                <h2 class="section-title">Thay Đổi Mật Khẩu</h2>
                <form id="passwordForm">
                    @csrf
                    <div class="form-group">
                        <label>Mật khẩu hiện tại</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Mật khẩu mới</label>
                        <input type="password" name="new_password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Xác nhận mật khẩu</label>
                        <input type="password" name="new_password_confirmation" class="form-control" required>
                    </div>
                    <button class="save-btn" type="submit">Đổi mật khẩu</button>
                </form>
            </div>
        </div>

        <!-- Profile info -->
        <div class="details-section">
            <div class="account-details">
                <form id="profileForm">
                    @csrf
                    <h2 class="section-title">Thông tin tài khoản</h2>
                    <div class="form-group">
                        <label>Họ và tên</label>
                        <input type="text" name="name" value="{{ Auth::user()->name }}" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Địa chỉ</label>
                        <input type="text" name="address" value="{{ Auth::user()->address }}" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="{{ Auth::user()->email }}" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Điện thoại</label>
                        <input type="tel" name="phone" value="{{ Auth::user()->phone }}" class="form-control">
                    </div>
                    <button class="save-btn" type="submit">Lưu</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div id="toastContainer" style="position: fixed; top: 20px; right: 20px; z-index: 9999;"></div>

<script>
function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-white ${type === 'success' ? 'bg-success' : 'bg-danger'} border-0`;
    toast.setAttribute('role', 'alert');
    toast.innerHTML = `<div class="d-flex"><div class="toast-body">${message}</div><button type="button" class="ml-2 mb-1 close btn-close btn-close-white" data-dismiss="toast"></button></div>`;
    document.getElementById('toastContainer').appendChild(toast);
    $(toast).toast({ delay: 3000 });
    $(toast).toast('show');
    $(toast).on('hidden.bs.toast', function () { toast.remove(); });
}

// Upload avatar
const avatarInput = document.getElementById('avatarInput');
const avatarPreview = document.getElementById('avatarPreview');
document.querySelector('.btn-taianh').addEventListener('click', () => avatarInput.click());

avatarInput.addEventListener('change', function() {
    const file = this.files[0];
    if(!file) return;
    if(file.size > 5*1024*1024) { showToast('Ảnh phải nhỏ hơn 5MB!', 'error'); return; }

    const reader = new FileReader();
    reader.onload = e => avatarPreview.src = e.target.result;
    reader.readAsDataURL(file);

    const formData = new FormData();
    formData.append('avatar', file);
    formData.append('_token', '{{ csrf_token() }}');

    fetch("{{ route('client.profile.uploadAvatar') }}", { method: 'POST', body: formData })
        .then(res => res.json())
        .then(data => data.success ? showToast('Avatar đã cập nhật!') : showToast(data.message, 'error'));
});

// Update profile
document.getElementById('profileForm').addEventListener('submit', function(e){
    e.preventDefault();
    const formData = new FormData(this);
    fetch("{{ route('client.profile.update') }}", { method: 'POST', body: formData })
        .then(res => res.json())
        .then(data => data.success ? showToast('Cập nhật thành công!') : showToast(data.message, 'error'));
});

// Change password
document.getElementById('passwordForm').addEventListener('submit', function(e){
    e.preventDefault();
    const formData = new FormData(this);
    fetch("{{ route('client.profile.changePassword') }}", { method: 'POST', body: formData })
        .then(res => res.json())
        .then(data => data.success ? showToast('Đổi mật khẩu thành công!') : showToast(data.message, 'error'));
});
</script>

@include('clients.blocks.footer')


<style>
.container-tai { max-width: 900px; margin: 20px auto; padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0 0 8px rgba(0,0,0,0.1);}
header h1 { text-align: center; margin-bottom: 30px;}
.profile-section { display: flex; gap: 30px; margin-bottom: 40px;}
.profile-picture, .password-section { flex: 1; }
.profile-img { width: 150px; height: 150px; border-radius: 50%; object-fit: cover; margin-bottom: 10px; }
.section-title { font-size: 1.3rem; margin-bottom: 15px; color: #333; }
.form-group { margin-bottom: 15px; }
.form-control { width: 100%; padding: 8px 12px; border-radius: 4px; border: 1px solid #ccc; }
.save-btn { padding: 10px 20px; border: none; background: #007bff; color: #fff; border-radius: 4px; cursor: pointer; }
.save-btn:hover { background: #0056b3; }
.details-section { margin-top: 20px; }
.account-details form { display: flex; flex-direction: column; gap: 10px; }
</style>
