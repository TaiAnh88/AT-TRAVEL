<?php

namespace App\Http\Controllers\clients;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\clients\Home;
use App\Models\clients\Tours;
use App\Models\clients\Blog;
use App\Models\clients\User;

class HomeController extends Controller
{
    private $homeTour;
    private $tours;
    public function __construct(){
        $this->homeTour = new Home();
        $this->tours = new Tours();
    }
    public function index(Request $request)
    {
        // Lấy tour yêu thích
        $featuredTours = $this->tours->getFeaturedTours(8);
        $recentBlogs = Blog::where('status', 1)
                           ->orderBy('created_at', 'DESC')
                           ->limit(4) // Hiển thị 4 bài blog gần nhất
                           ->get();
        
        // Các dữ liệu khác cho trang chủ
        $latestTours = $this->tours->getLatestTours(6); // Nếu có phương thức này
        $popularDestinations = $this->tours->getAllDestinations();

        //1. Xác định tiêu đề
        $isSearching = $request->hasAny(['destination', 'location']);
        $title = 'Trang chủ';
        $tour = $this->homeTour->getHomeTour();
        $locations = $this->homeTour->getAllDestinations();

        $tours = collect($tour);

         if ($isSearching) {
            
            // Lọc theo điểm đến (tìm kiếm trong title và destination)
            if ($request->filled('destination')) {
                $searchTerm = $request->destination;
                $tours = $tours->filter(function($tour) use ($searchTerm) {
                    return stripos($tour->title, $searchTerm) !== false || 
                        stripos($tour->destination, $searchTerm) !== false;
                });
            }
            
            // Lọc theo địa điểm cụ thể
            if ($request->filled('location')) {
                $location = $request->location;
                $tours = $tours->filter(function($tour) use ($location) {
                    return $tour->destination == $location;
                });
            }

             return view('clients.tour', compact('title', 'tours', 'locations'));
         }

        //dd($tour);
        return view('clients.home', compact('title','tour','locations','featuredTours', 'latestTours', 'popularDestinations','recentBlogs'));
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
    public function show(string $id)
    {
        //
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
