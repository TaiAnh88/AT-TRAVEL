<!-- Main Footer -->

</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->
<!-- jQuery -->

<script src="{{ asset('admin/plugins/jquery/jquery.min.js') }}"></script>
<!-- Bootstrap -->
<script src="{{ asset('admin/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<!-- overlayScrollbars -->
<script src="{{ asset('admin/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js') }}"></script>
<!-- AdminLTE App -->
<script src="{{ asset('admin/dist/js/adminlte.js') }}"></script>


<!-- PAGE PLUGINS -->
<!-- jQuery Mapael -->
<script src="{{ asset('admin/plugins/jquery-mousewheel/jquery.mousewheel.js') }}"></script>
<script src="{{ asset('admin/plugins/raphael/raphael.min.js') }}"></script>
<script src="{{ asset('admin/plugins/jquery-mapael/jquery.mapael.min.js') }}"></script>
<script src="{{ asset('admin/plugins/jquery-mapael/maps/usa_states.min.js') }}"></script>
<!-- ChartJS -->
<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="{{ asset('admin/dist/js/demo.js') }}"></script>

<script>
$(document).ready(function() {
    let currentChatId = null;
    let chatInterval = null;
    let currentUserName = null;

    // Mở modal chat khi click vào tin nhắn
    $(document).on('click', '.open-chat', function(e) {
        e.preventDefault();
        const chatId = $(this).data('chat-id');
        const userName = $(this).find('.dropdown-item-title').text().trim();
        openChatModal(chatId, userName);
    });

    // Mở modal xem tất cả tin nhắn
    $('#viewAllChats').on('click', function(e) {
        e.preventDefault();
        openChatModal();
    });

    // Mở modal chat
    function openChatModal(chatId = null, userName = null) {
        $('#chatModal').modal('show');
        loadUsersList();
        
        if (chatId && userName) {
            currentUserName = userName;
            setTimeout(() => {
                selectChat(chatId);
            }, 500);
        }
    }

    // Load danh sách người dùng
    function loadUsersList() {
        $.ajax({
            url: '/admin/chat/users',
            type: 'GET',
            success: function(response) {
                if (response.html) {
                    $('#usersList').html(response.html);
                    
                    // Thêm event listener cho user items
                    $(document).off('click', '.user-item').on('click', '.user-item', function() {
                        const chatId = $(this).data('chat-id');
                        const userName = $(this).find('.font-weight-bold').text().trim();
                        currentUserName = userName;
                        selectChat(chatId);
                    });
                    
                    // Nếu có currentChatId, chọn user đó
                    if (currentChatId) {
                        $(`.user-item[data-chat-id="${currentChatId}"]`).addClass('active');
                    }
                }
            },
            error: function(xhr, status, error) {
                console.error('Lỗi load users:', error);
                $('#usersList').html('<div class="text-center text-muted p-3">Lỗi tải danh sách</div>');
            }
        });
    }

    // Chọn cuộc trò chuyện
    function selectChat(chatId) {
        if (!chatId) return;
        
        currentChatId = chatId;
        
        // Cập nhật UI
        $('.user-item').removeClass('active');
        $(`.user-item[data-chat-id="${chatId}"]`).addClass('active');
        
        // Cập nhật thông tin user
        updateCurrentUserInfo();
        
        // Kích hoạt input
        $('#messageInput').prop('disabled', false);
        $('#sendMessageBtn').prop('disabled', false);
        
        // Load tin nhắn
        loadMessages(chatId);
        
        // Đánh dấu đã đọc
        markAsRead(chatId);
        
        // Bắt đầu auto refresh
        startAutoRefresh();
    }

    // Cập nhật thông tin user hiện tại
    function updateCurrentUserInfo() {
        if (currentUserName) {
            $('#currentUserInfo').html(`
                <h6 class="mb-1">${currentUserName}</h6>
                <small class="text-muted">Đang trò chuyện...</small>
            `);
        }
    }

    // Load tin nhắn
    function loadMessages(chatId) {
        if (!chatId) return;
        
        $.ajax({
            url: '/admin/chat/messages',
            type: 'GET',
            data: { chat_id: chatId },
            success: function(response) {
                if (response.html) {
                    $('#messagesContainer').html(response.html);
                    scrollToBottom();
                }
            },
            error: function(xhr, status, error) {
                console.error('Lỗi load messages:', error);
                $('#messagesContainer').html('<div class="text-center text-muted p-3">Lỗi tải tin nhắn</div>');
            }
        });
    }

    // Gửi tin nhắn
    $('#sendMessageBtn').on('click', function() {
        sendMessage();
    });

    $('#messageInput').on('keypress', function(e) {
        if (e.which === 13 && !e.shiftKey) {
            e.preventDefault();
            sendMessage();
        }
    });

    function sendMessage() {
        const message = $('#messageInput').val().trim();
        if (!message || !currentChatId) {
            alert('Vui lòng chọn cuộc trò chuyện và nhập tin nhắn');
            return;
        }

        // Hiển thị tin nhắn ngay lập tức (optimistic update)
        const tempMessage = {
            sender: 'admin',
            content: message,
            time: new Date().toLocaleTimeString('vi-VN', { hour: '2-digit', minute: '2-digit' })
        };
        appendMessage(tempMessage);

        // Clear input
        $('#messageInput').val('');

        // Gửi request
        $.ajax({
            url: '/admin/chat/send',
            type: 'POST',
            data: {
                chat_id: currentChatId,
                message: message,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    // Reload messages để có ID chính xác
                    loadMessages(currentChatId);
                } else {
                    alert('Gửi tin nhắn thất bại: ' + (response.message || 'Lỗi không xác định'));
                }
            },
            error: function(xhr, status, error) {
                console.error('Lỗi gửi tin nhắn:', error);
                alert('Lỗi gửi tin nhắn: ' + error);
            }
        });
    }

    // Thêm tin nhắn vào UI
    function appendMessage(message) {
        const messageClass = message.sender === 'admin' ? 'admin-message' : 'customer-message';
        const alignment = message.sender === 'admin' ? 'right' : 'left';
        
        const messageHtml = `
            <div class="message-row message-${alignment}">
                <div class="message ${messageClass}">
                    <div class="message-content">${escapeHtml(message.content)}</div>
                    <div class="message-time">${message.time}</div>
                </div>
            </div>
        `;
        
        $('#messagesContainer').append(messageHtml);
        scrollToBottom();
    }

    // Escape HTML để tránh XSS
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Đánh dấu đã đọc
    function markAsRead(chatId) {
        if (!chatId) return;
        
        $.ajax({
            url: '/admin/chat/mark-read',
            type: 'POST',
            data: {
                chat_id: chatId,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    updateChatBadge();
                    loadUsersList(); // Reload để cập nhật trạng thái đã đọc
                }
            },
            error: function(xhr, status, error) {
                console.error('Lỗi mark as read:', error);
            }
        });
    }

    // Cập nhật badge tin nhắn
    function updateChatBadge() {
        $.ajax({
            url: '/admin/chat/unread-count',
            type: 'GET',
            success: function(response) {
                if (response.count !== undefined) {
                    const badge = $('#chatBadge');
                    badge.text(response.count);
                    
                    // Ẩn/hiện badge
                    if (response.count > 0) {
                        badge.show();
                    } else {
                        badge.hide();
                    }
                }
            },
            error: function(xhr, status, error) {
                console.error('Lỗi update badge:', error);
            }
        });
    }

    // Auto refresh tin nhắn
    function startAutoRefresh() {
        if (chatInterval) clearInterval(chatInterval);
        
        chatInterval = setInterval(() => {
            if (currentChatId) {
                loadMessages(currentChatId);
                updateChatBadge();
            }
        }, 3000); // Refresh mỗi 3 giây
    }

    // Scroll xuống cuối tin nhắn
    function scrollToBottom() {
        const container = $('#messagesContainer');
        if (container.length) {
            container.scrollTop(container[0].scrollHeight);
        }
    }

    // Dừng auto refresh khi đóng modal
    $('#chatModal').on('hidden.bs.modal', function() {
        if (chatInterval) {
            clearInterval(chatInterval);
            chatInterval = null;
        }
        currentChatId = null;
        currentUserName = null;
        $('#messageInput').val('').prop('disabled', true);
        $('#sendMessageBtn').prop('disabled', true);
        $('#currentUserInfo').html(`
            <h6 class="mb-1">Chọn một cuộc trò chuyện</h6>
            <small class="text-muted">Vui lòng chọn người dùng để bắt đầu chat</small>
        `);
    });

    // Khởi tạo auto update badge
    setInterval(updateChatBadge, 30000); // Update badge mỗi 30 giây
    
    // Update badge ngay khi load trang
    updateChatBadge();
});
</script>
@stack('scripts')

</body>
</html>