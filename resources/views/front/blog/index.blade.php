@extends('master.front')

@section('title')
    {{__('Blog')}}
@endsection

@section('content')
    <!-- Page Title-->

  @include('includes.title', ['banner' => '', 'title'=>$_GET['tag']??$_GET['category']??'Blogs'])

  <div class="container padding-bottom-3x mb-1 mt-5 blog-page">
    <div class="row ">
            <!-- Content-->
            <div class="col-xl-9 col-lg-8 order-lg-2">
                <div class="row">
                    @forelse ($posts as $post)
                        <div class="col-md-6">
                            <a href="{{ ($post->link)?$post->link:route('front.blog.details',$post->slug)}}" class="blog-post" @if($post->link) target="_blank" @endif>
                                <div class="post-thumb">
                                  @if($post->photo)
                                    <img class="lazy" data-src="{{ ($post->thumbnail)?asset('assets/images/' .$post->thumbnail):asset('assets/images/'.json_decode($post->photo,true)[array_key_first(json_decode($post->photo,true))]) }}"
                                        alt="Blog Post">
                                        @endif;
                                    </div>
                                <div class="post-body">

                                    <h3 class="post-title"> {{ (strlen($post->title) > 70)?substr($post->title, 0, 70).'...':$post->title }}
                                    </h3>
                                    <ul class="post-meta">

                                        <li><i class="icon-user"></i>{{ __('Admin') }}</li>
                                        <li><i class="icon-clock"></i>{{ date('jS F, Y', strtotime($post->created_at)) }}</li>
                                    </ul>
                                    <p>{{ strlen(strip_tags($post->details)) > 120 ? substr(strip_tags($post->details), 0, 120) : strip_tags($post->details) }}
                                    </p>
                                </div>
                            </a>
                        </div>
                        @empty
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body text-center">
                                    {{ __('No Data Found') }}
                                </div>
                            </div>
                        </div>
                     @endforelse

                </div>
                <div class="row">
                    <div class="col-lg-12 text-center">
                        {{ $posts->links() }}
                    </div>
                </div>
            </div>
            <!-- Sidebar          -->
            <div class="col-xl-3 col-lg-4 order-lg-1">
              <div class="sidebar-toggle position-left"><i class="icon-filter"></i></div>
              <aside class="sidebar sidebar-offcanvas position-left"><span class="sidebar-close"><i class="icon-x"></i></span>
                <!-- Widget Search-->
                <section class="widget">
                  <form action="{{route('front.blog')}}" class="input-group form-group" method="get"><span class="input-group-btn">
                      <button type="submit"><i class="icon-search"></i></button></span>
                    <input class="form-control" name="search" type="text" placeholder="{{ __('Search blog') }}">
                  </form>
                </section>
                <!-- Widget Categories-->
                <section class="widget widget-categories card rounded p-4 mt-n3">
                  <h3 class="widget-title">{{__('Blog Categories')}}</h3>
                  <ul>
                    @foreach ($categories as $category)
                    <li><a href="{{route('front.blog').'?category='.$category->slug}}">{{$category->name}}</a><span>{{$category->posts_count}}</span></li>
                    @endforeach

                  </ul>
                </section>
                <!-- Widget Featured Posts-->
                <section class="widget widget-featured-posts card rounded p-4">
                  <h3 class="widget-title">{{__('Most Recent Added Posts')}}</h3>
                 @foreach ($recent_posts as $recent)
                 <div class="entry">
                    <div class="entry-thumb">
                        <a href="{{ ($recent->link)?$recent->link:route('front.blog.details',$recent->slug)}}" @if($recent->link) target="_blank" @endif>
                         @if($recent->photo)
                          <img src="{{ ($recent->thumbnail)?asset('assets/images/' .$recent->thumbnail):asset('assets/images/'.json_decode($recent->photo,true)[array_key_first(json_decode($recent->photo,true))]) }}" alt="Post">
                           @endif;
                        </a>
                        
                    </div>
                    <div class="entry-content">
                      <h4 class="entry-title"><a href="{{ ($recent->link)?$recent->link:route('front.blog.details',$recent->slug)}}" @if($recent->link) target="_blank" @endif>
                      {{ (strlen($recent->title) > 70)?substr($recent->title, 0, 70).'...':$recent->title }}

                    </a></h4><span class="entry-meta">{{__('by')}} {{__('Admin')}}</span>
                    </div>
                </div>
                 @endforeach
                </section>
                <!-- Widget Tags-->
                <section class="widget widget-featured-posts card rounded p-4">
                  <h3 class="widget-title">{{__('Popular Tags')}}</h3>
                 <div>
                  @foreach ($tags as $tag)
                  <a class="tag" href="{{route('front.blog').'?tag='.$tag}}">{{$tag}}</a>
                  @endforeach
                 </div>
                </section>
              </aside>
            </div>

          </div>
    </div>

@endsection
