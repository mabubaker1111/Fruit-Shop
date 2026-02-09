@extends('layouts.app')

@section('title', 'Single News')

@section('content')
    <!-- breadcrumb-section -->
    <div class="breadcrumb-section breadcrumb-bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="breadcrumb-text">
                        <p>Read our latest article</p>
                        <h1>Single News</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end breadcrumb section -->

    <!-- single article section -->
    <div class="mt-150 mb-150">
        <div class="container">
            <div class="row">
                <!-- main content -->
                <div class="col-lg-8">
                    <div class="single-article-section">
                        <div class="single-article-text">
                            <div class="single-artcile-bg"></div>
                            <p class="blog-meta">
                                <span class="author"><i class="fas fa-user"></i> Admin</span>
                                <span class="date"><i class="fas fa-calendar"></i> 27 December, 2019</span>
                            </p>
                            <h2>Pellentesque habitant morbi tristique senectus et netus.</h2>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer vel molestie nisl.</p>
                            <p>Vestibulum dictum nisl ac sapien scelerisque accumsan. Proin ac metus diam. Suspendisse nec erat urna.</p>
                            <p>Donec hendrerit, nulla eget gravida cursus, purus lectus feugiat mauris, ut suscipit massa ipsum eu neque.</p>
                            <p>Aliquam erat volutpat. Sed ut dui ut lacus dictum fermentum vel tincidunt neque.</p>
                        </div>

                        <div class="comments-list-wrap">
                            <h3 class="comment-count-title">3 Comments</h3>
                            <div class="comment-list">
                                <div class="single-comment-body">
                                    <div class="comment-user-avater">
                                        <img src="{{ asset('assets/img/avaters/avatar1.png') }}" alt="">
                                    </div>
                                    <div class="comment-text-body">
                                        <h4>John Doe <span class="comment-date">Jan 5, 2020</span></h4>
                                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                                    </div>
                                </div>

                                <div class="single-comment-body">
                                    <div class="comment-user-avater">
                                        <img src="{{ asset('assets/img/avaters/avatar2.png') }}" alt="">
                                    </div>
                                    <div class="comment-text-body">
                                        <h4>Jane Smith <span class="comment-date">Jan 6, 2020</span></h4>
                                        <p>Donec hendrerit, nulla eget gravida cursus, purus lectus feugiat mauris.</p>
                                    </div>
                                </div>

                                <div class="single-comment-body">
                                    <div class="comment-user-avater">
                                        <img src="{{ asset('assets/img/avaters/avatar3.png') }}" alt="">
                                    </div>
                                    <div class="comment-text-body">
                                        <h4>David Lee <span class="comment-date">Jan 7, 2020</span></h4>
                                        <p>Aliquam erat volutpat. Sed ut dui ut lacus dictum fermentum.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="comment-template">
                            <h4>Leave a Comment</h4>
                            <form action="javascript:void(0)">
                                <p>
                                    <input type="text" placeholder="Your Name">
                                    <input type="email" placeholder="Your Email">
                                </p>
                                <p><textarea name="comment" id="comment" cols="30" rows="10" placeholder="Your Comment"></textarea></p>
                                <p><input type="submit" value="Submit"></p>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- sidebar -->
                <div class="col-lg-4">
                    <div class="sidebar-section">
                        <div class="recent-posts">
                            <h4>Recent Posts</h4>
                            <ul>
                                <li><a href="#">You will vainly look for fruit on it in autumn.</a></li>
                                <li><a href="#">A man's worth has its season, like tomato.</a></li>
                                <li><a href="#">Good thoughts bear good fresh juicy fruit.</a></li>
                                <li><a href="#">Fall in love with the fresh orange.</a></li>
                                <li><a href="#">Why the berries always look delicious?</a></li>
                            </ul>
                        </div>
                        <div class="archive-posts">
                            <h4>Archives</h4>
                            <ul>
                                <li><a href="#">JAN 2020</a></li>
                                <li><a href="#">DEC 2019</a></li>
                                <li><a href="#">NOV 2019</a></li>
                                <li><a href="#">SEP 2019</a></li>
                            </ul>
                        </div>
                        <div class="tag-section">
                            <h4>Tags</h4>
                            <ul>
                                <li><a href="#">Apple</a></li>
                                <li><a href="#">Strawberry</a></li>
                                <li><a href="#">BErry</a></li>
                                <li><a href="#">Orange</a></li>
                                <li><a href="#">Lemon</a></li>
                                <li><a href="#">Banana</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>    
@endsection
