@extends('master.front')

@section('title')
Corporate Overview
@endsection

@section('meta')
<meta name="keywords" content="">
<meta name="description" content="">
@endsection

@section('content')
 <!-- Page Title-->
@include('includes.title', ['banner' => '', 'title'=>'Corporate Overview'])

  <!-- Harrison theme start -->

  <!-- start section -->
    <section class="wow animate__fadeIn bg5-e text-black">
            <div class="container">
                <div class="row">
                    <div class="col-12 tab-style-01 wow animate__fadeIn" data-wow-delay="0.4s">
                        <!-- start tab navigation -->
                        <ul class="nav nav-tabs text-uppercase justify-content-center text-center alt-font font-weight-500 margin-4-rem-bottom lg-margin-5-rem-bottom md-margin-4-rem-bottom sm-margin-20px-bottom">
                            <li class="nav-item"><a class="nav-link active uppercase" data-toggle="tab" href="#who-we-are">Who we are</a><span class="tab-border bg-gradient-blue-golden"></span></li>
                            <li class="nav-item"><a class="nav-link uppercase" data-toggle="tab" href="#our-space-for-quality">Quality</a><span class="tab-border bg-gradient-blue-golden"></span></li>
                            <li class="nav-item"><a class="nav-link uppercase" data-toggle="tab" href="#partner-in-success">customer Centric</a><span class="tab-border bg-gradient-blue-golden"></span></li>
                            <li class="nav-item"><a class="nav-link uppercase" data-toggle="tab" href="#our-goals">Our goal</a><span class="tab-border bg-gradient-blue-golden"></span></li>
                        </ul>
                        <!-- end tab navigation -->
                        <div class="tab-content">
                            <!-- start tab item -->
                            <div id="who-we-are" class="tab-pane fade in active show">
                                <div class="row align-items-center">
                                    <div class="col-12 col-md-6 text-right sm-margin-40px-bottom">
                                        <img src="{{ asset('assets/harrison/images/what-we-offers-02.jpg') }}" class="w-90 sm-w-100" alt="" />
                                    </div>
                                    <div class="col-12 col-lg-5 offset-lg-1 col-md-6">
                                        <span class="alt-font d-block text-extra-medium margin-15px-bottom">We are Harrison</span>
                                        <h5 class="alt-font font-weight-500 text-extra-dark-gray">Creating success since 7 decades </h5>
                                        {{-- <p class="w-85 lg-w-100">Harrison has been known for providing the best security & hardware solutions. We're celebrating 65+ years of setting the standards of excellence and pushing the limits of product design.</p>
                                        <p> Bold thinking and rigorous craftsmanship combined to bring innovative, sturdy products.</p> --}}
                                        <p class="w-85 lg-w-100">Celebrating 75 years of unparalleled excellence, Harrison stands as a beacon of innovation in security and hardware solutions. For seven decades, we've been the trusted name delivering products that not only secure your home but also elevate its functionality and aesthetics.</p>
                                        <p class="w-85 lg-w-100"> Why choose Harrison? Our USP lies in our commitment to quality, durability, and innovation. We don't just create products; we create solutions that enhance your living spaces, making them safer, smarter, and more efficient. With Harrison, you're not just investing in security and hardware; you're investing in a legacy of excellence that has stood the test of time.</p>
                                        <p class="w-85 lg-w-100">Experience the Harrison difference and transform your home with our state-of-the-art solutions today!</p>

                                        <!-- <a href="about-me.html" class="btn btn-medium btn-dark-gray margin-15px-top">Discover litho</a> -->
                                    </div>
                                </div>
                            </div>
                            <!-- end tab item -->
                            <!-- start tab item -->
                            <div id="our-space-for-quality" class="tab-pane fade">
                                <div class="row align-items-center">
                                    <div class="col-12 col-md-6 text-right sm-margin-40px-bottom">
                                        <img src="{{ asset('assets/harrison/images/what-we-offers-04.jpg') }}" class="w-90 sm-w-100" alt="" />
                                    </div>
                                    <div class="col-12 col-lg-5 offset-lg-1 col-md-6">
                                        <span class="alt-font d-block text-extra-medium margin-15px-bottom">Being quality centeric at core</span>
                                        <h5 class="alt-font font-weight-500 text-extra-dark-gray">Our sense for quality</h5>
                                        {{-- <p class="w-85 lg-w-100">At Harisson quality has always been at the core and every staff our ours have ensured that the best product is passed to the consumenr. From our continuous R&D to procurement and design, we have been able to ensure the best at each step.</p> --}}
                                        {{-- <p>Beyond quality assurance at each step of production, we ensure a thorough built and sturdyness check is done before the products are out in the market.</p> --}}
                                        <p class="w-85 lg-w-100">At Harrison, quality isn't just a commitment; it's our core philosophy. Every member of our dedicated team is driven by an unwavering passion for excellence, ensuring that only the finest products reach our customers. From rigorous R&D and meticulous design to stringent procurement processes, we leave no stone unturned in our pursuit of perfection. Our relentless focus on quality assurance guarantees that each product is built to last, embodying durability and reliability.</p>
                                        <p>Before any Harrison product graces the market, it undergoes thorough testing for robustness and sturdiness, reaffirming our promise of delivering nothing but the best. With Harrison, you're not just purchasing a product; you're investing in a legacy of quality and trust that stands behind every item we offer.</p>
                                        <!-- <a href="about-me.html" class="btn btn-medium btn-dark-gray margin-15px-top">Discover litho</a> -->
                                    </div>
                                </div>
                            </div>
                            <!-- end tab item -->
                            <!-- start tab item -->
                            <div id="partner-in-success" class="tab-pane fade">
                                <div class="row align-items-center">
                                    <div class="col-12 col-md-6 text-right sm-margin-40px-bottom">
                                        <img src="{{ asset('assets/harrison/images/what-we-offers-06.jpg') }}" class="w-90 sm-w-100" alt="" />
                                    </div>
                                    <div class="col-12 col-lg-5 offset-lg-1 col-md-6">
                                        <span class="alt-font d-block text-extra-medium margin-15px-bottom">Partner in success</span>
                                        <h5 class="alt-font font-weight-500 text-extra-dark-gray">Your trust: Our commitment </h5>
                                        {{-- <p>If there's anyone we owe our success over 6 decades milestone to, it's our customers. Millions of customers in every home, across the country, have shown their trust in every HARRISON product, that we have introduced.</p>
                                        <p>Here's looking forward to an even longer journey ahead with you!</p> --}}
                                        <p>At Harrison, we believe in being more than just a brand; we strive to be your trusted partner in success. For over seven decades, our customers have been the cornerstone of our achievements, placing their trust in every Harrison product.</p>
                                        <p>Your trust fuels our commitment to excellence, driving us to innovate and deliver solutions that exceed your expectations. We are immensely grateful for the millions of households across the country that have made Harrison a part of their daily lives.</p>
                                        <p>As we celebrate our journey of success, we look forward to embarking on an even longer path together, continuing to earn your trust and enhance your living experiences. Thank you for choosing Harrison as your preferred partner in success!</p>
                                        <!-- <a href="about-me.html" class="btn btn-medium btn-dark-gray margin-15px-top">Discover litho</a> -->
                                    </div>
                                </div>
                            </div>
                            <!-- end tab item -->
                            <!-- start tab item -->
                            <div id="our-goals" class="tab-pane fade">
                                <div class="row align-items-center">
                                    <div class="col-12 col-md-6 text-right sm-margin-40px-bottom">
                                        <img src="{{ asset('assets/harrison/images/what-we-offers-05.jpg') }}" class="w-90 sm-w-100" alt="" />
                                    </div>
                                    <div class="col-12 col-lg-5 offset-lg-1 col-md-6">
                                        <span class="alt-font d-block text-extra-medium margin-15px-bottom">Ever-expanding Horizons: Bridging Gaps, Touching Lives</span>
                                        <h5 class="alt-font font-weight-500 text-extra-dark-gray">Reaching out to the remotest area of the country</h5>
                                        {{-- <p class="w-85 lg-w-100">Our continuous endeavour is to reach out to the remotest areas of the country and provide consumers with an option to buy Harisson products.</p>
                                        <p class="w-85 lg-w-100">In the last decade, we have been able to increase our footprint to many of tier 3 & 4 cities in the country and we aim to reach further remote areas.</p> --}}
                                        <p class="w-85 lg-w-100">At Harrison, our commitment extends beyond urban landscapes; we are dedicated to reaching the farthest corners of the country, ensuring that everyone has access to our superior products.</p>
                                        <p class="w-85 lg-w-100">Over the past decade, we have successfully expanded our presence to numerous tier 3 & 4 cities, bringing quality and innovation closer to home for many. However, our journey doesn't stop here. We are relentlessly pushing boundaries to penetrate even more remote areas, making Harrison products accessible to all.</p>
                                        <p class="w-85 lg-w-100">With every new location we reach, we aim to enrich lives and make a lasting impact. Join us in our mission as we continue to grow and expand, bringing the best of Harrison to every doorstep, no matter how distant</p>
                                        <!-- <a href="about-me.html" class="btn btn-medium btn-dark-gray margin-15px-top">Discover litho</a> -->
                                    </div>
                                </div>
                            </div>
                            <!-- end tab item -->
                        </div>
                    </div>
                </div>

                <div class="row align-items-center  margin-7-rem-top ">
                    <div class="col-12 col-md-5 sm-margin-30px-bottom">
                        <h5 class="alt-font font-weight-500 text-extra-dark-gray mb-0">Creating beautiful experiences through an extensive range of products</h5>
                    </div>
                    <div class="col-12 col-lg-6 offset-lg-1 col-md-7">
                        <div class="row row-cols-1 row-cols-sm-2">
                            <!-- start counter item -->
                            <div class="col counter-style-01 last-paragraph-no-margin xs-margin-30px-bottom">
                                <h5 class="counter counter-number text-extra-dark-gray alt-font appear font-weight-600 letter-spacing-minus-1px margin-15px-bottom" data-to="600" data-speed="7000">600</h5>
                                <span class="alt-font font-weight-500 text-extra-dark-gray d-block margin-5px-bottom">Designs</span>
                                <p class="w-85 md-w-100">Top-quality designs with constant adaptation to new market trends</p>
                            </div>
                            <!-- end counter item -->
                            <!-- start counter item -->
                            <div class="col counter-style-01 last-paragraph-no-margin">
                                <h5 class="counter counter-number text-extra-dark-gray alt-font appear font-weight-600 letter-spacing-minus-1px margin-15px-bottom" data-to="500" data-speed="7000">500</h5>
                                <span class="alt-font font-weight-500 text-extra-dark-gray d-block margin-5px-bottom">Channel Partners</span>
                                <p class="w-85 md-w-100">It has never been so easy to find a Harrison partner near you</p>
                            </div>
                            <!-- end counter item -->
                        </div>
                    </div>
                    <!-- <div class="col-12">
                        <div class="w-100 h-1px bg-medium-gray margin-7-rem-top margin-8-rem-bottom sm-margin-5-rem-tb"></div>
                    </div> -->
                </div>
            </div>
        </section>
        <!-- end section -->

    <section class="cover-background" style="background: url('{{ asset('assets/harrison/images/home-marketing-agency-bg-img-05.jpg') }}')">
    <div class="container-fluid">
        <div class="row align-items-center justify-content-center">
            <div class="col-12 col-xl-8 col-lg-8 col-md-12 order-lg-2 text-center text-lg-left wow animate__fadeIn"
                data-wow-delay="0.4s">
                <img src="{{ asset('assets/harrison/images/home-marketing-agency-img-02.png') }}" class="margin-20px-bottom" alt="">
                <h4
                    class="alt-font font-weight-300 text-extra-dark-gray letter-spacing-minus-1px w-85 margin-3-rem-bottom md-w-100">
                    CEO's <span class="font-weight-600">message</span></h4>
                <span class="text-white d-block w-85 margin-20px-bottom line-height-30px md-w-100">
                HARRISON is a brand that does not need any extra publicity: it sells by its name. With a strong legacy of 3 generations, we are leaders in Locks & Security Solutions, providing all types of Hardware Solutions-especially digital ones, since 75+ years. QUALITY IS OUR MOTTO & CUSTOMER SATISFACTION IS OUR MOTIVE.</span>
                <p class=" text-white opacity-9 w-85 md-w-100">Since its inception in 1951, HARRISON is so trusted by one and all that it has become synonym of locks. We carry out extensive research to add value to our products and cater to specific needs and design our products to meet customer-specific requirements. The company offers FULL VALUE for money. Our range includes:</p>
                <p class=" text-white opacity-9 w-85 md-w-100">LOCKS, DOOR HARDWARE, DOOR CONTROL, FURNITURE HARDWARE, WARDROBE HARDWARE, MODULAR KITCHEN BASKET & VELV’E’ DRAWER TANTEM ‘E’BOXES, SCREWS & FASTENERS, E-SMART SECURITY SOLUTIONS, SAFETY DIVISION & ADHESIVE DIVISION</p>
                <p class=" text-white opacity-9 w-85 md-w-100">We  have recently added HARRISON SUVIDHA STORE to our kitty- the idea involves touch and feel experience through display of all Company items at 1 place –we also solicit customer interface for various type of services, including replacements and provide ready solutions for all types of requirements. At present we are having Suvidha Stores at the following locations:</p>
                
                <ul class="list-style-02">
                            <li class="margin-20px-bottom">
                                <i class="feather icon-feather-arrow-right-circle text-large text-fast-blue position-relative margin-10px-right" aria-hidden="true"></i>
                                <span> Gurugram-Sikandarpur</span>
                            </li>
                            <li class="margin-20px-bottom">
                                <i class="feather icon-feather-arrow-right-circle text-large text-fast-blue position-relative margin-10px-right" aria-hidden="true"></i>
                                <span>Bahadurgarh</span>
                            </li>
                        </ul>

                <ul>
                <p class=" text-white opacity-9 w-85 md-w-100">We are also working through COFO model of Suvidha Store also – on Franchise Basis, with costs being shared by Company.</p>
                <img src="{{ asset('assets/harrison/images/umang-monga.png') }}" class="align-self-start margin-25px-top sm-no-margin-top" alt="">
            </div>
            <div class="col-12 col-lg-4 col-md-12 text-center">
                <div class="position-relative">
                    <img src="{{ asset('assets/harrison/images/ceo-img.png') }}" class=" wow animate__fadeIn" alt="" />                    
                </div>
            </div>
        </div>
    </div>
</section>

<section class="big-section">
    <div class="container text-center">
        <div class="row justify-content-center">
            <div class="col-md-12 text-center margin-two-bottom">
                <h6 class="alt-font text-extra-dark-gray font-weight-500">Our clients</h6>
            </div>
        </div>
        <div class="row">
                    <div class="col-lg-12">
                        <div class="logos">
                            <ul>
                                @foreach($clients as $client)
                                <li>
                                    <img src="{{ asset('assets/images/'.$client->photo) }}">
                                </li>
                                @endforeach                                
                            </ul>
                        </div>
                    </div>

                    <div class="col-lg-12 text-center">
                        <a href="{{ route('ourClient') }}" class="btn btn-small btn-dark-gray uppercase mt50">View All</a>
                    </div>
                </div>       
        </div>    
</section>

@endsection