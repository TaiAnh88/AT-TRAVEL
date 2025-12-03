<?php

namespace App\Http\Controllers\clients;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\clients\Tours;
use App\Models\clients\Review;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class TourDetailsController extends Controller
{
    private $tour;

    public function __construct()
    {
        $this->tour = new Tours();
    }

    public function index($id )
    { 
        $title ='Chi tiết tour' . $id;
            

            $tourDetail = $this->tour->getTourDetail($id);

            if (!$tourDetail) {
            abort(404, 'Không tìm thấy tour này.');
        }
        // Lấy thông tin tour
        $tourDetail = Tours::with('timeline')->findOrFail($id);

        // Lấy ảnh của tour
        $images = DB::table('tbl_images')
            ->where('tourid', $id)
            ->pluck('imageURL') // chỉ lấy cột imageURL
            ->toArray(); // chuyển thành mảng để view dễ dùng

        // Lấy danh sách đánh giá
        $reviews = Review::where('tourid', $id)
                         ->with('user')
                         ->orderByDesc('timestamp')
                         ->get();

        // Tính điểm trung bình và tổng số đánh giá
        $averageRating = $reviews->avg('rating') ?? 0;
        $totalReviews = $reviews->count();

       // ✅ Gán thêm images vào đối tượng tourDetail
        $tourDetail->images = $images;
       
       
        //dd($tourDetail->timeline);
        return view('clients.tourdetail',compact('title','tourDetail','reviews', 'averageRating', 'totalReviews') );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $tourDetail = Tours::with('timeline')->findOrFail($id);
        $reviews = Review::where('tourid', $id)
                        ->with('user')
                        ->orderByDesc('timestamp')
                        ->get();

        // Lấy tất cả đánh giá cho tour
        $reviews = Review::where('tourid', $id)
                        ->with('user')
                        ->orderByDesc('timestamp')
                        ->get();

        // Tính trung bình sao và tổng số đánh giá
        $averageRating = $reviews->avg('rating') ?? 0;
        $totalReviews = $reviews->count();
        return view('clients.pages.tour-detail', compact('tourDetail', 'reviews', 'averageRating', 'totalReviews'));
    }

    public function storeReview(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|numeric|min:1|max:5',
            'comment' => 'required|string|max:255',
        ]);

        // ✅ Kiểm tra session thay vì Auth
        if (!session()->has('user')) {
            return redirect()->route('login')->with('error', 'Bạn cần đăng nhập để gửi đánh giá.');
        }

        $user = session('user');

        // ✅ Lưu vào CSDL
        DB::table('tbl_reviews')->insert([
        'tourid' => $id,
        'userid' => $user['userid'],
        'rating' => $request->rating,
        'comment' => $request->comment,
        'timestamp' => now()
        ]);

        return redirect()->back()->with('success', 'Cảm ơn bạn đã gửi đánh giá!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
