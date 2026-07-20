<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\GalleryImage;
use App\Models\GalleryVideo;
use App\Models\Brochure;
use App\Models\BrochureCategory;

class PagesController extends Controller
{
    public function corporateOverview() {

        $clients = Client::orderBy('sort_order','ASC')->whereStatus('1')->where('is_featured', '1')->take(10)->get();
        
        return view('front.pages.corporate-overview', compact(
            'clients',
        ));
    }
    public function missionVision() {

        return view('front.pages.mission-vision');
    }
    public function ourClient() {

        $clients = Client::orderBy('sort_order','ASC')->whereStatus('1')->get();

        return view('front.pages.our-client', compact('clients'));
    }
    public function milestones() {

        return view('front.pages.milestones');
    }
    public function awards() {

        return view('front.pages.awards');
    }
    public function newsMedia() {

        return view('front.pages.news-media');
    }
    public function gallery() {
        $images = GalleryImage::whereStatus('1')->orderBy('sort_order', 'ASC')->orderBy('created_at', 'DESC')->paginate(10);
        
        return view('front.pages.gallery', compact('images'));
    }
    public function videos() {
        $videos = GalleryVideo::whereStatus('1')->whereNotIn('title', ['PRODUCT INSTALLATION'])->orderBy('sort_order', 'ASC')->orderBy('created_at', 'DESC')->paginate(10);
        $pgTitle = "General Videos";
        return view('front.pages.videos', compact('videos', 'pgTitle'));
    }
    public function installationvideos() {
        $videos = GalleryVideo::whereStatus('1')->where('title', 'PRODUCT INSTALLATION')->orderBy('sort_order', 'ASC')->orderBy('created_at', 'DESC')->paginate(10);
        $pgTitle = "Product installation Videos";
        return view('front.pages.videos', compact('videos', 'pgTitle'));
    }

    public function brochure() {
        $categories = BrochureCategory::with('brochures')->whereStatus('1')->orderBy('sort_order', 'ASC')->get();
        
        return view('front.pages.brochure', compact('categories'));
    }
}
