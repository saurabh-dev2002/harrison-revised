@extends('master.front')
@section('meta')
    <meta name="keywords" content="{{ $setting->meta_keywords }}">
    <meta name="description" content="{{ $setting->meta_description }}">
@endsection

@section('content')

    @php
        function renderStarRating($rating, $maxRating = 5)
        {
            $fullStar = "<i class = 'far fa-star filled'></i>";
            $halfStar = "<i class = 'far fa-star-half filled'></i>";
            $emptyStar = "<i class = 'far fa-star'></i>";
            $rating = $rating <= $maxRating ? $rating : $maxRating;

            $fullStarCount = (int) $rating;
            $halfStarCount = ceil($rating) - $fullStarCount;
            $emptyStarCount = $maxRating - $fullStarCount - $halfStarCount;

            $html = str_repeat($fullStar, $fullStarCount);
            $html .= str_repeat($halfStar, $halfStarCount);
            $html .= str_repeat($emptyStar, $emptyStarCount);
            $html = $html;
            return $html;
        }

        function isMobileDevice() {
            // return is_numeric(strpos(strtolower($_SERVER["HTTP_USER_AGENT"]), "mobile"));

            if (preg_match('/(tablet|ipad|playbook)|(android(?!.*mobile))/i', strtolower($_SERVER['HTTP_USER_AGENT']))) {
                return false;
            }

            if (preg_match('/(up.browser|up.link|mmp|symbian|smartphone|midp|wap|phone|android|iemobile|w3c|acs\-|alav|alca|amoi|audi|avan|benq|bird|blac|blaz|brew|cell|cldc|cmd\-|dang|doco|eric|hipt|inno|ipaq|java|jigs|kddi|keji|leno|lg\-c|lg\-d|lg\-g|lge\-|maui|maxo|midp|mits|mmef|mobi|mot\-|moto|mwbp|nec\-|newt|noki|palm|pana|pant|phil|play|port|prox|qtek|qwap|sage|sams|sany|sch\-|sec\-|send|seri|sgh\-|shar|sie\-|siem|smal|smar|sony|sph\-|symb|t\-mo|teli|tim\-|tosh|tsm\-|upg1|upsi|vk\-v|voda|wap\-|wapa|wapi|wapp|wapr|webc|winw|winw|xda|xda\-|Googlebot-Mobile)/i', strtolower($_SERVER['HTTP_USER_AGENT']))) {
                return true;
            }

            return false;
        }
    @endphp

        @if(isMobileDevice())







        <!-- start mobile slider section -->
        <section class="p-0">
            <div class="container-fluid position-relative">
                <div class="row">
                    <div class="swiper-container white-move swiper-light-pagination" data-slider-options='{ "slidesPerView": 1, "loop": true, "autoplay": { "delay": 4500, "disableOnInteraction": false },  "pagination": { "el": ".swiper-pagination", "clickable": true }, "navigation": { "nextEl": ".swiper-button-next-nav", "prevEl": ".swiper-button-previous-nav" }, "keyboard": { "enabled": true, "onlyInViewport": true }, "effect": "slide" }'>
                        <div class="swiper-wrapper">
                            @foreach ($sliders as $slider)
                                @php $banner = (isMobileDevice() && !empty($slider->mobile_photo))?$slider->mobile_photo:$slider->photo; @endphp
                            <!-- start slider item -->
                            <div class="swiper-slide">
                                <img src="{{ asset('assets/images/' . $banner) }}">
                            </div>
                            @endforeach
                            <!-- end slider item -->
                        </div>
                        <!-- start slider pagination -->
                        <!--<div class="swiper-pagination swiper-light-pagination"></div>-->
                        <!-- end slider pagination -->
                        <!-- start slider navigation -->
                        <div class="swiper-button-previous-nav swiper-button-prev slider-navigation-style-05"><i class="line-icon-Arrow-OutLeft font-size-50"></i></div>
                        <div class="swiper-button-next-nav swiper-button-next slider-navigation-style-05"><i class="line-icon-Arrow-OutRight font-size-50"></i></div>
                        <!-- end slider navigation -->
                    </div>
                </div>
            </div>
        </section>
        <!-- end mobile slider section -->

        @else

        <!-- start slider section -->
        <section class="p-0" style="height:600px;">
            <div class="container-fluid position-relative">
                <div class="row">
                    <div class="swiper-container swiper-new-css full-screen md-h-700px sm-h-450px white-move swiper-light-pagination" data-slider-options='{ "slidesPerView": 1, "loop": true, "autoplay": { "delay": 4500, "disableOnInteraction": false },  "pagination": { "el": ".swiper-pagination", "clickable": true }, "navigation": { "nextEl": ".swiper-button-next-nav", "prevEl": ".swiper-button-previous-nav" }, "keyboard": { "enabled": true, "onlyInViewport": true }, "effect": "slide" }'>
                        <div class="swiper-wrapper">
                            @foreach ($sliders as $slider)
                                @php $banner = (isMobileDevice() && !empty($slider->mobile_photo))?$slider->mobile_photo:$slider->photo; @endphp
                                <!-- start slider item -->
                                <div class="swiper-slide cover-background" style="background-image:url('{{ asset('assets/images/' . $banner) }}'); width: 100%; height: 100%; object-fit: cover;">
                                    <div class="container h-100">
                                        <div class="row h-100">
                                            <div class="col-12 col-xl-8 col-sm-6 d-flex flex-column justify-content-center h-100">
                                                <!-- <h1 class="alt-font font-weight-700 title-large ong-color text-uppercase letter-spacing-minus-4px margin-55px-bottom sm-letter-spacing-minus-1px sm-margin-30px-bottom  md-no-text-shadow xs-w-85 mx-auto mx-sm-0">New Age Hardware Furnishing</h1>
                                                <a href="javascript:void(0)"><img src="images/btn.jpg" alt=""></a> -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- end slider item -->
                            @endforeach
                        </div>
                        <!-- start slider pagination -->
                        <!--<div class="swiper-pagination swiper-light-pagination"></div>-->
                        <!-- end slider pagination -->
                        <!-- start slider navigation -->
                        <div class="swiper-button-previous-nav swiper-button-prev slider-navigation-style-05"><i class="line-icon-Arrow-OutLeft font-size-50"></i></div>
                        <div class="swiper-button-next-nav swiper-button-next slider-navigation-style-05"><i class="line-icon-Arrow-OutRight font-size-50"></i></div>
                        <!-- end slider navigation -->
                    </div>
                </div>
            </div>
        </section>
        <!-- end slider section -->
        @endif
        @if(!empty($flashNews))
        <section class="news-wp">
            <div class="fluid-container">
                <div class="row">
                    <div class="col-12 col-lg-12">

                        @foreach ($flashNews as $flashNew)
                        <div class="label ripple">Flash news</div>
                        <div class="Marquee">
                        <marquee onMouseOver="this.stop()" onMouseOut="this.start()" Scrollamount=5>
                            <div class="Marquee-content">
                                <div class="Marquee-tag"> <a href="{{$flashNews[0]->url }}" target="_blank" class="text-white">{{$flashNews[0]->text}}</a></div>
                            </div>
                        </marquee>
                        @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @endif
        <!-- start section -->
        <section class="overflow-visible cover-background wow animate__fadeIn home_ab bg1-a">
            <div class="container">
                <div class="row align-items-center justify-content-center">
                    <div class="col-12 col-lg-6 col-md-10 margin-twenty-five-top lg-margin-30px-top md-margin-9-rem-bottom sm-margin-9-rem-bottom wow animate__fadeIn" data-wow-delay="0.2s">
                        <div class="about-mobile position-absolute right-15px bottom-0px w-65 lg-bottom-minus-50px xs-bottom-minus-25px" data-parallax-layout-ratio="1.1">
                            <img src="{{ asset('assets/harrison/images/about.jpg') }}" alt="" />
                        </div>
                        <div class="w-50 overflow-hidden position-relative md-w-70">
                            <img src="{{ asset('assets/harrison/images/about1.jpg') }}" alt="" />
                        </div>
                    </div>
                    <div class="col-12 col-lg-5 offset-lg-1 col-md-10 wow animate__fadeIn home_ab_right_cont" data-wow-delay="0.4s">
                        <div class="alt-font font-weight-500 margin-30px-bottom media"><span class="w-30px h-1px bg-white opacity-7 align-self-center margin-20px-right"></span><div class="media-body"><span class="text-white text-uppercase">Welcome to harrison locks</span></div></div>
                        <h5 class="alt-font text-uppercase text-extra-dark-gray font-weight-700 w-85 margin-30px-bottom xl-w-100">Pioneers in the Lock & Hardware Industry in India</h5>
                        <p class="w-75 xl-w-100"><span class="se">Quality at its core</span> Our R & D department is always at work to improve quality, looks and style.</p>
                        <p class="w-75 xl-w-100"><span class="se">Brand leader in the segment for over 7 decades</span> Thanks to the trust shown by our customers over these years. We look forward to a longer journey ahead with you!</p>
                        <a href="{{ url('corporate-overview') }}" class="btn btn-fancy btn-large btn-dark-gray margin-20px-top">Read More</a>
                    </div>
                </div>
            </div>
        </section>
        <!-- end section -->

        <!-- start section -->
        <section class="bg2-b">
            <div class="container-fuild">
                <div class="row justify-content-center">
                    <div
                        class="col-12 col-md-12 text-center margin-3-rem-bottom lg-margin-3-rem-bottom md-margin-3-rem-bottom wow animate__fadeIn">
                        <span class="alt-font font-weight-500 text-uppercase d-block margin-10px-bottom">Explore our range of
                            products</span>
                        <h5 class="alt-font font-weight-700 text-uppercase text-extra-dark-gray letter-spacing-minus-1px m-0">Products catering to your varying needs</h5>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 filter-content">
                        <ul
                            class="portfolio-boxed portfolio-wrapper grid grid-loading grid-4col xl-grid-4col lg-grid-3col md-grid-2col sm-grid-2col xs-grid-1col gutter-large text-center">
                            <li class="grid-sizer"></li>
                            <!-- start portfolio item -->
                            <li class="grid-item grid-item-double wow animate__fadeIn">
                                <a href="{{ url('category/padlock') }}">
                                    <div class="portfolio-box">
                                        <div class="portfolio-image">
                                            <img src="{{ asset('assets/harrison/images/door-handle.jpg') }}" alt="" />
                                            <div class="portfolio-hover justify-content-end d-flex flex-column">
                                                <div
                                                    class="bg-white padding-30px-lr padding-15px-tb w-100 d-flex align-items-center align-self-end text-left border-radius-3px xl-padding-20px-lr">
                                                    <div class="mr-auto">
                                                        <div class="font-weight-500 alt-font text-extra-dark-gray text-uppercase">Brass Cupboard Lock</div>
                                                    </div>
                                                    <!-- <div class="ml-auto"><i
                                                            class="line-icon-Arrow-OutRight icon-extra-medium text-extra-dark-gray position-relative top-3px"></i>
                                                    </div> -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <!-- end portfolio item -->
                            <!-- start portfolio item -->
                            <li class="grid-item photography wow animate__fadeIn">
                                <a href="{{ url('catalog') }}">
                                    <div class="portfolio-box">
                                        <div class="portfolio-image">
                                            <img src="{{ asset('assets/harrison/images/cabinet-pull-handles.jpg') }}" alt="" />
                                            <div class="portfolio-hover justify-content-end d-flex flex-column">
                                                <div
                                                    class="bg-white padding-30px-lr padding-15px-tb w-100 d-flex align-items-center align-self-end text-left border-radius-3px xl-padding-20px-lr">
                                                    <div class="mr-auto">
                                                        <div
                                                            class="font-weight-500 alt-font text-extra-dark-gray text-uppercase">
                                                            Cabinet Handle</div>
                                                    </div>
                                                    <!-- <div class="ml-auto"><i
                                                            class="line-icon-Arrow-OutRight icon-extra-medium text-extra-dark-gray  position-relative top-3px"></i>
                                                    </div> -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <!-- end portfolio item -->
                            <!-- start portfolio item -->
                            <li class="grid-item logos web photography wow animate__fadeIn">
                                <a href="{{ url('category/godown-lock') }}">
                                    <div class="portfolio-box">
                                        <div class="portfolio-image">
                                            <img src="{{ asset('assets/harrison/images/mortise-lock.jpg') }}" alt="" />
                                            <div class="portfolio-hover justify-content-end d-flex flex-column">
                                                <div
                                                    class="bg-white padding-30px-lr padding-15px-tb w-100 d-flex align-items-center align-self-end text-left border-radius-3px xl-padding-20px-lr">
                                                    <div class="mr-auto">
                                                        <div
                                                            class="font-weight-500 alt-font text-extra-dark-gray text-uppercase">
                                                            Godown Lock</div>
                                                    </div>
                                                    <!-- <div class="ml-auto"><i
                                                            class="line-icon-Arrow-OutRight icon-extra-medium text-extra-dark-gray  position-relative top-3px"></i>
                                                    </div> -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <!-- end portfolio item -->
                            <!-- start portfolio item -->
                            <li class="grid-item grid-item-double branding photography web wow animate__fadeIn">
                                <a href="{{ url('category/godown-lock') }}">
                                    <div class="portfolio-box">
                                        <div class="portfolio-image">
                                            <img src="{{ asset('assets/harrison/images/cylinders.jpg') }}" alt="" />
                                            <div class="portfolio-hover justify-content-end d-flex flex-column">
                                                <div
                                                    class="bg-white padding-30px-lr padding-15px-tb w-100 d-flex align-items-center align-self-end text-left border-radius-3px xl-padding-20px-lr">
                                                    <div class="mr-auto">
                                                        <div
                                                            class="font-weight-500 alt-font text-extra-dark-gray text-uppercase">
                                                            Main Door Lock</div>
                                                    </div>
                                                    <!-- <div class="ml-auto"><i
                                                            class="line-icon-Arrow-OutRight icon-extra-medium text-extra-dark-gray  position-relative top-3px"></i>
                                                    </div> -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <!-- end portfolio item -->
                            <!-- start portfolio item -->
                            <li class="grid-item logos photography wow animate__fadeIn">
                                <a href="{{ url('category/furniture-hardware') }}">
                                    <div class="portfolio-box">
                                        <div class="portfolio-image">
                                            <img src="{{ asset('assets/harrison/images/main-door-lock.jpg') }}" alt="" />
                                            <div class="portfolio-hover justify-content-end d-flex flex-column">
                                                <div
                                                    class="bg-white padding-30px-lr padding-15px-tb w-100 d-flex align-items-center align-self-end text-left border-radius-3px xl-padding-20px-lr">
                                                    <div class="mr-auto">
                                                        <div
                                                            class="font-weight-500 alt-font text-extra-dark-gray text-uppercase">
                                                            Hydraulic Hinges</div>
                                                    </div>
                                                    <!-- <div class="ml-auto"><i
                                                            class="line-icon-Arrow-OutRight icon-extra-medium text-extra-dark-gray  position-relative top-3px"></i>
                                                    </div> -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <!-- end portfolio item -->
                            <!-- start portfolio item -->
                            <li class="grid-item logos branding wow animate__fadeIn">
                                <a href="{{ url('catalog') }}">
                                    <div class="portfolio-box">
                                        <div class="portfolio-image">
                                            <img src="{{ asset('assets/harrison/images/godwn-shutter.jpg') }}" alt="" />
                                            <div class="portfolio-hover justify-content-end d-flex flex-column">
                                                <div
                                                    class="bg-white padding-30px-lr padding-15px-tb w-100 d-flex align-items-center align-self-end text-left border-radius-3px xl-padding-20px-lr">
                                                    <div class="mr-auto">
                                                        <div
                                                            class="font-weight-500 alt-font text-extra-dark-gray text-uppercase">
                                                            kitchen</div>
                                                    </div>
                                                    <!-- <div class="ml-auto"><i
                                                            class="line-icon-Arrow-OutRight icon-extra-medium text-extra-dark-gray  position-relative top-3px"></i>
                                                    </div> -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>


        <!-- end section -->

        <!-- start section -->
        <section class="bg3-c">
            <div class="container">
                <div class="row align-items-center justify-content-center">
                    <div class="col-12 col-lg-4 col-sm-12 text-center text-lg-left md-margin-5-rem-bottom wow animate__fadeIn" data-wow-delay="0.2s">
                        <h5 class="alt-font font-weight-700 text-uppercase text-extra-dark-gray letter-spacing-minus-1px m-0">Planning your new home or renovating the old one?</h5>
                        <p>Let us help you execute it in a better way. The idea is to connect you with one of our experts to get your dream home become a reality! Choose from one of our empanelled Architect/Interior designer today!</p>
                        <a href="{{ url('architect-and-designer-connect') }}" class="btn btn-fancy btn-large btn-dark-gray margin-20px-top">connect with an architect</a>
                    </div>
                    <div class="col-12 col-xl-7 offset-xl-1 col-lg-8 wow animate__fadeInRight" data-wow-delay="0.4s">
                        <div class="swiper-simple-arrow-style-1">
                            <div class="swiper-container black-move" data-slider-options='{ "loop": true, "slidesPerView": 1, "spaceBetween": 0, "observer": true, "observeParents": true, "keyboard": { "enabled": true, "onlyInViewport": true }, "autoplay": { "delay": 3000, "disableOnInteraction": false }, "effect": "slide" }'>
                                <div class="swiper-wrapper">
                                    @foreach($testimonials as $testimonial)
                                    @php $photo = $testimonial->photo??'dummy-user.jpg'; @endphp
                                    <!-- start testimonials item -->
                                    <div class="swiper-slide text-center">
                                        <div class="feature-box feature-box-left-icon-middle">
                                            <div class="feature-box-icon margin-50px-right xs-margin-15px-right">
                                                <img class="rounded-circle w-180px h-180px sm-w-150px sm-h-150px xs-w-80px xs-h-80px" src="{{ asset('assets/images/'.$photo) }}" alt=""/>
                                            </div>
                                            <div class="feature-box-content">
                                                <p class="w-85 lg-w-100">{{ $testimonial->message }}</p>
                                                <div class="text-extra-dark-gray alt-font text-uppercase font-weight-600 line-height-20px">{{ $testimonial->name }}</div>
                                                <span class="alt-font text-small text-uppercase">{{ $testimonial->subject }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- end testimonials item -->
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- end section -->

        <!-- start section -->
        <section class="bg-penguin-white position-relative bg4-d">
            <div class="container">
                <div class="row justify-content-lg-center">

                </div>
                <div class="row align-items-center">
                    <div class="col-12 col-md-6 col-xl-3 col-lg-4 position-relative padding-2-rem-top md-no-padding-top md-margin-5-rem-bottom wow animate__fadeIn"
                        data-wow-delay="0.2s">
                        <span class="alt-font margin-20px-bottom d-block text-uppercase font-weight-500">Our Premium Products</span>
                        <h6
                            class="alt-font text-uppercase text-extra-dark-gray font-weight-700 margin-40px-bottom md-margin-20px-bottom">
                            We turn smart concepts into durable, safe home solutions</h6>
                        <div class="swiper-button-next-nav-2 swiper-button-next slider-navigation-style-06"><i
                                class="line-icon-Arrow-OutRight"></i></div>
                        <div class="swiper-button-previous-nav-2 swiper-button-prev slider-navigation-style-06"><i
                                class="line-icon-Arrow-OutLeft"></i></div>
                    </div>

                    <div class="col-12 col-lg-8 offset-xl-1 wow animate__fadeInRight" data-wow-delay="0.4s">
                        <div class="testimonials-carousel-style-02 swiper-simple-arrow-style-2">
                            <div class="swiper-container black-move"
                                data-slider-options='{ "loop": true, "slidesPerView": 1, "spaceBetween": 0, "observer": true, "observeParents": true, "autoplay": { "delay": 3000, "disableOnInteraction": false },  "navigation": { "nextEl": ".swiper-button-next-nav-2", "prevEl": ".swiper-button-previous-nav-2" }, "keyboard": { "enabled": true, "onlyInViewport": true }, "breakpoints": { "992": { "slidesPerView": 3 }, "768": { "slidesPerView": 2 } }, "effect": "slide" }'>
                                <div class="swiper-wrapper">
                                    <!-- start fancy text box slider item -->
                                    <div class="swiper-slide text-center padding-15px-all">
                                        <div
                                            class="feature-box-show-hover box-shadow-small-hover feature-box-bg-white-hover img-radius">
                                            <a href="{{ url('category/ball-bearing-slides') }}">
                                                <img src="{{ asset('assets/harrison/images/premium-products/ball-bearing.jpg') }}">
                                            </a>
                                        </div>
                                        <a href="{{ url('category/ball-bearing-slides') }}">
                                            <div class="move-bottom-top margin-15px-top">
                                                <div class="move-btn">2-Ball Bearing Butt Hinges</div>
                                            </div>
                                        </a>
                                    </div>

                                    <div class="swiper-slide text-center padding-15px-all">
                                        <div
                                            class="feature-box-show-hover box-shadow-small-hover feature-box-bg-white-hover img-radius">
                                            <a href="{{ url('catalog') }}">
                                                <img src="{{ asset('assets/harrison/images/premium-products/caninet-handle.jpg') }}">
                                            </a>
                                        </div>
                                        <a href="{{ url('catalog') }}">
                                            <div class="move-bottom-top margin-15px-top">
                                                <div class="move-btn">Cabinet Handle</div>
                                            </div>
                                        </a>
                                    </div>

                                    <!-- end fancy text box slider item -->
                                    <!-- start fancy text box slider item -->
                                    <div class="swiper-slide text-center padding-15px-all">
                                        <div
                                            class="feature-box-show-hover box-shadow-small-hover feature-box-bg-white-hover img-radius">
                                            <a href="{{ url('category/door-closer') }}">
                                                <img src="{{ asset('assets/harrison/images/premium-products/door-closer.jpg') }}">
                                            </a>
                                        </div>
                                        <a href="{{ url('category/door-closer') }}">
                                            <div class="move-bottom-top margin-15px-top">
                                                <div class="move-btn">Door Closer</div>
                                            </div>
                                        </a>
                                    </div>
                                    <!-- end fancy text box slider item -->
                                    <!-- start fancy text box slider item -->
                                    <div class="swiper-slide text-center padding-15px-all">
                                        <div
                                            class="feature-box-show-hover box-shadow-small-hover feature-box-bg-white-hover img-radius">
                                            <a href="{{ url('catalog') }}">
                                                <img src="{{ asset('assets/harrison/images/premium-products/door-handle.jpg') }}">
                                            </a>
                                        </div>
                                        <a href="{{ url('catalog') }}">
                                            <div class="move-bottom-top margin-15px-top">
                                            <div class="move-btn">Door Handle</div>
                                            </div>
                                        </a>
                                    </div>
                                    <!-- end fancy text box slider item -->

                                    <!-- start fancy text box slider item -->
                                    <div class="swiper-slide text-center padding-15px-all">
                                        <div
                                            class="feature-box-show-hover box-shadow-small-hover feature-box-bg-white-hover img-radius">
                                            <a href="{{ url('category/furniture-lock') }}">
                                                <img src="{{ asset('assets/harrison/images/premium-products/furniture-lock.jpg') }}">
                                            </a>
                                        </div>
                                        <a href="{{ url('category/furniture-lock') }}">
                                            <div class="move-bottom-top margin-15px-top">
                                                <div class="move-btn">Furniture Lock</div>
                                            </div>
                                        </a>
                                    </div>
                                    <!-- end fancy text box slider item -->

                                    <div class="swiper-slide text-center padding-15px-all">
                                        <div
                                            class="feature-box-show-hover box-shadow-small-hover feature-box-bg-white-hover img-radius">
                                            <a href="{{ url('catalog') }}">
                                                <img src="{{ asset('assets/harrison/images/premium-products/handle-set.jpg') }}">
                                            </a>
                                        </div>
                                        <a href="{{ url('catalog') }}">
                                            <div class="move-bottom-top margin-15px-top">
                                            <div class="move-btn">Handle Set</div>
                                            </div>
                                        </a>
                                    </div>
                                    <!-- end fancy text box slider item -->

                                    <div class="swiper-slide text-center padding-15px-all">
                                        <div
                                            class="feature-box-show-hover box-shadow-small-hover feature-box-bg-white-hover img-radius">
                                            <a href="{{ url('catalog') }}">
                                                <img src="{{ asset('assets/harrison/images/premium-products/hydraulic-hinges.jpg') }}">
                                            </a>
                                        </div>
                                        <a href="{{ url('catalog') }}">
                                            <div class="move-bottom-top margin-15px-top">
                                                <div class="move-btn">Hydraulic Hinges</div>
                                            </div>
                                        </a>
                                    </div>
                                    <!-- end fancy text box slider item -->

                                    <!-- end fancy text box slider item -->

                                    <div class="swiper-slide text-center padding-15px-all">
                                        <div
                                            class="feature-box-show-hover box-shadow-small-hover feature-box-bg-white-hover img-radius">
                                            <a href="{{ url('catalog') }}">
                                                <img src="{{ asset('assets/harrison/images/premium-products/maindoor-lock.jpg') }}">
                                            </a>
                                        </div>
                                        <a href="{{ url('catalog') }}">
                                            <div class="move-bottom-top margin-15px-top">
                                                <div class="move-btn">Main Door Lock</div>
                                            </div>
                                        </a>
                                    </div>
                                    <!-- end fancy text box slider item -->

                                    <!-- end fancy text box slider item -->

                                    <div class="swiper-slide text-center padding-15px-all">
                                        <div
                                            class="feature-box-show-hover box-shadow-small-hover feature-box-bg-white-hover img-radius">
                                            <a href="{{ url('category/padlock') }}">
                                                <img src="{{ asset('assets/harrison/images/premium-products/padlock.jpg') }}">
                                            </a>
                                        </div>
                                        <a href="{{ url('category/padlock') }}">
                                            <div class="move-bottom-top margin-15px-top">
                                            <div class="move-btn">Padlock</div>
                                            </div>
                                        </a>
                                    </div>
                                    <!-- end fancy text box slider item -->

                                    <!-- end fancy text box slider item -->

                                    <div class="swiper-slide text-center padding-15px-all">
                                        <div
                                            class="feature-box-show-hover box-shadow-small-hover feature-box-bg-white-hover img-radius">
                                            <a href="{{ url('category/furniture---door-hardware') }}">
                                                <img src="{{ asset('assets/harrison/images/premium-products/tower-bolt.jpg') }}">
                                            </a>
                                        </div>
                                        <a href="{{ url('category/furniture---door-hardware') }}">
                                            <div class="move-bottom-top margin-15px-top">
                                                <div class="move-btn">Tower Bolt</div>
                                            </div>
                                        </a>
                                    </div>
                                    <!-- end fancy text box slider item -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- end section -->


       <section class="bg1-a">

        <section class="pb-md-0 wow animate__fadeIn pt0">
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-12 text-center overlap-gap-section overlap-height">
                        <img src="{{ asset('assets/harrison/images/who-we-are-image-2.jpg') }}" alt="" data-no-retina="">
                    </div>
                </div>
            </div>
        </section>

        <section class="p-0 overlap-section overflow-visible wow animate__fadeIn" style="margin-top: -246.75px; visibility: visible; animation-name: fadeIn;">
            <div class="container">
                <div class="row justify-content-center sm-no-margin-lr">
                    <div class="col-12 col-lg-11 box-shadow-medium bg-white align-items-center justify-content-center padding-6-rem-all md-padding-3-rem-all">
                        <div class="row align-items-center justify-content-center mx-lg-0">
                            <div class="col-12 col-xl-12 col-md-6 col-sm-11 text-center sm-margin-20px-tb">
                                <h5 class="alt-font text-extra-dark-gray font-weight-500 margin-30px-bottom  sm-margin-20px-bottom"><span class="font-weight-600 uppercase">Visualizer</h5>
                                <p class="margin-40px-bottom sm-margin-30px-bottom">
                                This feature will help you choose the layout of doors/windows/kitchen etc and gives the ability to place different designs of locks, knobs and other fixtures to see how they look.</p>
                                <a href="https://harrisonlocks.com/visualizer/" target="_blank" class="btn btn-small btn-dark-gray uppercase">DISCOVER</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </section>

        <!-- start section -->
        <section class="bg-penguin-white position-relative bg2-b">
            <div class="container">
                <div class="row justify-content-lg-center">

                </div>
                <div class="row align-items-center">
                    <div class="col-12 col-md-6 col-xl-3 col-lg-4 position-relative padding-2-rem-top md-no-padding-top md-margin-5-rem-bottom wow animate__fadeIn"
                        data-wow-delay="0.2s">
                        <span class="alt-font margin-20px-bottom d-block text-uppercase font-weight-500">Our Featured Products</span>
                        <h6
                            class="alt-font text-uppercase text-extra-dark-gray font-weight-700 margin-40px-bottom md-margin-20px-bottom">
                            We turn smart concepts into durable, safe home solutions</h6>
                        <div class="swiper-button-next-nav-2 swiper-button-next slider-navigation-style-06"><i
                                class="line-icon-Arrow-OutRight"></i></div>
                        <div class="swiper-button-previous-nav-2 swiper-button-prev slider-navigation-style-06"><i
                                class="line-icon-Arrow-OutLeft"></i></div>
                    </div>
                    <div class="col-12 col-lg-8 offset-xl-1 wow animate__fadeInRight" data-wow-delay="0.4s">
                        <div class="testimonials-carousel-style-02 swiper-simple-arrow-style-2">
                            <div class="swiper-container black-move"
                                data-slider-options='{ "loop": true, "slidesPerView": 1, "spaceBetween": 0, "observer": true, "observeParents": true, "autoplay": { "delay": 3000, "disableOnInteraction": false },  "navigation": { "nextEl": ".swiper-button-next-nav-2", "prevEl": ".swiper-button-previous-nav-2" }, "keyboard": { "enabled": true, "onlyInViewport": true }, "breakpoints": { "992": { "slidesPerView": 3 }, "768": { "slidesPerView": 2 } }, "effect": "slide" }'>
                                <div class="swiper-wrapper">
                                    <!-- start fancy text box slider item -->
                                    <div class="swiper-slide text-center padding-15px-all">
                                        <div
                                            class="feature-box-show-hover box-shadow-small-hover feature-box-bg-white-hover img-radius">
                                            <a href="{{ url('catalog') }}">
                                                <img src="{{ asset('assets/harrison/images/feature-product/4-ball-bearing-butt-hinges.jpg') }}">
                                            </a>
                                        </div>
                                        <a href="{{ url('catalog') }}">
                                            <div class="move-bottom-top margin-15px-top">
                                                <div class="move-btn">4-Ball Bearing Butt Hinges</div>
                                            </div>
                                        </a>
                                    </div>

                                    <div class="swiper-slide text-center padding-15px-all">
                                        <div
                                            class="feature-box-show-hover box-shadow-small-hover feature-box-bg-white-hover img-radius">
                                            <a href="{{ url('category/furniture-hardware') }}">
                                                <img src="{{ asset('assets/harrison/images/feature-product/auto-close-concealed-hinges.jpg') }}">
                                            </a>
                                        </div>
                                        <a href="{{ url('category/furniture-hardware') }}">
                                            <div class="move-bottom-top margin-15px-top">
                                                <div class="move-btn">Auto Close Concealed Hinges</div>
                                            </div>
                                        </a>
                                    </div>

                                    <!-- end fancy text box slider item -->
                                    <!-- start fancy text box slider item -->
                                    <div class="swiper-slide text-center padding-15px-all">
                                        <div
                                            class="feature-box-show-hover box-shadow-small-hover feature-box-bg-white-hover img-radius">
                                            <a href="{{ url('category/godown-lock') }}">
                                                <img src="{{ asset('assets/harrison/images/feature-product/center-shutter-lock.jpg') }}">
                                            </a>
                                        </div>
                                        <a href="{{ url('category/godown-lock') }}">
                                            <div class="move-bottom-top margin-15px-top">
                                            <div class="move-btn">Center Shutter Lock</div>
                                            </div>
                                        </a>
                                    </div>
                                    <!-- end fancy text box slider item -->
                                    <!-- start fancy text box slider item -->
                                    <div class="swiper-slide text-center padding-15px-all">
                                        <div
                                            class="feature-box-show-hover box-shadow-small-hover feature-box-bg-white-hover img-radius">
                                            <a href="{{ url('category/door-closer') }}">
                                                <img src="{{ asset('assets/harrison/images/feature-product/door-closer.jpg') }}">
                                            </a>
                                        </div>
                                        <a href="{{ url('category/door-closer') }}">
                                            <div class="move-bottom-top margin-15px-top">
                                                <div class="move-btn">Door Closer</div>
                                            </div>
                                        </a>
                                    </div>
                                    <!-- end fancy text box slider item -->

                                    <!-- start fancy text box slider item -->
                                    <div class="swiper-slide text-center padding-15px-all">
                                        <div
                                            class="feature-box-show-hover box-shadow-small-hover feature-box-bg-white-hover img-radius">
                                            <a href="{{ url('catalog') }}">
                                                <img src="{{ asset('assets/harrison/images/feature-product/door-handle.jpg') }}">
                                            </a>
                                        </div>
                                        <a href="{{ url('catalog') }}">
                                            <div class="move-bottom-top margin-15px-top">
                                                <div class="move-btn">Door Handle</div>
                                            </div>
                                        </a>
                                    </div>
                                    <!-- end fancy text box slider item -->

                                    <!-- start fancy text box slider item -->
                                    <div class="swiper-slide text-center padding-15px-all">
                                        <div
                                            class="feature-box-show-hover box-shadow-small-hover feature-box-bg-white-hover img-radius">
                                            <a href="{{ url('catalog') }}">
                                                <img src="{{ asset('assets/harrison/images/feature-product/door-handle-set.jpg') }}">
                                            </a>
                                        </div>
                                        <a href="{{ url('catalog') }}">
                                            <div class="move-bottom-top margin-15px-top">
                                                <div class="move-btn">Door Handle Set</div>
                                            </div>
                                        </a>
                                    </div>
                                    <!-- end fancy text box slider item -->

                                    <!-- start fancy text box slider item -->
                                    <div class="swiper-slide text-center padding-15px-all">
                                        <div
                                            class="feature-box-show-hover box-shadow-small-hover feature-box-bg-white-hover img-radius">
                                            <a href="{{ url('catalog') }}">
                                                <img src="{{ asset('assets/harrison/images/feature-product/door-stopper.jpg') }}">
                                            </a>
                                        </div>
                                        <a href="{{ url('catalog') }}">
                                            <div class="move-bottom-top margin-15px-top">
                                                <div class="move-btn">Door Stopper</div>
                                            </div>
                                        </a>
                                    </div>
                                    <!-- end fancy text box slider item -->

                                    <!-- start fancy text box slider item -->
                                    <div class="swiper-slide text-center padding-15px-all">
                                        <div
                                            class="feature-box-show-hover box-shadow-small-hover feature-box-bg-white-hover img-radius">
                                            <a href="{{ url('catalog') }}">
                                                <img src="{{ asset('assets/harrison/images/feature-product/main-door-lock.jpg') }}">
                                            </a>
                                        </div>
                                        <a href="{{ url('catalog') }}">
                                            <div class="move-bottom-top margin-15px-top">
                                                <div class="move-btn">main door lock</div>
                                            </div>
                                        </a>
                                    </div>
                                    <!-- end fancy text box slider item -->


                                    <!-- start fancy text box slider item -->
                                    <div class="swiper-slide text-center padding-15px-all">
                                        <div
                                            class="feature-box-show-hover box-shadow-small-hover feature-box-bg-white-hover img-radius">
                                            <a href="{{ url('category/padlock') }}">
                                                <img src="{{ asset('assets/harrison/images/feature-product/pad-lock.jpg') }}">
                                            </a>
                                        </div>
                                        <a href="{{ url('category/padlock') }}">
                                            <div class="move-bottom-top margin-15px-top">
                                            <div class="move-btn">Pad lock</div>
                                            </div>
                                        </a>
                                    </div>
                                    <!-- end fancy text box slider item -->

                                    <!-- start fancy text box slider item -->
                                    <div class="swiper-slide text-center padding-15px-all">
                                        <div
                                            class="feature-box-show-hover box-shadow-small-hover feature-box-bg-white-hover img-radius">
                                            <a href="{{ url('catalog') }}">
                                                <img src="{{ asset('assets/harrison/images/feature-product/pro-soft-slide.jpg') }}">
                                            </a>
                                        </div>
                                        <a href="{{ url('catalog') }}">
                                            <div class="move-bottom-top margin-15px-top">
                                                <div class="move-btn">Pro Soft Slide</div>
                                            </div>
                                        </a>
                                    </div>
                                    <!-- end fancy text box slider item -->

                                    <!-- start fancy text box slider item -->
                                    <div class="swiper-slide text-center padding-15px-all">
                                        <div
                                            class="feature-box-show-hover box-shadow-small-hover feature-box-bg-white-hover img-radius">
                                            <a href="{{ url('catalog') }}">
                                                <img src="{{ asset('assets/harrison/images/feature-product/screws.jpg') }}">
                                            </a>
                                        </div>
                                        <a href="{{ url('catalog') }}">
                                            <div class="move-bottom-top margin-15px-top">
                                                <div class="move-btn">Screws</div>
                                            </div>
                                        </a>
                                    </div>
                                    <!-- end fancy text box slider item -->

                                    <!-- start fancy text box slider item -->
                                    <div class="swiper-slide text-center padding-15px-all">
                                        <div
                                            class="feature-box-show-hover box-shadow-small-hover feature-box-bg-white-hover img-radius">
                                            <a href="{{ url('catalog') }}">
                                                <img src="{{ asset('assets/harrison/images/feature-product/side-shutter-loc.jpg') }}">
                                            </a>
                                        </div>
                                        <a href="{{ url('catalog') }}">
                                            <div class="move-bottom-top margin-15px-top">
                                                <div class="move-btn">side shutter lock</div>
                                            </div>
                                        </a>
                                    </div>
                                    <!-- end fancy text box slider item -->

                                    <!-- start fancy text box slider item -->
                                    <div class="swiper-slide text-center padding-15px-all">
                                        <div
                                            class="feature-box-show-hover box-shadow-small-hover feature-box-bg-white-hover img-radius">
                                            <a href="{{ url('catalog') }}">
                                                <img src="{{ asset('assets/harrison/images/feature-product/soft-touch-lock.jpg') }}">
                                            </a>
                                        </div>
                                        <a href="{{ url('catalog') }}">
                                            <div class="move-bottom-top margin-15px-top">
                                                <div class="move-btn">Soft Touch Lock</div>
                                            </div>
                                        </a>
                                    </div>
                                    <!-- end fancy text box slider item -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- start section -->
        <section class="blog_sec bg5-e">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12 col-md-6 margin-3-rem-bottom lg-margin-3-rem-bottom md-margin-3-rem-bottom text-center wow animate__fadeIn">
                        <span class="text-uppercase letter-spacing-1px d-block">Harrison Locks</span>
                        <h5 class="alt-font font-weight-700 text-slate-blue letter-spacing-minus-1px text-uppercase">In the News</h5>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 blog-content">
                        <ul class="blog-grid blog-wrapper grid grid-loading grid-3col xl-grid-3col lg-grid-3col md-grid-2col sm-grid-2col xs-grid-1col gutter-extra-large">
                            <li class="grid-sizer"></li>
                            @foreach($posts as $post)
                            <!-- start blog item -->
                            <li class="grid-item wow animate__fadeIn">
                                <div class="blog-post border-radius-5px bg-white box-shadow-medium">
                                    <div class="blog-post-image bg-medium-slate-blue">
                                        <a href="{{ ($post->link)?$post->link:route('front.blog.details',$post->slug)}}" @if($post->link) target="_blank" @endif>
                                            <img src="{{ asset('assets/images/' .$post->thumbnail) }}" alt="">
                                        </a>
                                    </div>
                                    <div class="post-details padding-3-rem-lr padding-2-half-rem-tb">
                                        <a href="{{ ($post->link)?$post->link:route('front.blog.details',$post->slug)}}" class="alt-font text-small text-shamrock-green-hover d-inline-block margin-10px-bottom"  @if($post->link) target="_blank" @endif> <i class="fa fa-calendar"></i> {{ date('jS F, Y', strtotime($post->created_at)) }}</a>
                                        <!-- <a href="blog-post-layout-01.html" class="alt-font font-weight-500 text-extra-medium text-extra-dark-gray text-shamrock-green-hover margin-15px-bottom d-block">sdfsdd</a> -->
                                        <p>{{ (strlen($post->title) > 70)?substr($post->title, 0, 70).'...':$post->title }}</p>
                                        <div class="d-flex align-items-center">
                                            <!-- <img class="avtar-image" src="images/avtar28.jpg" alt=""/>
                                            <span class="alt-font text-small mr-auto">By <a href="blog-masonry.html" class="text-shamrock-green-hover">Admin</a></span>
                                            <a href="blog-post-layout-01.html" class="blog-like alt-font text-extra-small text-shamrock-green-hover"><i class="far fa-heart"></i><span>28</span></a> -->
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <!-- end blog item -->
                            @endforeach
                        </ul>
                    </div>
                </div>

            </div>
        </section>
        <!-- end section -->

        <!-- start section -->
        <section class="add-section bg6-f">
            <div class="container">

                <div class="row">
                    <div class="col-md-12 margin-3-rem-bottom lg-margin-3-rem-bottom md-margin-3-rem-bottom">
                        <h2>Our Offices</h2>
                    </div>
                </div>
                <div class="row">
                    @foreach($offices as $office)
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <figure class="address_cont">
                            <h4>{{ $office->title }}</h4>
                            <ul>
                                <li>
                                    <i class="fa fa-map-marker" aria-hidden="true"></i>
                                    {{ $office->address }}
                                </li>
                                <li><i class="fa fa-phone" aria-hidden="true"></i>
                                    <a href="tel:{{ $office->phone }}">TEL:-{{ $office->phone }}</a>
                                </li>
                                @if($office->email)
                                <li>
                                    <i class="fa fa-envelope" aria-hidden="true"></i>
                                    <a href="mailto:{{ $office->email }}">{{ $office->email }}</a>
                                </li>
                                @endif
                            </ul>
                        </figure>
                    </div>
                    @endforeach
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <figure class="address_cont"
                            style="background-image: url({{ asset('assets/harrison/images/lock-blur-bg.jpg') }}); background-position: center center; background-size: cover; background-repeat: no-repeat; text-align: center;">
                            <div class="view_all">
                                <a href="javascript:void(0)">View All Listing</a>
                            </div>
                        </figure>
                    </div>

                </div>
            </div>
        </section>
        <!-- end section -->

<style>

 @media screen and (max-width:991px){

.fixed-top {
    position: fixed;
    }
 }
</style>

@endsection

