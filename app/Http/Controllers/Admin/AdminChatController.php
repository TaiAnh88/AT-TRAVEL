<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\admin\Chat;
use App\Models\admin\Admin;
use App\Models\clients\User;
use App\Models\admin\Tour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminChatController extends Controller
{
    /**
     * Lấy danh sách users để chat
     */
    public function getUsers()
    {
        $chats = Chat::with('user')
            ->where('adminid', Auth::guard('admin')->user()->adminid ?? 1)
            ->orderBy('createdDate', 'desc')
            ->get();

        $html = '';
        foreach ($chats as $chat) {
            $unreadClass = $chat->readStatus == 'n' ? 'unread' : '';
            $messages = $chat->messages ?? [];
            $lastMessage = end($messages) ?: [];
            $lastMessageContent = $lastMessage['content'] ?? 'Chưa có tin nhắn';

            if (strlen($lastMessageContent) > 30) {
                $lastMessageContent = substr($lastMessageContent, 0, 30) . '...';
            }

            $html .= '
            <div class="user-item '.$unreadClass.'" data-chat-id="'.$chat->chatid.'" data-user-id="'.$chat->userid.'">
                <div class="d-flex align-items-center">
                    <img src="'.asset('admin/dist/img/user2-160x160.jpg').'" 
                         class="img-circle mr-2" width="40" height="40" alt="User">
                    <div class="flex-grow-1">
                        <div class="font-weight-bold">'.($chat->user->name ?? 'Khách hàng').'</div>
                        <small class="text-muted">'.$lastMessageContent.'</small>
                    </div>
                    '.($chat->readStatus == 'n' ? '<span class="badge badge-danger ml-2">Mới</span>' : '').'
                </div>
            </div>';
        }

        return response()->json(['html' => $html]);
    }

    /**
     * Lấy tin nhắn của chat
     */
    public function getMessages(Request $request)
    {
        $chat = Chat::find($request->chat_id);
        if (!$chat) {
            return response()->json(['html' => '<div class="text-center text-muted">Không tìm thấy cuộc trò chuyện</div>']);
        }

        // Đánh dấu đã đọc
        if ($chat->readStatus == 'n') {
            $chat->readStatus = 'y';
            $chat->save();
        }

        $messages = $chat->messages ?? [];
        $html = '';

        foreach ($messages as $message) {
            // ẨN tin nhắn auto nếu admin đã nhắn rồi
            if (isset($message['type']) && $message['type'] === 'auto_tour_suggestion') {
                $hasAdminReply = false;
                foreach ($messages as $m) {
                    if ($m['sender'] === 'admin' && !in_array($m['type'] ?? '', ['auto_tour_suggestion', 'welcome'])) {
                        $hasAdminReply = true;
                        break;
                    }
                }
                if ($hasAdminReply) continue; // Ẩn tin nhắn auto
            }

            if (isset($message['type']) && $message['type'] == 'single_tour_suggestion') {
                $html .= '<div class="message tour-message">' . nl2br(e($message['content'])) . '</div>';
            } else {
                $messageClass = $message['sender'] == 'admin' ? 'admin-message' : 'customer-message';
                $time = $message['time'] ?? '';
                $html .= '<div class="message ' . $messageClass . '">';
                $html .= nl2br(e($message['content']));
                if ($time) $html .= '<small class="message-time d-block text-right">' . $time . '</small>';
                $html .= '</div>';
            }
        }


        if (empty($messages)) {
            $html = '<div class="text-center text-muted">Chưa có tin nhắn nào</div>';
        }

        return response()->json(['html' => $html]);
    }

    /**
     * Gửi tin nhắn từ admin
     */
    public function sendMessage(Request $request)
    {
        $request->validate([
            'chat_id' => 'required|exists:tbl_chat,chatid',
            'message' => 'required|string|max:1000'
        ]);

        $chat = Chat::find($request->chat_id);
        if (!$chat) {
            return response()->json(['success' => false, 'message' => 'Chat not found']);
        }

        $messages = $chat->messages ?? [];
        $messages[] = [
            'sender' => 'admin',
            'content' => $request->message,
            'time' => now()->format('H:i'),
            'timestamp' => now()->toDateTimeString(),
            'type' => 'text'
        ];

        $chat->messages = $messages;
        $chat->readStatus = 'y';
        $chat->save();

        return response()->json(['success' => true]);
    }

    /**
     * Lấy danh sách tour để gợi ý
     */
    public function getToursForChat(Request $request)
    {
        $tours = Tour::where('availability', 1)
            ->orderBy('tourid', 'desc')
            ->take(10)
            ->get(['tourid', 'title', 'priceAdult', 'priceChild', 'destination', 'time', 'startDate', 'endDate']);

        $html = '<div class="tour-suggestions">';
        $html .= '<h6 class="mb-3"><i class="fas fa-map-marked-alt"></i> Gợi ý tour</h6>';
        $html .= '<div class="row">';

        foreach ($tours as $tour) {
            $html .= '
            <div class="col-md-6 mb-2">
                <div class="tour-suggestion-item p-2 border rounded" 
                     data-tour-id="'.$tour->tourid.'"
                     data-tour-name="'.$tour->title.'"
                     data-tour-price="'.number_format($tour->priceAdult, 0, ',', '.').'">
                    <div class="font-weight-bold text-primary">'.$tour->title.'</div>
                    <small class="text-muted">
                        '.$tour->destination.' • '.$tour->time.' • 
                        <strong>'.number_format($tour->priceAdult, 0, ',', '.').' VNĐ</strong>
                    </small>
                </div>
            </div>';
        }

        $html .= '</div></div>';

        return response()->json(['html' => $html]);
    }

    /**
     * Gửi tour suggestion
     */
    public function sendTourMessage(Request $request)
    {
        $request->validate([
            'chat_id' => 'required|exists:tbl_chat,chatid',
            'tour_id' => 'required|exists:tbl_tour,tourid'
        ]);

        $chat = Chat::find($request->chat_id);
        $tour = Tour::find($request->tour_id);

        if (!$chat || !$tour) {
            return response()->json(['success' => false, 'message' => 'Chat or tour not found']);
        }

        $tourMessage = "🏞️ *{$tour->title}*\n";
        $tourMessage .= "📍 *Điểm đến:* {$tour->destination}\n";
        $tourMessage .= "⏰ *Thời gian:* {$tour->time}\n";
        $tourMessage .= "💰 *Giá người lớn:* " . number_format($tour->priceAdult, 0, ',', '.') . " VNĐ\n";
        if ($tour->priceChild > 0) {
            $tourMessage .= "💰 *Giá trẻ em:* " . number_format($tour->priceChild, 0, ',', '.') . " VNĐ\n";
        }
        if ($tour->startDate && $tour->endDate) {
            $tourMessage .= "📅 *Thời gian:* " . \Carbon\Carbon::parse($tour->startDate)->format('d/m/Y') .
                " - " . \Carbon\Carbon::parse($tour->endDate)->format('d/m/Y') . "\n";
        }
        $tourMessage .= "🔗 *Xem chi tiết:* " . route('tourdetail', ['id' => $tour->tourid]);

        $messages = $chat->messages ?? [];
        $messages[] = [
            'sender' => 'admin',
            'content' => $tourMessage,
            'time' => now()->format('H:i'),
            'timestamp' => now()->toDateTimeString(),
            'type' => 'single_tour_suggestion'
        ];

        $chat->messages = $messages;
        $chat->readStatus = 'y';
        $chat->save();

        return response()->json(['success' => true, 'message' => 'Tour đã được gửi']);
    }

    /**
     * Khách gửi tin nhắn
     */
    public function addCustomerMessage(Request $request)
    {
        $request->validate([
            'chat_id' => 'required|exists:tbl_chat,chatid',
            'message' => 'required|string|max:1000'
        ]);

        $chat = Chat::find($request->chat_id);
        if (!$chat) {
            return response()->json(['success' => false, 'message' => 'Chat not found']);
        }

        $messages = $chat->messages ?? [];
        $messages[] = [
            'sender' => 'customer',
            'content' => $request->message,
            'time' => now()->format('H:i'),
            'timestamp' => now()->toDateTimeString(),
            'type' => 'text'
        ];

        $chat->messages = $messages;
        $chat->readStatus = 'n';
        $chat->save();

        return response()->json(['success' => true]);
    }

    /**
     * Đánh dấu đã đọc
     */
    public function markAsRead(Request $request)
    {
        $chat = Chat::find($request->chat_id);
        if ($chat) {
            $chat->readStatus = 'y';
            $chat->save();
        }
        return response()->json(['success' => true]);
    }

    /**
     * Lấy số lượng tin nhắn chưa đọc
     */
    public function getUnreadCount()
    {
        $count = Chat::where('readStatus', 'n')
            ->where('adminid', Auth::guard('admin')->user()->adminid ?? 1)
            ->count();

        return response()->json(['count' => $count]);
    }

    /**
     * Tạo chat mới nếu chưa có
     */
    public function createChat(Request $request)
    {
        $request->validate(['user_id' => 'required|exists:users,id']);

        $existingChat = Chat::where('userid', $request->user_id)
            ->where('adminid', Auth::guard('admin')->user()->adminid ?? 1)
            ->first();

        if ($existingChat) {
            return response()->json(['success' => true, 'chat_id' => $existingChat->chatid]);
        }

        $chat = Chat::create([
            'userid' => $request->user_id,
            'adminid' => Auth::guard('admin')->user()->adminid ?? 1,
            'messages' => [],
            'readStatus' => 'n',
            'createdDate' => now(),
            'ipAddress' => $request->ip() ?: '0.0.0.0'
        ]);

        return response()->json(['success' => true, 'chat_id' => $chat->chatid]);
    }
}
