<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\admin\Tour;
use App\Models\Category;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class AdminTourController extends Controller
{
    public function index()
    {
        try {
            $tours = Tour::with('images')->orderBy('tourid', 'desc')->paginate(10);
            return view('admin.tours.index', compact('tours'));
        } catch (\Exception $e) {
            // Log lỗi để debug
            Log::error('Error in AdminTourController@index: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
        //$tours = Tours::with(['category', 'destination'])
            //->latest()
            //->paginate(10);

        //return view('admin.tours.index', compact('tours'));
    }

    public function create()
    {
        return view('admin.tours.create');
    }


    public function show($id)
    {
        
        $tours = Tour::with('images')->orderBy('tourid', 'desc')->paginate(10);

    }

    public function edit($id)
    {
        $tour = Tour::findOrFail($id);
        return view('admin.tours.edit', compact('tour'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'time' => 'required|string|max:255',
            'description' => 'required|string',
            'quantity' => 'required|integer|min:1',
            'priceAdult' => 'required|numeric|min:0',
            'priceChild' => 'required|numeric|min:0',
            'destination' => 'required|string|max:255',
            'domain' => 'required|in:b,t,n',
            'availability' => 'required|boolean',
            'startDate' => 'required|date',
            'endDate' => 'required|date|after_or_equal:startDate',
            'reviews' => 'nullable|string|max:255',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        try {
            $gallery = [];
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $image->store('tours/gallery', 'public');
                    $gallery[] = $path;
                }
            }

            $validated['gallery'] = $gallery;

            Tour::create($validated);
            
            return redirect()->route('admin.tours.index')
                ->with('success', 'Tour đã được thêm thành công!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Có lỗi xảy ra khi thêm tour: ' . $e->getMessage())
                ->withInput();
        }
    }

    

    public function update(Request $request, $id)
    {
        $tour = Tour::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'time' => 'required|string|max:255',
            'description' => 'required|string',
            'quantity' => 'required|integer|min:1',
            'priceAdult' => 'required|numeric|min:0',
            'priceChild' => 'required|numeric|min:0',
            'destination' => 'required|string|max:255',
            'domain' => 'required|in:b,t,n',
            'availability' => 'required|boolean',
            'startDate' => 'required|date',
            'endDate' => 'required|date|after_or_equal:startDate',
            'reviews' => 'nullable|string|max:255',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        try {
            $gallery = $tour->gallery ?? [];

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $image->store('tours/gallery', 'public');
                    $gallery[] = $path;
                }
            }

            $validated['gallery'] = $gallery;
            $tour->update($validated);
            
            return redirect()->route('admin.tours.index')
                ->with('success', 'Tour đã được cập nhật thành công!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Có lỗi xảy ra khi cập nhật tour: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $tour = Tour::findOrFail($id);
            $tour->delete();
            
            return redirect()->route('admin.tours.index')
                ->with('success', 'Tour đã được xóa thành công!');
                
        } catch (\Exception $e) {
            Log::error('Error in AdminTourController@destroy: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Có lỗi xảy ra khi xóa tour: ' . $e->getMessage());
        }
    }

    public function uploadImages(Request $request, $tourid)
    {
        $request->validate([
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $tour = Tour::findOrFail($tourid);

        foreach ($request->file('images') as $file) {
            $path = $file->store('tours/gallery', 'public');
            $tour->images()->create([
                'imageURL' => $path,
                'description' => $request->description ?? null
            ]);
        }

        return redirect()->back()->with('success', 'Ảnh đã được tải lên thành công!');
    }

}