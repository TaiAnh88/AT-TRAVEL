<?php

namespace App\Http\Controllers\clients;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\clients\Tours;
use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;

class TourController extends Controller
{
    private $tours;
    public function __construct(){
        $this->tours = new Tours();
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        
         $tours = $this->tours->getAllTours();
    $locations = $this->tours->getAllDestinations();
    $activeDomain = $request->domain ?? null;
    $activeLocation = $request->location ?? null;

    // 1. Lọc miền nếu có
    if ($activeDomain) {
        $tours = $this->tours->getToursByRegion($activeDomain);
        $locations = $this->tours->getDestinationsByRegion($activeDomain);
    }

    // 2. Lọc địa điểm nếu có
    if ($activeLocation) {
        $tours = $this->tours->getToursByLocation($activeLocation);
    }

    // 3. Lọc theo giá
    if ($request->filled('min_price')) {
        $minPrice = (int)$request->min_price;
        $tours = $tours->filter(fn($t) => $t->priceAdult >= $minPrice);
    }
    if ($request->filled('max_price')) {
        $maxPrice = (int)$request->max_price;
        $tours = $tours->filter(fn($t) => $t->priceAdult <= $maxPrice);
    }

    // 4. Lọc theo sao
    if ($request->filled('stars')) {
        $stars = $request->stars;
        $tours = $tours->filter(fn($t) => in_array($t->rating, $stars));
    }

    $tours = $tours->values(); // reset key

    // 5. Phân trang
    $perPage = 6;
    $currentPage = Paginator::resolveCurrentPage() ?: 1;
    $currentPageItems = $tours->slice(($currentPage - 1) * $perPage, $perPage)->all();
    $tours = new LengthAwarePaginator($currentPageItems, $tours->count(), $perPage, $currentPage, [
        'path' => Paginator::resolveCurrentPath(),
        'query' => $request->query(),
    ]);

    $title = 'Điểm đến';
    if ($activeDomain) $title = "Tour ".($activeDomain == 'b' ? 'Miền Bắc' : ($activeDomain == 't' ? 'Miền Trung' : 'Miền Nam'));
    if ($activeLocation) $title = "Tour ".$activeLocation;

    return view('clients.tour', compact('tours', 'locations', 'title', 'activeDomain'));
     
    }
    // ========== MIỀN BẮC ==========
        public function Mien_Bac()
        {
            $title = 'Du Lịch Miền Bắc';
            // Giả sử getToursByRegion('b') trả về tour đã lọc theo miền b
            $tours = $this->tours->getToursByRegion('b'); 
            $locations = $this->tours->getAllDestinations(); 
            
            $activeDomain = 'b'; // Đánh dấu miền đang hoạt động
            // Phân trang thủ công
            $perPage = 6;
            $currentPage = Paginator::resolveCurrentPage() ?: 1;
            $currentPageItems = $tours->slice(($currentPage - 1) * $perPage, $perPage)->all();
            
            $tours = new LengthAwarePaginator(
                $currentPageItems, 
                $tours->count(), 
                $perPage, 
                $currentPage, 
                ['path' => Paginator::resolveCurrentPath()]
            );
            return view('clients.tour', compact('title', 'tours', 'locations', 'activeDomain'));
        }
        // ========== MIỀN TRUNG==========
        public function Mien_Trung()
        {
            $title = 'Du Lịch Miền Trung';
            // Giả sử getToursByRegion('b') trả về tour đã lọc theo miền b
            $tours = $this->tours->getToursByRegion('t'); 
            $locations = $this->tours->getAllDestinations(); 
            
            $activeDomain = 't'; // Đánh dấu miền đang hoạt động
            // Phân trang thủ công
            $perPage = 6;
            $currentPage = Paginator::resolveCurrentPage() ?: 1;
            $currentPageItems = $tours->slice(($currentPage - 1) * $perPage, $perPage)->all();
            
            $tours = new LengthAwarePaginator(
                $currentPageItems, 
                $tours->count(), 
                $perPage, 
                $currentPage, 
                ['path' => Paginator::resolveCurrentPath()]
            );
            return view('clients.tour', compact('title', 'tours', 'locations', 'activeDomain'));
        }
        // ========== MIỀN BẮC ==========
        public function Mien_Nam()
        {
            $title = 'Du Lịch Miền Nam';
            // Giả sử getToursByRegion('b') trả về tour đã lọc theo miền b
            $tours = $this->tours->getToursByRegion('n'); 
            $locations = $this->tours->getAllDestinations(); 
            
            $activeDomain = 'n'; // Đánh dấu miền đang hoạt động
            // Phân trang thủ công
            $perPage = 6;
            $currentPage = Paginator::resolveCurrentPage() ?: 1;
            $currentPageItems = $tours->slice(($currentPage - 1) * $perPage, $perPage)->all();
            
            $tours = new LengthAwarePaginator(
                $currentPageItems, 
                $tours->count(), 
                $perPage, 
                $currentPage, 
                ['path' => Paginator::resolveCurrentPath()]
            );
            return view('clients.tour', compact('title', 'tours', 'locations', 'activeDomain'));
        }

    /**
     * Thêm method tìm kiếm
     */
    public function search(Request $request)
    {
        return $this->index($request);
    }

    // ===== Các miền =====
    public function mienBac()
    {
        $request = request()->merge(['domain' => 'b']);
        return $this->index($request);
    }

    public function mienTrung()
    {
        $request = request()->merge(['domain' => 't']);
        return $this->index($request);
    }

    public function mienNam()
    {
        $request = request()->merge(['domain' => 'n']);
        return $this->index($request);
    }

    // ===== Các địa điểm =====
    public function hanoi()
    {
        $request = request()->merge(['location' => 'Hà Nội']);
        return $this->index($request);
    }

    public function sapa()
    {
        $request = request()->merge(['location' => 'Sa Pa']);
        return $this->index($request);
    }

    public function taxua()
    {
        $request = request()->merge(['location' => 'Tà Xùa']);
        return $this->index($request);
    }

    public function halong()
    {
        $request = request()->merge(['location' => 'Hạ Long']);
        return $this->index($request);
    }

    public function halan()
    {
        $request = request()->merge(['location' => 'Hà Lan']);
        return $this->index($request);
    }

    public function hue()
    {
        $request = request()->merge(['location' => 'Huế']);
        return $this->index($request);
    }

    public function hoian()
    {
        $request = request()->merge(['location' => 'Hội An']);
        return $this->index($request);
    }

    public function dalat()
    {
        $request = request()->merge(['location' => 'Đà Lạt']);
        return $this->index($request);
    }

    public function nhatrang()
    {
        $request = request()->merge(['location' => 'Nha Trang']);
        return $this->index($request);
    }

    public function danang()
    {
        $request = request()->merge(['location' => 'Đà Nẵng']);
        return $this->index($request);
    }

    public function vungtau()
    {
        $request = request()->merge(['location' => 'Vũng Tàu']);
        return $this->index($request);
    }

    public function muinePhanthiet()
    {
        $request = request()->merge(['location' => 'Mũi Né']);
        return $this->index($request);
    }

    public function phuquoc()
    {
        $request = request()->merge(['location' => 'Phú Quốc']);
        return $this->index($request);
    }

    public function condao()
    {
        $request = request()->merge(['location' => 'Côn Đảo']);
        return $this->index($request);
    }

    public function cantho()
    {
        $request = request()->merge(['location' => 'Cần Thơ']);
        return $this->index($request);
    }
}
