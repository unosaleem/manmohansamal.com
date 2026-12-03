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
    .section-custom-connected {
        position: relative;
        padding: 70px 0 80px 0 !important;
        background: radial-gradient(circle at 15% 20%, rgba(251, 129, 30, 0.22), transparent 45%),
                    radial-gradient(circle at 85% 80%, rgba(16, 172, 71, 0.18), transparent 45%),
                    linear-gradient(135deg, #1b2420 0%, #242e27 45%, #3a2b1c 100%) !important;
        overflow: hidden;
    }
    .section-custom-connected .connect-badge {
        display: inline-block;
        padding: 6px 16px;
        margin-bottom: 12px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1.6px;
        text-transform: uppercase;
        color: #ffd05b;
        background: rgba(234, 181, 25, 0.14);
        border: 1px solid rgba(234, 181, 25, 0.35);
        border-radius: 999px;
    }
    .section-custom-connected .connect-subtitle {
        color: rgba(255, 255, 255, 0.8);
        font-size: 16px;
        max-width: 620px;
        margin: 14px auto 0;
        line-height: 1.6;
    }
    .social-connect-row {
        display: flex;
        flex-wrap: wrap;
        align-items: stretch;
    }
    .social-connect-col {
        display: flex;
        flex-direction: column;
        margin-bottom: 28px;
    }
    .social-connect-card {
        display: flex;
        flex-direction: column;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 18px 45px rgba(0, 0, 0, 0.32);
        backdrop-filter: blur(8px);
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }
    .social-connect-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 24px 55px rgba(0, 0, 0, 0.42);
        border-color: rgba(234, 181, 25, 0.45);
    }
    .social-card-accent-fb {
        height: 4px;
        background: linear-gradient(90deg, #1877f2, #4e9af8);
    }
    .social-card-accent-x {
        height: 4px;
        background: linear-gradient(90deg, #fb811e, #eab519, #1da1f2);
    }
    .social-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 16px 20px;
        background: rgba(0, 0, 0, 0.24);
        border-bottom: 1px solid rgba(255, 255, 255, 0.09);
    }
    .social-card-identity {
        display: flex;
        align-items: center;
        gap: 12px;
        text-align: left;
    }
    .social-platform-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: #ffffff;
        flex-shrink: 0;
    }
    .social-platform-icon.fb {
        background: linear-gradient(135deg, #1877f2, #0d5bd9);
        box-shadow: 0 6px 14px rgba(24, 119, 242, 0.35);
    }
    .social-platform-icon.x-brand {
        background: linear-gradient(135deg, #11161d, #243447);
        border: 1px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 6px 14px rgba(0, 0, 0, 0.35);
    }
    .social-card-title {
        margin: 0;
        font-size: 17px;
        font-weight: 700;
        color: #ffffff;
        line-height: 1.25;
    }
    .social-card-handle {
        font-size: 13px;
        color: rgba(255, 255, 255, 0.68);
        display: block;
    }
    .social-follow-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 15px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
        white-space: nowrap;
        transition: all 0.2s ease;
    }
    .social-follow-btn.fb-btn {
        background: #1877f2;
        color: #ffffff !important;
    }
    .social-follow-btn.fb-btn:hover {
        background: #0f62d4;
        color: #ffffff !important;
    }
    .social-follow-btn.x-btn {
        background: #eab519;
        color: #16181a !important;
    }
    .social-follow-btn.x-btn:hover {
        background: #fb811e;
        color: #ffffff !important;
    }
    .social-embed-viewport {
        position: relative;
        flex: 1 1 auto;
        min-height: 500px;
        padding: 16px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: rgba(12, 16, 15, 0.35);
    }
    .fb-iframe-frame {
        width: 100%;
        max-width: 500px;
        min-height: 500px;
        border-radius: 10px;
        overflow: hidden;
        background: #ffffff;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
        display: flex;
        justify-content: center;
        align-items: flex-start;
    }
    .fb-iframe-frame iframe {
        border: none;
        overflow: hidden;
        width: 100%;
        min-height: 500px;
        display: block;
    }
    .x-embed-stage {
        width: 100%;
        min-height: 500px;
        border-radius: 10px;
        overflow: hidden;
        position: relative;
        background: #15202b;
        border: 1px solid rgba(255, 255, 255, 0.08);
    }
    .x-widget-wrap {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        width: 100%;
        min-height: 500px;
        opacity: 0;
        pointer-events: none;
        z-index: 1;
        transition: opacity 0.25s ease;
    }
    .x-widget-wrap.is-ready {
        position: relative;
        opacity: 1;
        pointer-events: auto;
        z-index: 3;
    }
    .social-fallback-card {
        position: relative;
        z-index: 2;
        width: 100%;
        min-height: 500px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        text-align: left;
        background: linear-gradient(180deg, #192734 0%, #111922 100%);
        color: #ffffff;
        border-radius: 10px;
        overflow: hidden;
    }
    .social-fallback-banner {
        height: 110px;
        background: linear-gradient(120deg, #fb811e 0%, #d46b15 55%, #1d3528 100%);
        position: relative;
    }
    .social-fallback-body {
        padding: 0 24px 24px;
        margin-top: -42px;
        position: relative;
        z-index: 2;
    }
    .social-fallback-avatar {
        width: 84px;
        height: 84px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #15202b;
        background: #ffffff;
        margin-bottom: 12px;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.35);
    }
    .social-fallback-name {
        font-size: 20px;
        font-weight: 700;
        color: #ffffff;
        margin: 0 0 2px;
    }
    .social-fallback-handle {
        font-size: 14px;
        color: #8899a6;
        margin-bottom: 14px;
        display: block;
    }
    .social-fallback-bio {
        font-size: 14px;
        line-height: 1.65;
        color: rgba(255, 255, 255, 0.88);
        margin-bottom: 18px;
    }
    .social-fallback-highlights {
        list-style: none;
        padding: 0;
        margin: 0 0 22px;
    }
    .social-fallback-highlights li {
        font-size: 13px;
        color: rgba(255, 255, 255, 0.78);
        padding: 6px 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }
    .social-fallback-highlights li i {
        color: #eab519;
        margin-right: 8px;
    }
    .social-fallback-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }
    .social-fallback-cta {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 18px;
        border-radius: 999px;
        font-size: 14px;
        font-weight: 600;
        background: #fb811e;
        color: #ffffff !important;
        text-decoration: none !important;
        transition: background 0.2s ease;
    }
    .social-fallback-cta:hover {
        background: #e06d10;
        color: #ffffff !important;
    }
    .social-fallback-note {
        padding: 12px 24px;
        background: rgba(255, 255, 255, 0.04);
        border-top: 1px solid rgba(255, 255, 255, 0.08);
        font-size: 12px;
        color: rgba(255, 255, 255, 0.6);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    .social-card-footer {
        padding: 12px 20px;
        background: rgba(0, 0, 0, 0.26);
        border-top: 1px solid rgba(255, 255, 255, 0.09);
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 13px;
        color: rgba(255, 255, 255, 0.7);
    }
    .social-card-footer a {
        color: #eab519 !important;
        font-weight: 600;
        text-decoration: none !important;
    }
    .social-card-footer a:hover {
        color: #ffffff !important;
    }
    @media only screen and (max-width: 767px) {
        .owl-carousel .owl-dots.disabled, .owl-carousel .owl-nav.disabled {
            display: block;
        }
        .social-card-header {
            flex-wrap: wrap;
        }
        .social-embed-viewport {
            padding: 12px;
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

<section class="section-content-block section-custom-bg section-custom-connected" data-bg_img="{{asset('assets')}}/images/about_us_info_bg.jpg" data-bg_size='cover' data-bg_position='top center' data-bg_opacity="0">

    <div class="container">
        <div class="row section-heading-wrapper-alt">
            <div class="col-md-12 col-sm-12 text-center no-img-separator">
                <span class="connect-badge">Official Social Channels</span>
                <h2 class="extra-large">Stay Connected</h2>
                <span class="heading-separator heading-separator-horizontal"></span>
                <p class="connect-subtitle">Follow daily updates, public initiatives, and live announcements from Manmohan Samal on Facebook and X (Twitter).</p>
            </div>
        </div>
    </div>

    <div class="container wow fadeInUp">
        <div class="row social-connect-row">
            {{-- Facebook Card --}}
            <div class="col-md-6 col-sm-12 social-connect-col">
                <div class="social-connect-card">
                    <div class="social-card-accent-fb"></div>
                    <div class="social-card-header">
                        <div class="social-card-identity">
                            <span class="social-platform-icon fb"><i class="fa fa-facebook"></i></span>
                            <div>
                                <h4 class="social-card-title">Facebook</h4>
                                <span class="social-card-handle">@manmohansamalji</span>
                            </div>
                        </div>
                        <a href="https://www.facebook.com/manmohansamalji" target="_blank" rel="noopener noreferrer" class="social-follow-btn fb-btn">
                            Follow Page <i class="fa fa-external-link"></i>
                        </a>
                    </div>

                    <div class="social-embed-viewport" id="fb-embed-container">
                        <div class="fb-iframe-frame" id="fb-iframe-frame">
                            <iframe
                                id="fb-page-iframe"
                                title="Manmohan Samal Facebook Page"
                                src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2Fmanmohansamalji&tabs=timeline&width=500&height=500&small_header=false&adapt_container_width=true&hide_cover=false&show_facepile=true"
                                width="500"
                                height="500"
                                scrolling="no"
                                frameborder="0"
                                allowfullscreen="true"
                                allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"
                                loading="lazy">
                            </iframe>
                        </div>
                    </div>

                    <div class="social-card-footer">
                        <span><i class="fa fa-check-circle" style="color:#4e9af8;"></i> Official Facebook Page</span>
                        <a href="https://www.facebook.com/manmohansamalji" target="_blank" rel="noopener noreferrer">
                            View on Facebook <i class="fa fa-angle-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Twitter / X Card --}}
            <div class="col-md-6 col-sm-12 social-connect-col">
                <div class="social-connect-card">
                    <div class="social-card-accent-x"></div>
                    <div class="social-card-header">
                        <div class="social-card-identity">
                            <span class="social-platform-icon x-brand"><i class="fa fa-twitter"></i></span>
                            <div>
                                <h4 class="social-card-title">X (Twitter)</h4>
                                <span class="social-card-handle">@ManmohanSamal</span>
                            </div>
                        </div>
                        <a href="https://x.com/ManmohanSamal" target="_blank" rel="noopener noreferrer" class="social-follow-btn x-btn">
                            Follow @ManmohanSamal <i class="fa fa-external-link"></i>
                        </a>
                    </div>

                    <div class="social-embed-viewport">
                        <div class="x-embed-stage">
                            <div class="x-widget-wrap" id="x-widget-wrap">
                                <a class="twitter-timeline"
                                   data-lang="en"
                                   data-width="100%"
                                   data-height="500"
                                   data-dnt="true"
                                   data-theme="dark"
                                   data-chrome="noheader nofooter transparent"
                                   href="https://x.com/ManmohanSamal?ref_src=twsrc%5Etfw">
                                    Posts by @ManmohanSamal
                                </a>
                            </div>

                            <div class="social-fallback-card" id="x-fallback-card">
                                <div>
                                    <div class="social-fallback-banner"></div>
                                    <div class="social-fallback-body">
                                        <img src="{{asset('assets')}}/images/about_feat_bg_2.jpg" alt="Manmohan Samal" class="social-fallback-avatar">
                                        <h4 class="social-fallback-name">Manmohan Samal <i class="fa fa-check-circle" style="color:#1da1f2;font-size:16px;"></i></h4>
                                        <span class="social-fallback-handle">@ManmohanSamal</span>
                                        <p class="social-fallback-bio">
                                            Indian Politician &amp; Social Welfare Worker • State President, Bharatiya Janata Party (BJP) Odisha • Former Minister, Govt. of Odisha &amp; Ex-MP (Rajya Sabha).
                                        </p>
                                        <ul class="social-fallback-highlights">
                                            <li><i class="fa fa-bullhorn"></i> Live speeches, policy statements &amp; press notes</li>
                                            <li><i class="fa fa-users"></i> Public outreach &amp; grassroots initiatives in Odisha</li>
                                            <li><i class="fa fa-calendar"></i> Daily event photos &amp; organisational updates</li>
                                        </ul>
                                        <div class="social-fallback-actions">
                                            <a href="https://x.com/ManmohanSamal" target="_blank" rel="noopener noreferrer" class="social-fallback-cta">
                                                View Live Posts on X <i class="fa fa-external-link"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="social-fallback-note">
                                    <span id="x-embed-status">Loading live X timeline... (requires active X login in browser)</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="social-card-footer">
                        <span><i class="fa fa-check-circle" style="color:#eab519;"></i> Official X Profile</span>
                        <a href="https://x.com/ManmohanSamal" target="_blank" rel="noopener noreferrer">
                            View on X <i class="fa fa-angle-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@stop

@section('js')
<script async src="https://platform.x.com/widgets.js" charset="utf-8"></script>
<script>
    (function () {
        function resizeFacebookEmbed() {
            var container = document.getElementById('fb-embed-container');
            var iframe = document.getElementById('fb-page-iframe');
            if (!container || !iframe) return;
            var available = Math.floor(container.clientWidth - 32);
            var targetWidth = Math.max(280, Math.min(500, available));
            var currentSrc = iframe.getAttribute('src') || '';
            if (currentSrc.indexOf('width=' + targetWidth + '&') === -1) {
                iframe.setAttribute('width', targetWidth);
                iframe.setAttribute(
                    'src',
                    'https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2Fmanmohansamalji&tabs=timeline&width=' +
                        targetWidth +
                        '&height=500&small_header=false&adapt_container_width=true&hide_cover=false&show_facepile=true'
                );
            }
        }

        window.addEventListener('load', resizeFacebookEmbed);
        var fbResizeTimer;
        window.addEventListener('resize', function () {
            clearTimeout(fbResizeTimer);
            fbResizeTimer = setTimeout(resizeFacebookEmbed, 250);
        });

        var xWrap = document.getElementById('x-widget-wrap');
        var xFallback = document.getElementById('x-fallback-card');
        var xStatus = document.getElementById('x-embed-status');
        var xRendered = false;

        function bindTwitterEvents() {
            if (!window.twttr || !window.twttr.events) return false;
            window.twttr.events.bind('rendered', function (event) {
                if (!event || !event.target) return;
                var h = event.target.offsetHeight || 0;
                if (h > 140) {
                    xRendered = true;
                    if (xWrap) xWrap.classList.add('is-ready');
                    if (xFallback) xFallback.style.display = 'none';
                } else if (xStatus) {
                    xStatus.textContent = 'Sign in to X in your browser to view inline timeline, or open directly above.';
                }
            });
            return true;
        }

        if (!bindTwitterEvents()) {
            var xCheckInterval = setInterval(function () {
                if (bindTwitterEvents()) {
                    clearInterval(xCheckInterval);
                }
            }, 300);
            setTimeout(function () {
                clearInterval(xCheckInterval);
                if (!xRendered && xStatus) {
                    xStatus.textContent = 'Inline X feed blocked or requires X login — open @ManmohanSamal directly.';
                }
            }, 4500);
        } else {
            setTimeout(function () {
                if (!xRendered && xStatus) {
                    xStatus.textContent = 'Inline X feed blocked or requires X login — open @ManmohanSamal directly.';
                }
            }, 4500);
        }
    })();
</script>
@stop