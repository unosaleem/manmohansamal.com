@extends('layout.home_master')
@section('css')
<style>
    .section-content-block {padding: 50px 0 50px 0!important;}
    .page-header {
        margin: 0;
        padding: 200px 0 100px;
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
    .vbox-container img { max-width: 100%;height: 600px;}
</style>
@stop
@section('body')
    <section class="page-header" data-stellar-background-ratio="1.2">

        <div class="container">

            <div class="row">

                <div class="col-sm-12 text-center">
                    <h3>Gallery</h3>
                    <p class="page-breadcrumb">
                        <a href="{{url('/')}}">Home</a> / Gallery
                    </p>
                </div>
            </div> <!-- end .row  -->
        </div> <!-- end .container  -->
    </section> <!-- end .page-header  -->

    <!--  GALLERY CONTENT  -->
    <section class="section-content-block section-secondary-bg">

        <div class="container">

            <div class="row section-heading-wrapper">

                <div class="col-md-12 col-sm-12 text-center">
                    <h2 class="section-heading"><span></span>Gallery</h2>

                </div> <!-- end .col-sm-10  -->

            </div> <!-- end .row  -->

        </div> <!--  end .container -->

        <div class="container wow fadeInUp">


            <div class="row no-padding-gallery">
                @if(count($data)!="")
                   @foreach($data as $row)
                    <div class="col-md-4 col-sm-12">

                        <div class="team-layout-1 theme-custom-box-shadow theme-custom-box-animation">

                            <a class="gallery-light-box"  data-gall="myGallery" href="{{asset($row->image)}}">

                                <figure class="gallery-img">

                                    <img src="{{asset($row->image)}}" alt="gallery image"/>

                                </figure> <!-- end .cause-img  -->

                            </a>
                        </div> <!--  end team-layout-1 -->

                    </div> <!--  end .col-md-4 col-sm-12  -->
                    @endforeach
                @endif
            </div> <!-- end .row  -->
        </div><!-- end .container-fluid  -->

    </section> <!-- end .section-content-block  -->
@stop