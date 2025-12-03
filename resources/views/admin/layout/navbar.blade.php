<!-- Chat Modal -->
<div class="modal fade" id="chatModal" tabindex="-1" role="dialog" aria-labelledby="chatModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="chatModalLabel">Quản lý tin nhắn</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <!-- Danh sách người dùng -->
                    <div class="col-md-4 border-right">
                        <div class="chat-users">
                            <h6 class="border-bottom pb-2">Danh sách chat</h6>
                            <div id="usersList" class="users-list" style="max-height: 400px; overflow-y: auto;">
                                <!-- Danh sách users sẽ được load bằng AJAX -->
                                <div class="text-center text-muted p-3">Đang tải...</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Khu vực chat -->
                    <div class="col-md-8">
                        <div class="chat-container">
                            <div id="currentUserInfo" class="current-user-info border-bottom pb-2 mb-2">
                                <h6 class="mb-1">Chọn một cuộc trò chuyện</h6>
                                <small class="text-muted">Vui lòng chọn người dùng để bắt đầu chat</small>
                            </div>
                            
                            <!-- Tin nhắn -->
                            <div id="messagesContainer" class="messages-container" style="height: 300px; overflow-y: auto; border: 1px solid #e9ecef; border-radius: 5px; padding: 10px; margin-bottom: 10px;">
                                <div class="text-center text-muted p-3">
                                    Chưa có tin nhắn nào được chọn
                                </div>
                            </div>
                            
                            <!-- Typing indicator -->
                            <div id="typingIndicator" class="typing-indicator" style="display: none;">
                                <small class="text-muted">
                                    <i class="fas fa-ellipsis-h"></i> Đang nhập...
                                </small>
                            </div>
                            
                            <!-- Input gửi tin nhắn -->
                            <div class="message-input">
                                <div class="input-group">
                                    <textarea id="messageInput" class="form-control" placeholder="Nhập tin nhắn..." rows="2" style="resize: none;" disabled></textarea>
                                    <div class="input-group-append">
                                        <button id="sendMessageBtn" class="btn btn-primary" type="button" disabled>
                                            <i class="fas fa-paper-plane"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-dark">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ route('admin.master') }}" class="nav-link">Home</a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="#" class="nav-link">Contact</a>
        </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        <!-- Navbar Search -->
        <li class="nav-item">
            <a class="nav-link" data-widget="navbar-search" href="#" role="button">
                <i class="fas fa-search"></i>
            </a>
            <div class="navbar-search-block">
                <form class="form-inline">
                    <div class="input-group input-group-sm">
                        <input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">
                        <div class="input-group-append">
                            <button class="btn btn-navbar" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                            <button class="btn btn-navbar" type="button" data-widget="navbar-search">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </li>
         <!-- Messages Dropdown Menu -->
        @php
            use App\Models\admin\Chat;
            $unreadChats = Chat::where('readStatus', 'n')
                ->where('adminid', Auth::guard('admin')->user()->adminid ?? 1)
                ->count();
            $recentChats = Chat::with('user')
                ->where('adminid', Auth::guard('admin')->user()->adminid ?? 1)
                ->orderBy('createdDate', 'desc')
                ->take(5)
                ->get();
        @endphp
        <!-- Messages Dropdown Menu -->
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#" id="chatDropdown">
                <i class="far fa-comments"></i>
                <span class="badge badge-danger navbar-badge" id="chatBadge">{{ $unreadChats }}</span>
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right" id="chatDropdownMenu">
                <span class="dropdown-item dropdown-header">{{ $unreadChats }} Tin nhắn chưa đọc</span>
                <div class="dropdown-divider"></div>
                
                @foreach($recentChats as $chat)
                <a href="javascript:void(0)" class="dropdown-item open-chat" data-chat-id="{{ $chat->chatid }}">
                    <div class="media">
                        <img src="{{ asset('admin/dist/img/user2-160x160.jpg') }}" alt="User Avatar" class="img-size-50 mr-3 img-circle">
                        <div class="media-body">
                            <h3 class="dropdown-item-title">
                                {{ $chat->user->name ?? 'Khách hàng' }}
                                @if($chat->readStatus == 'n')
                                <span class="float-right text-sm text-danger"><i class="fas fa-circle"></i></span>
                                @endif
                            </h3>
                            <p class="text-sm">
                                @php
                                    $messages = $chat->messages ?? [];
                                    $lastMessage = end($messages);
                                @endphp
                                {{ is_array($lastMessage) ? ($lastMessage['content'] ?? 'Chưa có tin nhắn') : 'Chưa có tin nhắn' }}
                            </p>
                            <p class="text-sm text-muted">
                                <i class="far fa-clock mr-1"></i> 
                                {{ \Carbon\Carbon::parse($chat->createdDate)->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                </a>
                <div class="dropdown-divider"></div>
                @endforeach
                
                <a href="javascript:void(0)" class="dropdown-item dropdown-footer" id="viewAllChats">Xem tất cả tin nhắn</a>
            </div>
        </li>

        <!-- Thông báo đặt tour đến admin -->
        @php
            use App\Models\admin\Notification;
            $unreadCount = Notification::where('is_read', false)->count();
            $notifications = Notification::orderBy('created_at', 'desc')->take(5)->get();
        @endphp

        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#">
                <i class="far fa-bell"></i>
                <span class="badge badge-warning navbar-badge">{{ $unreadCount }}</span>
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                @forelse($notifications as $noti)
                    <a href="{{ route('admin.notifications.show', $noti->id) }}" class="dropdown-item {{ !$noti->is_read ? 'font-weight-bold' : '' }}">
                        <i class="fas fa-bullhorn mr-2"></i> {{ $noti->message }}
                        <span class="float-right text-muted text-sm">{{ $noti->created_at->diffForHumans() }}</span>
                    </a>
                @empty
                    <span class="dropdown-item text-center text-muted">Không có thông báo mới</span>
                @endforelse
                <div class="dropdown-divider"></div>
                <a href="{{ route('admin.notifications.index') }}" class="dropdown-item dropdown-footer">Xem tất cả</a>
            </div>

        </li>



        <li class="nav-item">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li>
        
        <!-- User Account Dropdown -->
        <li class="nav-item dropdown user-menu">
            <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                <img src="{{ asset('admin/dist/img/user2-160x160.jpg') }}" 
                    class="user-image img-circle elevation-2" alt="User Image">
                <span class="d-none d-md-inline">
                    {{ Auth::guard('admin')->user()->userName ?? 'Admin' }}
                </span>
            </a>
            <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <!-- User image -->
                <li class="user-header bg-primary">
                    <img src="{{ asset('admin/dist/img/user2-160x160.jpg') }}" 
                        class="img-circle elevation-2" alt="User Image">
                    <p>
                        {{ Auth::guard('admin')->user()->userName ?? 'Admin' }}
                        <small>{{ Auth::guard('admin')->user()->email ?? '' }}</small>
                    </p>
                </li>
                <!-- Menu Footer-->
                <li class="user-footer">
                    <a href="#" class="btn btn-default btn-flat">Profile</a>
                    <a href="{{ route('admin.logout') }}" class="btn btn-default btn-flat float-right"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        Đăng xuất
                    </a>
                    <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>
            </ul>
        </li>

    </ul>
</nav>
<!-- /.navbar -->

<script>
$(document).ready(function() {
    let currentChatId = null;
    let currentUserId = null;
    let loadedTour = false; // kiểm soát tour suggestion không lặp

    // Mở modal chat
    $('#viewAllChats').on('click', function() {
        $('#chatModal').modal('show');
        loadUsers();
    });

    // Tải danh sách users
    function loadUsers() {
        $.get('/admin/chat/users', function(response) {
            $('#usersList').html(response.html);
        });
    }

    // Chọn user để chat
    $(document).on('click', '.user-item', function() {
        const chatId = $(this).data('chat-id');
        const userId = $(this).data('user-id');

        currentChatId = chatId;
        currentUserId = userId;
        loadedTour = false; // reset tour suggestion

        $('#messageInput').prop('disabled', false);
        $('#sendMessageBtn').prop('disabled', false);

        updateCurrentUserInfo($(this).find('.font-weight-bold').text());
        loadMessages(chatId);
    });

    let loadedTour = false; // flag global

    function loadMessages(chatId) {
        $.get('/admin/chat/messages', {chat_id: chatId}, function(response) {
            $('#messagesContainer').html(response.html);
            scrollToBottom();

            // Tour suggestion chỉ append nếu chưa có
            if (!loadedTour) {
                loadTourSuggestions();
                loadedTour = true;
            }
        });
    }

    // Gửi tin nhắn
    function sendMessage() {
        const message = $('#messageInput').val().trim();
        if (!message || !currentChatId) return;

        $.post('/admin/chat/send', {
            chat_id: currentChatId,
            message: message,
            _token: $('meta[name="csrf-token"]').attr('content')
        }, function(response) {
            if (response.success) {
                $('#messageInput').val('');
                loadMessages(currentChatId);
            }
        });
    }

    $('#sendMessageBtn').on('click', sendMessage);
    $('#messageInput').on('keypress', function(e) {
        if (e.which === 13 && !e.shiftKey) {
            e.preventDefault();
            sendMessage();
        }
    });

    // Load gợi ý tour
    function loadTourSuggestions() {
        if (!currentChatId) return;
        $.get('/admin/chat/tours', function(response) {
            $('#messagesContainer').append(response.html);
            scrollToBottom();
        });
    }

    // Click gửi tour suggestion
    $(document).on('click', '.tour-suggestion-item', function() {
        const tourId = $(this).data('tour-id');
        const tourName = $(this).data('tour-name');

        if (!currentChatId) return;

        $.post('/admin/chat/send-tour', {
            chat_id: currentChatId,
            tour_id: tourId,
            _token: $('meta[name="csrf-token"]').attr('content')
        }, function(response) {
            if (response.success) {
                loadMessages(currentChatId);
                showToast('Tour "' + tourName + '" đã gửi đến khách hàng', 'success');
            }
        });
    });

    function updateCurrentUserInfo(userName) {
        $('#currentUserInfo').html(`
            <h6 class="mb-1">Đang chat với: <strong>${userName}</strong></h6>
            <small class="text-muted">Bạn có thể gửi tin nhắn hoặc gợi ý tour</small>
        `);
    }

    function scrollToBottom() {
        const container = $('#messagesContainer');
        container.scrollTop(container[0].scrollHeight);
    }

    function showToast(message, type = 'info') {
        $(document).Toasts('create', {
            class: type === 'success' ? 'bg-success' : 'bg-info',
            title: 'Thông báo',
            body: message,
            autohide: true,
            delay: 3000
        });
    }

    // Cập nhật badge tin nhắn mới
    setInterval(updateChatBadge, 10000);

    function updateChatBadge() {
        $.get('/admin/chat/unread-count', function(response) {
            $('#chatBadge').text(response.count);
            if (response.count > 0) {
                $('#chatDropdown').addClass('pulse');
            } else {
                $('#chatDropdown').removeClass('pulse');
            }
        });
    }

    // Mở chat trực tiếp từ dropdown
    $(document).on('click', '.open-chat', function(e) {
        e.preventDefault();
        const chatId = $(this).data('chat-id');
        $('#chatModal').modal('show');
        loadUsers();
        setTimeout(() => {
            $(`.user-item[data-chat-id="${chatId}"]`).click();
        }, 500);
    });
});
</script>


<style>
/* Pulse icon chat */
.pulse {
    animation: pulse 1s infinite;
}
@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
}

/* Chat user item */
.user-item {
    padding: 10px;
    border-bottom: 1px solid #eee;
    cursor: pointer;
    transition: background-color 0.3s;
}
.user-item:hover { background-color: #f8f9fa; }
.user-item.unread { background-color: #fff3cd; border-left: 3px solid #ffc107; }

/* Messages container */
.messages-container {
    background: #f8f9fa;
    min-height: 300px;
    max-height: 400px;
    overflow-y: auto;
}

/* Messages */
.message {
    margin: 5px 0;
    padding: 8px 12px;
    border-radius: 8px;
    max-width: 80%;
}
.admin-message { background: #007bff; color: white; margin-left: auto; }
.customer-message { background: white; border: 1px solid #dee2e6; margin-right: auto; }
.tour-message { background: #e3f2fd; border: 1px solid #90caf9; color: #0d47a1; }

/* Tour suggestions */
.tour-suggestions {
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    padding: 15px;
    margin: 10px 0;
}
.tour-suggestion-item {
    cursor: pointer;
    transition: all 0.3s ease;
    background: white;
}
.tour-suggestion-item:hover {
    background: #e3f2fd;
    border-color: #2196f3;
    transform: translateY(-2px);
}

/* Message time */
.message-time {
    font-size: 0.75rem;
    opacity: 0.7;
    margin-top: 5px;
}
</style>
