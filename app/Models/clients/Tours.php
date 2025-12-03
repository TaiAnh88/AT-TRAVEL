<?php

namespace App\Models\clients;

use Illuminate\Database\Eloquent\Factories\HasFactory as FactoriesHasFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\clients\Timeline;
use App\Models\clients\TourImage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

class Tours extends Model
{
    use FactoriesHasFactory;

    protected $table = 'tbl_tour';
    protected $primaryKey = 'tourid';
    public $timestamps = false;
    
    public function timeline()
    {
        return $this->hasMany(Timeline::class, 'tourid', 'tourid');
    }
    // Quan hệ ảnh
    public function images()
    {
        return $this->hasMany(TourImage::class, 'tourid', 'tourid');
    }

    // Lấy tất cả tour, kèm images và rating mặc định
    public function getAllTours(): Collection
    {
        $tours = DB::table($this->table)->where('availability',1)->get();

        foreach ($tours as $tour) {
            $tour->images = DB::table('tbl_images')
                ->where('tourid', $tour->tourid)
                ->pluck('imageURL')
                ->toArray();
            if (empty($tour->images)) $tour->images = ['default-tour.jpg'];
            $tour->rating = $tour->rating ?? 4.0;
        }

        return collect($tours);
    }
    //lấy tất cả tour
    //public function getAllTours(){
        //$allTours = DB::table($this->table)->get();
        //foreach ($allTours as $tour){
            //Lấy danh sách hình ảnh thuộc về tuor
            //$tour->images = DB::table('tbl_images')
                //->where('tourid',$tour->tourid)
                //->pluck('imageURL')
                //->toArray();

                // Thêm ảnh mặc định nếu không có ảnh
                //if (empty($tour->images)) {
                //$tour->images = ['default-tour.jpg'];

                // Thêm rating mặc định (bạn có thể thay bằng logic lấy từ database)
            //$tour->rating = $tour->rating ?? 4; // Mặc định 4 sao
            //}
                

            //Lấy danh sách timeline thuộc về tour
            //$tour->timeline = DB::table('tbl_timline')
                //->where('tourid',$tour->tourid)
                //->pluck('title');
        //}
        //return $allTours;
    //}
    
     // Lấy tour theo miền
    public function getToursByRegion(string $region): Collection
    {
        $tours = $this->getAllTours()->filter(fn($t) => $t->domain === $region);
        return $tours->values(); // reset key
    }
    // Lấy tour theo địa điểm
    public function getToursByLocation(string $location): Collection
    {
        $tours = $this->getAllTours()->filter(fn($t) => $t->destination == $location);
        return $tours->values();
    }
    // Lấy danh sách địa điểm theo miền
    public function getDestinationsByRegion(string $region): array
    {
        return $this->getToursByRegion($region)->pluck('destination')->unique()->values()->toArray();
    }
    
    //lấy chi tiết tour
    public function getTourDetail($id){
        $getTourDetail = DB::table($this->table)
        ->where('tourid',$id)
        ->first();

        if($getTourDetail){
            //Lấy danh sách hình ảnh thuộc về tuor
            $getTourDetail->images = DB::table('tbl_images')
                ->where('tourid',$getTourDetail->tourid)
                ->limit(5)
                ->pluck('imageURL')
                ->toArray();
                    

                //ấy danh sách timeline thuộc về tour
            $getTourDetail->timeline = DB::table('tbl_timline')
                ->where('tourid',$getTourDetail->tourid)
                ->get()
                ->toArray();
            
        }
            
        
        return $getTourDetail;
    }

    //lấy địa điểm theo miền
    public function getDestinationsByDomain($domain)
    {
        return DB::table($this->table)
            ->select('destination')
            ->where('domain', $domain)
            ->whereNotNull('destination')
            ->where('destination', '!=', '')
            ->distinct()
            ->orderBy('destination')
            ->pluck('destination')
            ->toArray();
    }
    

     // Lấy tất cả địa điểm
    public function getAllDestinations(): array
    {
        return $this->getAllTours()->pluck('destination')->unique()->values()->toArray();
    }

    
    // Thêm vào Model Tours
    public function getFeaturedTours($limit = 8)
    {
        $tours = DB::table($this->table)
            ->where(function($query) {
                $query->where('availability', 1)
                    ->orWhere('availability', 't')
                    ->orWhere('availability', true);
            })
            ->where(function($query) {
                // Có thể thêm điều kiện để chọn tour nổi bật
                // Ví dụ: tour có rating cao, hoặc tour mới nhất
                $query->where('reviews', '>', 4) // Rating > 4
                    ->orWhere('startDate', '>=', now()->format('Y-m-d')); // Tour sắp diễn ra
            })
            ->orderBy('reviews', 'desc') // Sắp xếp theo rating cao nhất
            ->orderBy('startDate', 'asc') // Sau đó theo ngày gần nhất
            ->limit($limit)
            ->get();

        foreach ($tours as $tour) {
            $tour->images = DB::table('tbl_images')
                ->where('tourid', $tour->tourid)
                ->pluck('imageURL')
                ->toArray();

            if (empty($tour->images)) {
                $tour->images = ['default-tour.jpg'];
            }
            
            // Format rating
            $tour->rating = $tour->reviewer ?? 4.0;
            $tour->formattedRating = number_format($tour->rating, 1);
        }

        return $tours;
    }

    // Thêm vào Model Tours
    public function getLatestTours($limit = 6)
    {
        $tours = DB::table($this->table)
            ->where(function($query) {
                $query->where('availability', 1)
                    ->orWhere('availability', 't')
                    ->orWhere('availability', true);
            })
            ->orderBy('tourid', 'desc') // Sắp xếp theo ID giảm dần (tour mới nhất)
            ->limit($limit)
            ->get();

        foreach ($tours as $tour) {
            $tour->images = DB::table('tbl_images')
                ->where('tourid', $tour->tourid)
                ->pluck('imageURL')
                ->toArray();

            if (empty($tour->images)) {
                $tour->images = ['default-tour.jpg'];
            }
            
            // Thêm rating mặc định
            $tour->rating = 4.5;
            $tour->formattedRating = number_format($tour->rating, 1);
        }

        return $tours;
    }
}
