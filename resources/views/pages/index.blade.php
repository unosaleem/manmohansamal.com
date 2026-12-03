@extends('layout.home_master')

@section('css')
    <style>
    .about-us-info {margin-top: 25px;margin-bottom: 60px;}
    .text-highlighter-primary {color: #eb9956 !important;}
    .section-custom-bg{background-image: linear-gradient(to left bottom, #444a48, #3c6a1bfa, #707000, #ae6900, #9d4d27) !important;}
    .section-pure-white-jounrey {background: #fb811e !important;padding: 40px 0 30px 0;
        background: #FFFFFF;}
    #slider_1 .slider_item_container {position: relative;text-align: center;width: 100%;min-height: 520px !important;
    background-repeat: no-repeat;background-size: cover;background: #000000;}
    .team-layout-1 {margin-bottom: 24px;text-align: center;position: relative;overflow: hidden;
    border:none !important;}
    .highlight-layout-1 figure img {width: auto !important;display: inline-block !important;clear: both;
        height: 300px;}
    .section-custom-connected{padding: 40px 0 40px 0!important;}
    .section-media-coverage{padding: 40px 0 40px 0!important;}
    .slider-container{width:100%;padding-right: 0px !important;padding-left: 0px !important;}
    @media only screen and (max-width: 767px) {
        .owl-carousel .owl-dots.disabled, .owl-carousel .owl-nav.disabled {
            display: block;
        }
    }
</style>
@stop
@section('body') 
<!--  HOME SLIDER BLOCK  -->
@if($type['code']==200)
    <section class="section-feat-about-us">
        <div class="container-fluid slider-container">
            <div id="myCarousel" class="carousel slide" data-ride="carousel">
                <!-- Indicators -->
                <ol class="carousel-indicators">
                    {{--                <li data-target="#myCarousel" data-slide-to="0" class="active"></li>--}}
                    {{--                <li data-target="#myCarousel" data-slide-to="1"></li>--}}
                    {{--                <li data-target="#myCarousel" data-slide-to="2"></li>--}}
                </ol>

                <!-- Wrapper for slides -->
                <div class="carousel-inner">
                    <div class="item active">
                        <img src="{{asset('assets')}}/images/banner_image1.jpg" alt="Los Angeles" style="width:100%;">
                    </div>

                                    <div class="item">
                                        <img src="{{asset('assets')}}/images/banner_image1.jpg" alt="Chicago" style="width:100%;">
                                    </div>

                    {{--                <div class="item">--}}
                    {{--                    <img src="{{asset('assets')}}/images/mobile-slider.jpg" alt="New york" style="width:100%;">--}}
                    {{--                </div>--}}
                </div>

                            <!-- Left and right controls -->
                            <a class="left carousel-control" href="#myCarousel" data-slide="prev">
                                <span class="fa fa-caret-left" style="position: absolute;top: 200px;left: 10px;"></span>
                                <span class="sr-only">Previous</span>
                            </a>
                            <a class="right carousel-control" href="#myCarousel" data-slide="next">
                                <span class="fa fa-caret-right" style="position: absolute;top: 200px;right: 10px;"></span>
                                <span class="sr-only">Next</span>
                            </a>
            </div>
        </div>

@elseif($type['code']==201)
    <section class="section-feat-about-us section-custom-bg">
    <div class="container">
        <div id="myCarousel" class="carousel slide" data-ride="carousel">
            <!-- Indicators -->
            <ol class="carousel-indicators">
{{--                <li data-target="#myCarousel" data-slide-to="0" class="active"></li>--}}
{{--                <li data-target="#myCarousel" data-slide-to="1"></li>--}}
{{--                <li data-target="#myCarousel" data-slide-to="2"></li>--}}
            </ol>

            <!-- Wrapper for slides -->
            <div class="carousel-inner">
                <div class="item active">
                    <img src="{{asset('assets')}}/images/mobile-slider.jpg" alt="Los Angeles" style="width:100%;">
                </div>

{{--                <div class="item">--}}
{{--                    <img src="{{asset('assets')}}/images/mobile-slider.jpg" alt="Chicago" style="width:100%;">--}}
{{--                </div>--}}

{{--                <div class="item">--}}
{{--                    <img src="{{asset('assets')}}/images/mobile-slider.jpg" alt="New york" style="width:100%;">--}}
{{--                </div>--}}
            </div>

{{--            <!-- Left and right controls -->--}}
{{--            <a class="left carousel-control" href="#myCarousel" data-slide="prev">--}}
{{--                <span class="glyphicon glyphicon-chevron-left"></span>--}}
{{--                <span class="sr-only">Previous</span>--}}
{{--            </a>--}}
{{--            <a class="right carousel-control" href="#myCarousel" data-slide="next">--}}
{{--                <span class="fa fa-caret-left"></span>--}}
{{--                <span class="sr-only">Next</span>--}}
{{--            </a>--}}
        </div>
    </div>
    </section>
@endif
<!--  ABOUT US SECTION  -->
<!--  FEATURED ABOUT US SECTION-->

<section class="section-feat-about-us section-custom-bg" data-bg_img="{{asset('assets')}}/images/about_us_info_bg.jpg" data-bg_color="#264676" data-bg_opacity="0.3" >

    <div class="side-background">
        <div class="col-md-6 feat-img-side-bg visible-lg">
            <div class="row">
                <img src="{{asset('assets')}}/images/about_feat_bg_2.jpg" alt="">
            </div>
        </div>
    </div>
    
    <div class="container">
        <div class="row">     
            <div class="col-lg-6 col-md-12 col-sm-12 col-lg-offset-6 about-us-info-block" >

                <div class="row">

                    <div class="about-us-info text-left wow fadeInLeft">

                        <h3 class="about-us-slogan about-us-slogan-bold text-light-color">
                            <i class="text-curly text-highlighter-primary">Biography </i><br>
                        </h3>

                        <div class="margin-top-48 text-light-color">
                            
                            <p class="text-light-color padding-top-24 text-justify">
                                Manmohan Samal is an Indian Politician & Society Welfare Worker. He has Joined Bhartiye Janta Party (BJP ) in 1982 since then his mild mannerism, firm stand against corruption and pro-poor policies have endeared him among masses and helped swell his huge support base in every sections of society in Odisha.<br>
                            </p>
                            <p class="text-light-color text-justify">In the year 2004 he was elected as State President, BJP Odisha and worked for the welfare of Society.</p>
                            <p class="margin-top-24 text-light-color">
                                <img src="{{asset('assets')}}/images/signature2.png" alt="" />
                                <br>
                                <strong>Manmohan Samal</strong> <br>Ex-President, BJP Odisha, Ex-Member of Parliament (Rajyasabha) and Former Revenue Minister, Odisha Government
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section> <!--  end .section-about-us -->
<section class="section-content-block section-pure-white-bg section-pure-white-jounrey">

    <div class="container wow slideInUp">
        
        <div class="row section-heading-wrapper">

            <div class="col-md-12 col-sm-12 text-center no-img-separator">
                <h2 class="extra-large">Journey</h2>
                <span class="heading-separator heading-separator-horizontal"></span>
                <!-- <h4>Pellentesque habitant morbi tristique senectus et netus et malesa dalas.</h4> -->
            </div> <!-- end .col-sm-12  --> 
        </div>
        <div class="row">
            <div class="highlight-carousel text-center owl-carousel"  data-nav="false" data-dots="true" data-autoplaytimeout="70000">
                @if(count($data)!="")
                   @foreach($data as $row)
                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                        <div class="highlight-layout-1 theme-custom-box-shadow theme-custom-box-animation">
                            <figure><img src="{{asset($row->image)}}" alt="" /></figure>
                            <!-- <h5><a href="#">Free Medication Care</a></h5>
                            <div>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Morbi dignissim mauris in lobortis pharetra long side.</div>
                            <a href="#" class="btn btn-theme btn-small theme-custom-box-shadow">Read More <i class="fa fa-long-arrow-right"></i></a> -->
                        </div> <!--  end .main_highlights  -->
                    </div> <!--  end .col-md-3  -->
                @endforeach
                @endif
            </div>
        </div>
    </div> <!--  end .container  -->

</section>
<!--  SECTION CAMPAIGNS   -->

<section class="section-content-block section-pure-white-bg section-media-coverage">

    <div class="container wow slideInUp">
        
        <div class="row section-heading-wrapper">

            <div class="col-md-12 col-sm-12 text-center no-img-separator">
                <h2 class="extra-large">Media Coverage</h2>
                <span class="heading-separator heading-separator-horizontal"></span>
                <!-- <h4>Pellentesque habitant morbi tristique senectus et netus et malesa dalas.</h4> -->
            </div> <!-- end .col-sm-12  --> 
        </div>
        
        <div class="row">
            <div class="highlight-carousel text-center owl-carousel"  data-nav="false" data-dots="true" data-autoplaytimeout="70000">
                @if(count($media)!="")
                   @foreach($media as $row)
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            @if($row->media_type='youtube')
                            <div class="highlight-layout-1 theme-custom-box-shadow theme-custom-box-animation">
                                <iframe width="100%" height="350" src="{{$row->youtube_url}}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                            </div> 
                            @else($row->media_type='video')
                            <a href="#" title="ALEXANDER GARY">
                                    <video width="320" height="240" controls>
                                            <source src="{{asset($row->video)}}" type="video/mp4">
                                    </video>
                                </a>
                            @endif
                        </div> 
                   @endforeach
                @endif
            </div>
        </div>
    </div> <!--  end .container  -->

</section>
<!--  SECTION CAMPAIGNS   -->
<!-- SECTION TEAM   -->

<section class="section-content-block section-custom-bg section-custom-connected" data-bg_img='images/team_feat_bg.jpg' data-bg_size='cover' data-bg_position='top center' data-bg_opacity="0">
    
    <div class="container">
        <div class="row section-heading-wrapper-alt">

            <div class="col-md-12 col-sm-12 text-center no-img-separator">
                <h4></h4>
                <h2 class="extra-large">Stay Connected</h2>
                <span class="heading-separator heading-separator-horizontal"></span>
                <!-- <h2 class="extra-large">GROUP OF TALENTED LEADERS</h2> -->

            </div> <!-- end .col-sm-10  --> 

        </div>
    </div>
    <div class="container wow fadeInLeft">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                 <h4 style="color: #eab519;">Facebook</h4>
                <div class="team-layout-1 theme-custom-box-shadow theme-custom-box-animation">
                    <div class="contentBox">
                        <div id="fb-root"></div>
                        <script async defer crossorigin="anonymous"
                        src="https://connect.facebook.net/en_GB/sdk.js#xfbml=1&version=v12.0"
                        nonce="H06DgerU"></script>

                        <div class="fb-page"
                        data-href="https://www.facebook.com/manmohansamalji"
                        data-tabs="timeline"
                        data-width="500px"
                        data-height="600px"
                        data-small-header="false"
                        data-adapt-container-width="true"
                        data-hide-cover="false"
                        data-show-facepile="true">
                        <blockquote
                            cite="https://www.facebook.com/manmohansamalji"
                            class="fb-xfbml-parse-ignore"
                        >
                            <a href="https://www.facebook.com/manmohansamalji"
                            >Manmohan Samal</a
                            >
                        </blockquote>
                        </div>
                    </div>
                </div> <!--  end team layout-1 -->

            </div> <!--  end .col-md-4 col-sm-12  -->

            <div class="col-md-6 col-sm-12">
                <h4 style="color: #eab519;">Twitter</h4>
                <div class="team-layout-1 theme-custom-box-shadow theme-custom-box-animation">
                    <div class="ibContentBox">
                    <a class="twitter-timeline" data-lang="en" data-height="600" data-dnt="true" data-theme="dark" href="https://twitter.com/ManmohanSamal?ref_src=twsrc%5Etfw">Tweets by ManmohanSamal</a> <script async src="https://platform.twitter.com/widgets.js" charset="utf-8"></script>
                    </div>
                </div> <!--  end team-layout-1 -->

            </div> <!--  end .col-md-4 col-sm-12  -->
{{--            <div class="col-md-4 col-sm-12">--}}

{{--                <div class="team-layout-1 theme-custom-box-animation">--}}

{{--                    <figure class="team-member">--}}
{{--                        <a href="#" title="ALEXANDER GARY">--}}
{{--                            <img src="{{asset('assets')}}/images/manmohan-removebg-preview.png" alt="ALEXANDER GARY" style="padding-top: 150px;"/>--}}
{{--                        </a>--}}

{{--                    </figure> <!-- end. team-member  -->--}}
{{--                </div> <!--  end team-layout-1 -->--}}

{{--            </div> <!--  end .col-md-4 col-sm-12  -->--}}
        </div> <!-- end .row  -->
    </div> <!-- end .container  -->
</section>
@stop