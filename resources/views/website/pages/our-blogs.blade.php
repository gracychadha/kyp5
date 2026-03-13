@extends('website.layout.master-layout')
@section('title', 'Our Blogs')
@section('content')
    <!-- bread crumb area -->
    <div class="rts-bread-crumbarea-1 rts-section-gap bg_image">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb-main-wrapper">
                        <h1 class="title">Our Blog Grid</h1>
                        <!-- breadcrumb pagination area -->
                        <div class="pagination-wrapper">
                            <a href="index.html">Home</a>
                            <i class="fa-regular fa-chevron-right"></i>
                            <a class="active" href="Instructor.html">Our Blog Grid</a>
                        </div>
                        <!-- breadcrumb pagination area end -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- bread crumb area end -->


    <!-- rts blog area start -->
    <div class="rts-section-gap rts-blog-area">
        <div class="container pb--130">
            <div class="row g-5 mt--20">
                <div class="col-lg-4">
                    <div class="single-blog-style-one">
                        <a href="blog-details.html" class="thumbnail">
                            <img src="{{ asset('assets/images/blog/01.jpg') }}" alt="blog">
                        </a>
                        <div class="blog-top-area">
                            <div class="single">
                                <i class="fa-light fa-calendar-days"></i>
                                <p>October 26, 2023</p>
                            </div>
                            <div class="single">
                                <i class="fa-light fa-user"></i>
                                <p>Jon Adam</p>
                            </div>
                        </div>
                        <a href="blog-details.html">
                            <h5 class="title">Announcing the winners the 2023 Education com Story Challenge!</h5>
                        </a>
                        <div class="tags-area">
                            <span>Marketing</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="single-blog-style-one">
                        <a href="blog-details.html" class="thumbnail">
                            <img src="{{ asset('assets/images/blog/02.jpg') }}" alt="blog">
                        </a>
                        <div class="blog-top-area">
                            <div class="single">
                                <i class="fa-light fa-calendar-days"></i>
                                <p>October 26, 2023</p>
                            </div>
                            <div class="single">
                                <i class="fa-light fa-user"></i>
                                <p>Jon Adam</p>
                            </div>
                        </div>
                        <a href="blog-details.html">
                            <h5 class="title">Azure AI Fundamentals: How to Pass the AI-900 Exam</h5>
                        </a>
                        <div class="tags-area">
                            <span>Marketing</span>
                        </div>
                    </div>
                </div>
              
                <div class="col-lg-12">
                    <div class="rts-elevate-pagination">
                        <ul class="justify-content-center">
                            <li><button class="active">01</button></li>
                            <li><button>02</button></li>
                            <li><button>03</button></li>
                            <li><button>04</button></li>
                            <li><button><i class="fa-solid fa-chevrons-right"></i></button></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- rts blog area end -->

@endsection