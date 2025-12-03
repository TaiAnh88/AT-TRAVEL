<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'AdminLTE 3')</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="{{ asset('admin/plugins/fontawesome-free/css/all.min.css') }}">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="{{ asset('admin/plugins/overlayScrollbars/css/OverlayScrollbars.min.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('admin/dist/css/adminlte.min.css') }}">
</head>
<body class="hold-transition dark-mode sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed">
<div class="wrapper">

  <!-- Preloader -->
  @include('admin.layout.preloader')

  <!-- Navbar -->
  @include('admin.layout.navbar')
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  @include('admin.layout.sidebar')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        @yield('content')
        <!-- Info boxes -->
                  @if(session('success'))
              <div class="alert alert-success alert-dismissible fade show mt-2">
                  {{ session('success') }}
                  <button type="button" class="close" data-dismiss="alert">&times;</button>
              </div>
          @endif

          @if(session('error'))
              <div class="alert alert-danger alert-dismissible fade show mt-2">
                  {{ session('error') }}
                  <button type="button" class="close" data-dismiss="alert">&times;</button>
              </div>
          @endif


        <!-- /.row -->
      </div><!--/. container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <!-- Chat Modal -->
  <div class="modal fade chat-modal" id="chatModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Quản lý tin nhắn</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body p-0">
                <div class="chat-container">
                    <!-- Sidebar với danh sách người dùng -->
                    <div class="chat-sidebar">
                        <div class="p-3 border-bottom">
                            <input type="text" class="form-control" placeholder="Tìm kiếm..." id="searchUsers">
                        </div>
                        <div id="usersList">
                            <!-- Danh sách người dùng sẽ được load ở đây -->
                        </div>
                    </div>
                    
                    <!-- Khu vực tin nhắn -->
                    <div class="chat-messages">
                        <div class="messages-container" id="messagesContainer">
                            <!-- Tin nhắn sẽ được hiển thị ở đây -->
                        </div>
                        
                        <!-- Typing indicator -->
                        <div class="typing-indicator" id="typingIndicator">
                            <i class="fas fa-circle"></i>
                            <i class="fas fa-circle"></i>
                            <i class="fas fa-circle"></i>
                        </div>
                        
                        <!-- Input gửi tin nhắn -->
                        <div class="p-3 border-top">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Nhập tin nhắn..." id="messageInput">
                                <div class="input-group-append">
                                    <button class="btn btn-primary" id="sendMessageBtn">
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
  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->

  <!-- Main Footer -->
  @include('admin.layout.footer')
