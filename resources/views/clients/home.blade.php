
@include('clients.blocks.header')
@include('clients.blocks.banner')
<section class="ftco-section-search">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="search-box-container">
                    <div class="search-header d-flex justify-content-between align-items-center mb-4">
                        <h3 class="search-title mb-0">Điểm đến</h3>
                        <div class="search-stats d-flex">
                            <span class="stat-item me-4">Hoạt động</span>
                            <span class="stat-item me-4">Ngày khởi hành</span>
                        </div>
                    </div>
                    
                    <form action="{{ route('tour') }}" method="GET" id="searchForm">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Thành phố hoặc Khu vực</label>
                                    <input type="text" class="form-control" placeholder="Thành phố hoặc Khu vực">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Chọn địa điểm</label>
                                    <select name="location" class="form-control">
                                        <option value="">Tất cả địa điểm</option>
                                        @foreach($locations as $location)
                                            <option value="{{ $location }}" {{ request('location') == $location ? 'selected' : '' }}>
                                                {{ $location }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Ngày đi</label>
                                    <input type="date" class="form-control" placeholder="Date from">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="form-label">Số ngày</label>
                                    <select class="form-control">
                                        <option value="0">3 ngày 2 đêm</option>
                                        <option value="1">4N3D</option>
                                        <option value="2">5N4D</option>
                                        <option value="3">3N2D</option>
                                        <option value="4">2N1D</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-1">
                                <div class="form-group he">
                                    
                                    <button type="submit" class="btn-tai">
                                        <i class="icon-search2 me-2"></i>
                                        
                                    </button>
                                    @if(request()->hasAny(['destination', 'location']))
                                        <a href="{{ route('home') }}" class="btn btn-secondary w-100 mt-2 py-2">
                                            Xóa tìm kiếm
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="ftco-section bg-light">
        <div class="wcm">
            <h2 class="section-title-at">Tour Nổi Bật</h2>
        </div>
        <div class="container-fluid">
            <div class="row">
                @foreach($tour->take(6) as $tour)
                    <div class="col-sm col-md-6 col-lg ftco-animate animated">
                    <div class="destination hhh">
                        @php
                            $firstImage = $tour->images->isNotEmpty() ? $tour->images->first() : 'default-image.jpg';
                        @endphp
                        <a href="#" class="img img-2 d-flex justify-content-center align-items-center" style="background-image: url({{ asset('clients/images/gallery-tour/'.$firstImage) }});">
                            <div class="badge">
                                <p class="tietkiem">Tiết kiệm</p>
                                
                            </div>
                            
                            <div class="icon d-flex justify-content-center align-items-center">
                                <span class="icon-search2"></span>
                            </div>
                        </a>
                        <div class="text p-3">
                            <div class="d-flex">
                                <div class="one">
                                    <h3><a href="{{ route('tourdetail',['id'=>$tour->tourid]) }}">{{ $tour->title }}</a></h3>
                                    <p class="rate">
                                        <i class="icon-star"></i>
                                        <i class="icon-star"></i>
                                        <i class="icon-star"></i>
                                        <i class="icon-star"></i>
                                        <i class="icon-star-o"></i>
                                        <span>8 Rating</span>
                                    </p>
                                </div>
                                
                            </div>
                            <p><p>{{ Str::limit(strip_tags($tour->description), 50, '...') }}</p></p>
                            <p class="days"><span>{{ $tour->time }}</span></p>
                            <hr>
                            <p class="bottom-area d-flex">
                                <span><i class="icon-map-o"></i> {{ $tour->destination }}</span> 
                                
                                    <div class="two">
                                        <span class="price"><span>{{ number_format($tour->priceAdult,0,',','.') }}</span>VNĐ/người</span>
                                    </div>
                                
                            </p>
                            <span class="ml-auto"><a href="{{ route('tourdetail',['id'=>$tour->tourid]) }}">Đặt ngay</a></span>
                        </div>
                    </div>
                </div>
                @endforeach
                
            </div>
            <a href="{{ route('tour') }}" class="xt">Xem Thêm</a>
        </div>
</section>
    
    <!-- Điểm Đến Yêu Thích Việt Nam -->
    <section class="sec-destinations" id="sec-destinations">
        <div class="wcm">
            <h2 class="section-title-at">Điểm Đến Yêu Thích</h2>
            <div class="destinations-grid">
                <!-- Điểm đến 1 -->
                <div class="destination-card">
                    <div class="destination-image" style="background-image: url('https://images.unsplash.com/photo-1528127269322-539801943592?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80');">
                        <div class="destination-overlay"></div>
                        <h3 class="destination-name">Hạ Long</h3>
                    </div>
                </div>

                <!-- Điểm đến 2 -->
                <div class="destination-card">
                    <div class="destination-image" style="background-image: url('https://images.unsplash.com/photo-1583417319070-4a69db38a482?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80');">
                        <div class="destination-overlay"></div>
                        <h3 class="destination-name">Sapa</h3>
                    </div>
                </div>

                <!-- Điểm đến 3 -->
                <div class="destination-card">
                    <div class="destination-image" style="background-image: url({{ asset('clients/images/gallery-tour/Biendao_3N2Đ_PhuQuoc_1.gif') }});">
                        <div class="destination-overlay"></div>
                        <h3 class="destination-name">Phú Quốc</h3>
                    </div>
                </div>

                <!-- Điểm đến 4 -->
                <div class="destination-card">
                    <div class="destination-image" style="background-image: url({{ asset('clients/images/gallery-tour/DaNang_BaNa_1.png') }});">
                        <div class="destination-overlay"></div>
                        <h3 class="destination-name">Đà Nẵng</h3>
                    </div>
                </div>

                <!-- Điểm đến 5 -->
                <div class="destination-card">
                    <div class="destination-image" style="background-image: url({{ asset('clients/images/gallery-tour/HANOI_VINHLONG_2.jpg') }});">
                        <div class="destination-overlay"></div>
                        <h3 class="destination-name">Nha Trang</h3>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="ftco-section bg-light">
      <div class="container">
        <div class="wcm">
            <h2 class="section-title-at">Tin Tức Gần Đây</h2>
        </div>
        <div class="row d-flex">
            {{-- Kiểm tra xem biến $recentBlogs có tồn tại và không rỗng không --}}
            @if(isset($recentBlogs) && $recentBlogs->isNotEmpty())
                @foreach($recentBlogs as $item)
                <div class="col-md-3 d-flex ftco-animate">
                    <div class="blog-entry align-self-stretch">
                        @php
                            // Xử lý đường dẫn ảnh cho blog
                            // Đảm bảo bạn có một ảnh placeholder thực tế tại public/clients/images/image_placeholder.jpg
                            $firstImage = asset('clients/images/image_placeholder.jpg'); // Ảnh mặc định nếu không có

                            if (!empty($item->image)) {
                                $relativePath = 'clients/images/blog/' . $item->image;
                                $absolutePath = public_path($relativePath);

                                if (file_exists($absolutePath)) {
                                    $firstImage = asset($relativePath); // Gán đường dẫn asset hoàn chỉnh
                                }
                            }
                        @endphp
                        {{-- SỬ DỤNG BIẾN $firstImage ĐÃ ĐƯỢC XỬ LÝ Ở TRÊN --}}
                        <a href="{{ route('client.blog.show', $item->slug) }}" class="block-20" style="background-image: url('{{ $firstImage }}');">
                        </a>
                        <div class="text p-4 d-block">
                            {{-- Bạn cần đảm bảo trường 'tags' tồn tại và chứa dữ liệu phù hợp --}}
                            <span class="tag">{{ $item->tags ?? 'Chưa phân loại' }}</span>
                            <h3 class="heading mt-3"><a href="{{ route('client.blog.show', $item->slug) }}">{{ Str::limit($item->title, 50, '...') }}</a></h3>
                            <div class="meta mb-3">
                                <div><a href="#">{{ $item->created_at->format('d/m/Y') }}</a></div>
                                <div><a href="#">{{ $item->author }}</a></div>
                                {{-- Nếu bạn có trường comments_count trong model Blog, có thể hiển thị số bình luận --}}
                                {{-- <div><a href="{{ route('client.blog.show', $item->slug) }}#comments" class="meta-chat"><span class="icon-chat"></span> {{ $item->comments_count ?? 0 }}</a></div> --}}
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            @else
                <div class="col-12">
                    <p class="text-center">Không có tin tức gần đây nào.</p>
                </div>
            @endif
        </div>
      </div>
    </section>
        
        <section class="ftco-section-parallax">
      <div class="parallax-img d-flex align-items-center">
        <div class="container">
          <div class="row d-flex justify-content-center">
            <div class="col-md-7 text-center heading-section heading-section-white ftco-animate">
              <h2>Đăng ký nhận bản tin của chúng tôi</h2>
              <p>Ở một nơi rất xa, phía sau những ngọn núi ngôn từ, cách xa các quốc gia Vokalia và Consonantia, có những văn bản mù mờ sinh sống. Họ sống tách biệt tại</p>
              <div class="row d-flex justify-content-center mt-5">
                <div class="col-md-8">
                  <form action="#" class="subscribe-form">
                    <div class="form-group d-flex">
                      <input type="text" class="form-control" placeholder="Nhập địa chỉ email">
                      <input type="submit" value="Đăng ký" class="submit px-3">
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- Chat Widget Real -->
<div class="chat-widget">
    <div class="chat-button" id="chatButton">
        <i class="fas fa-comments"></i>
        <div class="notification-badge" id="notificationBadge" style="display: none;">0</div>
    </div>
    
    <div class="chat-container" id="chatContainer">
        <!-- Chat Header -->
        <div class="chat-header">
            <div class="admin-info">
                <div class="admin-avatar">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div class="admin-details">
                    <h4>Hỗ trợ khách hàng</h4>
                    <p id="adminStatus">Trực tuyến</p>
                </div>
            </div>
            <div class="chat-actions">
                <button id="minimizeChat"><i class="fas fa-minus"></i></button>
                <button id="closeChat"><i class="fas fa-times"></i></button>
            </div>
        </div>
        
        <!-- Chat Messages -->
        <div class="chat-messages" id="chatMessages">
            <div class="welcome-message">
                <p>Xin chào! Chúng tôi có thể giúp gì cho bạn?</p>
            </div>
            <!-- Messages will be added here dynamically -->
        </div>
        
        <!-- Typing Indicator -->
        <div class="typing-indicator" id="typingIndicator">
            <span>Admin đang nhập</span>
            <div class="typing-dots">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
        
        <!-- Chat Input -->
        <div class="chat-input">
            <input type="text" id="messageInput" placeholder="Nhập tin nhắn của bạn...">
            <button class="send-button" id="sendButton">
                <i class="fas fa-paper-plane"></i>
            </button>
        </div>
    </div>
</div>

<!-- CSRF Token for AJAX -->
<meta name="csrf-token" content="{{ csrf_token() }}">

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Elements
    const chatButton = document.getElementById('chatButton');
    const chatContainer = document.getElementById('chatContainer');
    const chatMessages = document.getElementById('chatMessages');
    const messageInput = document.getElementById('messageInput');
    const sendButton = document.getElementById('sendButton');
    const closeChat = document.getElementById('closeChat');
    const minimizeChat = document.getElementById('minimizeChat');
    const typingIndicator = document.getElementById('typingIndicator');
    const notificationBadge = document.getElementById('notificationBadge');
    
    // State
    let isChatOpen = false;
    let unreadMessages = 0;
    let currentChatId = null;
    let checkInterval = null;
    let userId = null;
    let userName = 'Khách';
    let isLoggedIn = false;
    
    // CSRF Token
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    // Open/close chat
    chatButton.addEventListener('click', function() {
        if (!isChatOpen) {
            openChat();
        } else {
            closeChatWindow();
        }
    });
    
    closeChat.addEventListener('click', closeChatWindow);
    
    minimizeChat.addEventListener('click', function() {
        chatContainer.classList.remove('active');
        isChatOpen = false;
    });
    
    // Send message
    sendButton.addEventListener('click', sendMessage);
    messageInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            sendMessage();
        }
    });
    
    async function openChat() {
        chatContainer.classList.add('active');
        isChatOpen = true;
        unreadMessages = 0;
        notificationBadge.style.display = 'none';

        console.log('=== MỞ CHAT ===');
        
        // Kiểm tra đăng nhập
        await checkLoginStatus();
        
        // Khởi tạo chat
        initializeChat();
        
        // Bắt đầu kiểm tra tin nhắn mới
        startCheckingMessages();
    }
    
    function checkLoginStatus() {
        return fetch('/check-auth-session')
            .then(response => response.json())
            .then(data => {
                console.log('Kết quả đăng nhập:', data);
                
                if (data.authenticated && data.user) {
                    userId = data.user.id;
                    userName = data.user.name;
                    isLoggedIn = true;
                    console.log('✅ User đã đăng nhập:', userName);
                } else {
                    userId = null;
                    userName = 'Khách';
                    isLoggedIn = false;
                    console.log('❌ User chưa đăng nhập');
                }
            })
            .catch(error => {
                console.error('Lỗi kiểm tra đăng nhập:', error);
                userId = null;
                userName = 'Khách';
                isLoggedIn = false;
            });
    }
    
    function initializeChat() {
        console.log('=== KHỞI TẠO CHAT ===');
        
        // Clear messages except welcome
        const welcomeMsg = chatMessages.querySelector('.welcome-message');
        chatMessages.innerHTML = '';
        if (welcomeMsg) {
            chatMessages.appendChild(welcomeMsg);
        }
        
        if (isLoggedIn && userId) {
            console.log('✅ User đã đăng nhập, tạo chat...');
            addSystemMessage(`Xin chào <strong>${userName}</strong>! Bạn có thể chat với admin.`);
            createOrGetChat();
        } else {
            console.log('❌ User chưa đăng nhập');
            addSystemMessage('Vui lòng <a href="/login" style="color: #007bff; text-decoration: underline;">đăng nhập</a> để sử dụng tính năng chat với admin.');
        }
    }
    
    function createOrGetChat() {
    if (!userId) return Promise.reject('Không có user');

    return fetch('/api/chat/get-or-create', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({
            user_id: userId,
            user_name: userName
        })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success && data.chat_id) {
            currentChatId = data.chat_id;
            console.log('Chat đã sẵn sàng:', currentChatId);
            loadMessagesFromServer(); // Tải lại tin nhắn cũ
            return data.chat_id;
        } else {
            throw new Error(data.message || 'Tạo chat thất bại');
        }
    });
}

    function loadMessagesFromServer() {
        if (!currentChatId) return;
        
        fetch(`/api/chat/messages/${currentChatId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success && data.messages) {
                    data.messages.forEach(message => {
                        addMessage(message.sender, message.content);
                    });
                }
            })
            .catch(error => {
                console.error('Lỗi tải tin nhắn:', error);
            });
    }
    
    async function sendMessage() {
        const message = messageInput.value.trim();
        if (message === '') return;
        
        // Kiểm tra đăng nhập
        if (!isLoggedIn || !userId) {
            addSystemMessage('Vui lòng đăng nhập để gửi tin nhắn.');
            messageInput.value = '';
            return;
        }
        
        // Thêm tin nhắn ngay lập tức
        addMessage('user', message);
        messageInput.value = '';
        
        // Gửi lên server
        sendMessageToServer(message);
        
        // Hiển thị indicator đang nhập
        typingIndicator.classList.add('active');
    }
    
    function sendMessageToServer(message) {
    // Nếu chưa có chat_id → tạo trước
    if (!currentChatId && userId) {
        createOrGetChat().then(() => {
            actuallySendMessage(message);
        }).catch(() => {
            addSystemMessage('Lỗi khởi tạo cuộc trò chuyện. Vui lòng thử lại.');
        });
        return;
    }

    actuallySendMessage(message);
}

function actuallySendMessage(message) {
    fetch('/api/chat/send-customer-message', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            message: message,
            user_id: userId,
            user_name: userName,
            chat_id: currentChatId || null  // Gửi null nếu chưa có → backend sẽ tự tạo
        })
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        typingIndicator.classList.remove('active');
        
        if (data.success) {
            if (data.chat_id) {
                currentChatId = data.chat_id;  // Cập nhật chat_id nếu backend trả về
            }
            console.log('Tin nhắn đã gửi thành công, chat_id:', currentChatId);
        } else {
            console.error('Lỗi từ server:', data.message);
            addSystemMessage('Không thể gửi tin nhắn: ' + (data.message || 'Lỗi không xác định'));
        }
    })
    .catch(error => {
        typingIndicator.classList.remove('active');
        console.error('Lỗi mạng hoặc server:', error);
        addSystemMessage('Mất kết nối server. Đang thử lại...');
    });
}
    
    function checkForNewMessages() {
        if (!userId || !isChatOpen) return;
        
        fetch('/api/chat/check-messages?user_id=' + userId)
            .then(response => response.json())
            .then(data => {
                if (data.has_new_messages && data.messages) {
                    data.messages.forEach(message => {
                        if (message.sender === 'admin') {
                            addMessage('admin', message.content);
                        }
                    });
                    
                    if (currentChatId) {
                        markMessagesAsRead();
                    }
                }
            })
            .catch(error => console.error('Lỗi kiểm tra tin nhắn:', error));
    }
    
    function markMessagesAsRead() {
        if (!currentChatId) return;
        
        fetch('/api/chat/mark-read', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
                chat_id: currentChatId
            })
        });
    }
    
    function addMessage(sender, text) {
        const messageDiv = document.createElement('div');
        messageDiv.classList.add('message', sender);
        
        const messageText = document.createElement('div');
        messageText.classList.add('message-text');
        messageText.innerHTML = text;
        
        const messageTime = document.createElement('div');
        messageTime.classList.add('message-time');
        messageTime.textContent = getCurrentTime();
        
        messageDiv.appendChild(messageText);
        messageDiv.appendChild(messageTime);
        
        chatMessages.appendChild(messageDiv);
        
        // Scroll xuống dưới cùng
        chatMessages.scrollTop = chatMessages.scrollHeight;
        
        // Hiển thị thông báo nếu chat đang đóng
        if (sender === 'admin' && !isChatOpen) {
            unreadMessages++;
            notificationBadge.textContent = unreadMessages;
            notificationBadge.style.display = 'flex';
        }
    }
    
    function addSystemMessage(text) {
        const messageDiv = document.createElement('div');
        messageDiv.classList.add('message', 'system');
        
        const messageText = document.createElement('div');
        messageText.classList.add('message-text');
        messageText.innerHTML = text;
        
        messageDiv.appendChild(messageText);
        chatMessages.appendChild(messageDiv);
        
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }
    
    function getCurrentTime() {
        const now = new Date();
        return `${now.getHours().toString().padStart(2, '0')}:${now.getMinutes().toString().padStart(2, '0')}`;
    }
    
    function startCheckingMessages() {
        checkInterval = setInterval(checkForNewMessages, 3000);
    }
    
    function stopCheckingMessages() {
        if (checkInterval) {
            clearInterval(checkInterval);
        }
    }
    
    function closeChatWindow() {
        chatContainer.classList.remove('active');
        isChatOpen = false;
        stopCheckingMessages();
    }
    
    // Tự động mở chat sau 15 giây
    setTimeout(() => {
        if (!isChatOpen && unreadMessages === 0) {
            notificationBadge.textContent = '!';
            notificationBadge.style.display = 'flex';
        }
    }, 15000);
    
    // Dọn dẹp khi đóng trang
    window.addEventListener('beforeunload', stopCheckingMessages);
});
</script>
 @include('clients.blocks.footer')

