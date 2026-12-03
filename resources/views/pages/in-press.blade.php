@extends('layout.home_master')
@section('css')
    <style>
        .page-header {
            margin: 0;
            padding: 100px 0 100px;
            position: relative;
            overflow: hidden;
            z-index: 1;
            width: 100%;
            background-size: cover !important;
            background-attachment: scroll;
            background-color: transparent;
            background-repeat: no-repeat!important;
            border: 0px solid #FFF;
        }
    </style>
@stop
@section('body')
    <section class="page-header">

        <div class="container">

            <div class="row">

                <div class="col-sm-12 text-center">

                    <h3>
                        In Press
                    </h3>

                    <p class="page-breadcrumb">
                        <a href="#">Home</a> / In Press
                    </p>
                </div>
            </div> <!-- end .row  -->

        </div> <!-- end .container  -->

    </section> <!-- end .page-header  -->

    <!-- TEAM SECTION 01 -->

    <section class="section-content-block section-secondary-bg">

        <div class="container wow fadeInUp">

            <div class="row section-heading-wrapper">

                <div class="col-md-12 col-sm-12 text-center">
                    <h2 class="section-heading">In Press</h2>
                </div> <!-- end .col-sm-10  -->
            </div> <!-- end .row  -->
            <div class="row">
                @if(count($data)!="")
                   @foreach($data as $row)
                    <div class="col-lg-6 col-md-offset-0 col-md-6 col-md-offset-0 col-sm-8 col-sm-offset-2 col-xs-10 col-xs-offset-1">
                        <div class="team-layout-1">
                            <figure class="team-member">
                                @if($row->media_type=='youtube')
                                <a href="#" title="ALEXANDER GARY">
                                    <iframe width="560" height="315" src="{{$row->youtube_url}}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                                    
                                </a>
                                @else($row->media_type=='video')
                                <a href="#" title="ALEXANDER GARY">
                                    <video width="320" height="240" controls>
                                            <source src="{{asset($row->video)}}" type="video/mp4">
                                    </video>
                                </a>
                                @endif
                            </figure> <!-- end. team-member  -->
                            <article class="team-info">
                                <h5><a href="{{$row->link}}" target="_blank">{{$row->title}}</a></h5>
                            </article>
                        </div> <!--  end team-layout-1 -->

                    </div> <!--  end .col-md-4 col-sm-12  -->
                  @endforeach
                @endif
            </div> <!-- end .row  -->

        </div> <!-- end .container  -->

    </section> <!--  end .section-our-team -->

    <!-- TEAM SECTION 02 -->
@stop