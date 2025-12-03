<?php

namespace App\Http\Controllers;

use App\Models\admin\Chat;
use App\Models\admin\Tour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class ChatController extends Controller
{
    public function getOrCreateChat(Request $request)
    {
        try {
            $user_id = $request->user_id;

            if (!$user_id) {
                return response()->json(['success' => false, 'message' => 'Thiếu user_id'], 400);
            }

            $chat = Chat::where('userid', $user_id)->first();

            if (!$chat) {
                $chat = Chat::create([
                    'userid' => $user_id,
                    'adminid' => 1,
                    'messages' => [],
                    'readStatus' => 'n',
                    'createdDate' => now(),
                    'ipAddress' => $request->ip(),
                    'has_sent_welcome' => false,
                    'has_sent_auto_tour' => false,
                ]);
                $this->sendWelcomeMessage($chat);
            }

            return response()->json([
                'success' => true,
                'chat_id' => $chat->chatid
            ]);

        } catch (\Exception $e) {
            Log::error('getOrCreateChat error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Lỗi hệ thống'], 500);
        }
    }

    private function sendWelcomeMessage($chat)
    {
        $welcome = "Xin chào! Tôi có thể giúp gì cho bạn?\n\nBạn có thể hỏi về tour, giá cả, lịch trình hoặc đặt tour ngay nhé!";

        $chat->messages[] = [
            'sender' => 'admin',
            'content' => $welcome,
            'time' => now()->format('H:i'),
            'timestamp' => now()->toDateTimeString(),
            'type' => 'welcome'
        ];
        $chat->has_sent_welcome = true;
        $chat->save();
    }

    // ← HÀM CHÍNH – ĐÃ SỬA HOÀN HẢO, KHÔNG LỖI 500 NỮA
    public function sendCustomerMessage(Request $request)
    {
        try {
            $message  = trim($request->message);
            $userId   = $request->user_id;
            $userName = $request->user_name ?? 'Khách';

            if (!$message || !$userId) {
                return response()->json(['success' => false, 'message' => 'Thiếu dữ liệu'], 400);
            }

            $chat = Chat::where('userid', $userId)->first();

            if (!$chat) {
                $chat = Chat::create([
                    'userid' => $userId,
                    'adminid' => 1,
                    'messages' => [],
                    'readStatus' => 'n',
                    'createdDate' => now(),
                    'ipAddress' => $request->ip(),
                    'has_sent_welcome' => false,
                    'has_sent_auto_tour' => false,
                ]);
                $this->sendWelcomeMessage($chat);
            }

            // Thêm tin nhắn khách
            $chat->messages[] = [
                'sender' => 'customer',
                'content' => $message,
                'time' => now()->format('H:i'),
                'timestamp' => now()->toDateTimeString(),
                'type' => 'text'
            ];

            $chat->readStatus = 'n';
            $chat->save();

            // GỢI Ý TOUR TỰ ĐỘNG – CHỈ 1 LẦN DUY NHẤT
            if (!$chat->has_sent_auto_tour) {
                $this->trySendAutoTourSuggestion($chat, $message);
                $chat->has_sent_auto_tour = true;
                $chat->save();
            }

            return response()->json([
                'success' => true,
                'chat_id' => $chat->chatid
            ]);

        } catch (\Exception $e) {
            Log::error('sendCustomerMessage error: ' . $e->getMessage() . ' | Line: ' . $e->getLine());
            return response()->json(['success' => false, 'message' => 'Lỗi hệ thống'], 500);
        }
    }

    private function trySendAutoTourSuggestion($chat, $customerMessage)
    {
        $lower = strtolower($customerMessage);

        $locations = [
            'hà nội|hanoi' => 'Hà Nội',
            'sapa|sa pa' => 'Sapa',
            'đà nẵng|danang' => 'Đà Nẵng',
            'hội an|hoian' => 'Hội An',
            'phú quốc|phuquoc' => 'Phú Quốc',
            'đà lạt|dalat' => 'Đà Lạt',
            'nha trang|nhatrang' => 'Nha Trang',
            'hạ long|halong' => 'Hạ Long',
        ];

        foreach ($locations as $keywords => $location) {
            if (preg_match("/($keywords)/i", $lower)) {
                $this->sendOneTourByLocation($chat, $location);
                return;
            }
        }

        if (preg_match('/\b(tour|du lịch|đi đâu|gợi ý|đặt tour)\b/i', $lower)) {
            $this->sendOnePopularTour($chat);
        }
    }

    private function sendOneTourByLocation($chat, $location)
    {
        $tour = Tour::where('availability', 1)
            ->where(function($q) use ($location) {
                $q->where('destination', 'like', "%{$location}%")
                  ->orWhere('title', 'like', "%{$location}%");
            })
            ->inRandomOrder()
            ->first();

        if (!$tour) {
            $this->sendOnePopularTour($chat);
            return;
        }

        $this->appendTourMessage($chat, $tour, "Tour {$location} đang hot:");
    }

    private function sendOnePopularTour($chat)
    {
        $tour = Tour::where('availability', 1)->inRandomOrder()->first();
        if ($tour) {
            $this->appendTourMessage($chat, $tour, "Tour đang hot nhất hiện tại:");
        }
    }

    private function appendTourMessage($chat, $tour, $title)
    {
        $msg = "{$title}\n\n";
        $msg .= " {$tour->title}\n";
        $msg .= " {$tour->destination} • {$tour->time}\n";
        $msg .= " Giá: " . number_format($tour->priceAdult, 0, ',', '.') . " VNĐ\n";
        if ($tour->startDate) {
            $msg .= " " . Carbon::parse($tour->startDate)->format('d/m/Y') . "\n";
        }
        $msg .= " " . route('tourdetail', $tour->tourid);

        $chat->messages[] = [
            'sender' => 'admin',
            'content' => $msg,
            'time' => now()->format('H:i'),
            'timestamp' => now()->toDateTimeString(),
            'type' => 'auto_tour'
        ];
        $chat->save();
    }
    public function getChatMessages($chatId)
    {
        try {
            $chat = Chat::find($chatId);
            
            if (!$chat) {
                return response()->json([
                    'success' => false,
                    'message' => 'Chat không tồn tại'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'messages' => $chat->messages ?? [],
                'chat_id' => $chat->chatid
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi tải tin nhắn: ' . $e->getMessage()
            ], 500);
        }
    }

    public function checkMessages(Request $request)
    {
        try {
            $request->validate([
                'user_id' => 'required'
            ]);

            $chat = Chat::where('userid', $request->user_id)->first();

            if (!$chat) {
                return response()->json([
                    'has_new_messages' => false,
                    'messages' => []
                ]);
            }

            $messages = $chat->messages ?? [];
            $newMessages = array_filter($messages, function($msg) {
                return $msg['sender'] === 'admin';
            });

            return response()->json([
                'has_new_messages' => !empty($newMessages),
                'messages' => array_values($newMessages),
                'chat_id' => $chat->chatid
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'has_new_messages' => false,
                'messages' => [],
                'error' => $e->getMessage()
            ]);
        }
    }

    public function markAsRead(Request $request)
    {
        try {
            $request->validate([
                'chat_id' => 'required|exists:tbl_chat,chatid'
            ]);

            $chat = Chat::find($request->chat_id);
            
            if ($chat) {
                $chat->readStatus = 'y';
                $chat->save();
            }

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Tìm kiếm tour để gợi ý cho khách hàng
     */
    public function searchTours(Request $request)
    {
        try {
            $keyword = $request->keyword;
            
            $tours = Tour::where('availability', 1)
                ->where(function($query) use ($keyword) {
                    $query->where('title', 'like', "%{$keyword}%")
                          ->orWhere('destination', 'like', "%{$keyword}%")
                          ->orWhere('description', 'like', "%{$keyword}%");
                })
                ->orderBy('tourid', 'desc')
                ->take(5)
                ->get(['tourid', 'title', 'priceAdult', 'priceChild', 'destination', 'time', 'startDate', 'endDate']);

            return response()->json([
                'success' => true,
                'tours' => $tours
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi tìm kiếm tour: ' . $e->getMessage()
            ], 500);
        }
    }
}

