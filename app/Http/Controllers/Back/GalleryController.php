<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GalleryImage;
use App\Models\GalleryVideo;
use App\Helpers\ImageHelper;

class GalleryController extends Controller
{
    /**
     * Constructor Method.
     *
     * Setting Authentication
     *
     */
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function imagesList() {

        $images = GalleryImage::latest('created_at')->get();
        return view('back.gallery.images.index', compact('images'));

    }

    public function imagesCreate() {

        return view('back.gallery.images.create');
    }

    public function imagesSave(Request $request) {

        $data = $request->all();
        $gallery = [];

        if($request->has('galleries')) {
            foreach ($request->file('galleries') as $key => $file) {
                $gallery[] = [
                        'image' => 'harrison/gallery/images/'.ImageHelper::handleUploadedImage($file,'assets/images/harrison/gallery/images'),
                        'title' =>  $data['titles'][$key]??null,
                ];
            }
        }
        
        GalleryImage::create([
            'title' =>  $data['title'],
            'description' =>  $data['description'],
            'status' =>  $data['status'],
            'sort_order' =>  $data['sort_order']??1,
            'images'    => json_encode($gallery),
        ]);

        return redirect()->route('back.gallery.images')->with('success', "Images added successfully!");
    }

    public function imagesEdit($id) {

        $image = GalleryImage::findOrFail($id);

        return view('back.gallery.images.edit', compact('image'));
    }

    public function imagesUpdate($id, Request $request) {
        $galleryImage = GalleryImage::findOrFail($id);
        $data = $request->all();
        $gallery = json_decode($galleryImage->images, true)??[];

        if(!empty($data['old_titles'])) {
            foreach($data['old_titles'] as $key => $title) {
                if(isset($gallery[$key])) { $gallery[$key]['title'] =  $title; }
            }
        }

        if($request->has('galleries')) {
            foreach ($request->file('galleries') as $key => $file) {
                $gallery[] = [
                        'image' => 'harrison/gallery/images/'.ImageHelper::handleUploadedImage($file,'assets/images/harrison/gallery/images'),
                        'title' =>  $data['titles'][$key]??null,
                ];
            }
        }
        
        $galleryImage->update([
            'title' =>  $data['title'],
            'description' =>  $data['description'],
            'status' =>  $data['status'],
            'sort_order' =>  $data['sort_order']??1,
            'images'    => json_encode($gallery),
        ]);

        return redirect()->route('back.gallery.images')->with('success', "Images updated successfully!");
    }

    public function imagesStatus($id, $status)
    {
        $gallery = GalleryImage::findOrFail($id);

        $gallery->update(['status' => $status]);

        return redirect()->back()->withSuccess(__('Status Updated Successfully.'));
    }

    public function imagesDestroy($id)
    {
        $gallery = GalleryImage::findOrFail($id);

        $gallery->delete();

        return redirect()->back()->withSuccess(__('Gallery Images deleted Successfully.'));
    }

    public function imagesIndexDestroy($id, $index)
    {
        $gallery = GalleryImage::findOrFail($id);

        $images = json_decode($gallery->images, true);

        if(isset($images[$index])){
            unset($images[$index]);
        };
        $gallery->images = json_encode($images, true);

        // print_r($images);exit;
        $gallery->save();

        return response()->json(['success' => "Item deleted successfully!"]);
    }

    public function videosList() {

        $videos = GalleryVideo::latest('created_at')->get();
        return view('back.gallery.videos.index', compact('videos'));

    }

    public function videosCreate() {
        return view('back.gallery.videos.create');
    }

    public function videosSave(Request $request) {

        $data = $request->all();
        $gallery = [];

        if($request->has('galleries')) {
            foreach ($request->file('galleries') as $key => $file) {
                $gallery[] = [
                        'image' => 'harrison/gallery/videos/'.ImageHelper::handleUploadedImage($file,'assets/images/harrison/gallery/videos'),
                        'title' =>  $data['titles'][$key]??null,
                        'link' =>  $data['links'][$key]??null,
                ];
            }
        }

        GalleryVideo::create([
            'title' =>  $data['title'],
            'description' =>  $data['description'],
            'status' =>  $data['status'],
            'sort_order' =>  $data['sort_order'],
            'bgcolor' =>  $data['bgcolor'],
            'videos'    => json_encode($gallery),
        ]);

        return redirect()->route('back.gallery.videos')->with('success', "videos added successfully!");
    }

    public function videosEdit($id) {

        $video = GalleryVideo::findOrFail($id);

        return view('back.gallery.videos.edit', compact('video'));
    }

    public function videosUpdate($id, Request $request) {
        $galleryVideo = GalleryVideo::findOrFail($id);
        $data = $request->all();
        $gallery = json_decode($galleryVideo->videos, true)??[];

        if(!empty($data['old_titles'])) {
            foreach($data['old_titles'] as $key => $title) {
                if(isset($gallery[$key])) { $gallery[$key]['title'] =  $title; }
            }
        }
        if(!empty($data['old_links'])) {
            foreach($data['old_links'] as $key => $link) {
                if(isset($gallery[$key])) { $gallery[$key]['link'] =  $link; }
            }
        }

        if($request->has('galleries')) {
            foreach ($request->file('galleries') as $key => $file) {
                $gallery[] = [
                        'image' => 'harrison/gallery/videos/'.ImageHelper::handleUploadedImage($file,'assets/images/harrison/gallery/videos'),
                        'title' =>  $data['titles'][$key]??null,
                        'link' =>  $data['links'][$key]??null,
                ];
            }
        }
        
        $galleryVideo->update([
            'title' =>  $data['title'],
            'description' =>  $data['description'],
            'status' =>  $data['status'],
            'sort_order' =>  $data['sort_order'],
            'bgcolor' =>  $data['bgcolor'],
            'videos'    => json_encode($gallery),
        ]);

        return redirect()->route('back.gallery.videos')->with('success', "videos updated successfully!");
    }

    public function videosStatus($id, $status)
    {
        $gallery = GalleryVideo::findOrFail($id);

        $gallery->update(['status' => $status]);

        return redirect()->back()->withSuccess(__('Status Updated Successfully.'));
    }

    public function videosDestroy($id)
    {
        $gallery = GalleryVideo::findOrFail($id);

        $gallery->delete();

        return redirect()->back()->withSuccess(__('Videos deleted Successfully.'));
    }

    public function videosIndexDestroy($id, $index)
    {
        $gallery = GalleryVideo::findOrFail($id);

        $videos = json_decode($gallery->videos, true);

        if(isset($videos[$index])){
            unset($videos[$index]);
        };

        $gallery->save();

        return response()->json(['success' => "Item deleted successfully!"]);
    }
}
