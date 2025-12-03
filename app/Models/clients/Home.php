<?php

namespace App\Models\clients;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Home extends Model
{
    use HasFactory;

    protected $table = 'tbl_tour';
    public function getHomeTour(){
        
        $tours = DB::table($this->table)
        ->get();

        foreach ($tours as $tour){
            //Lấy danh sách hình ảnh thuộc về tuor
            $tour->images = DB::table('tbl_images')
                ->where('tourid',$tour->tourid)
                ->pluck('imageURL');
                

            //Lấy danh sách timeline thuộc về tour
            //$tour->timeline = DB::table('tbl_timline')
                //->where('tourid',$tour->tourid)
                //->pluck('title');
        }
        return $tours;

    }

    //lấy tất cả địa điểm duy nhất
    public function getAllDestinations()
    {
        return DB::table($this->table)
            ->select('destination')
            ->where('availability', 1)
            ->whereNotNull('destination')
            ->where('destination', '!=', '')
            ->distinct()
            ->orderBy('destination')
            ->pluck('destination')
            ->toArray();
    }
}
