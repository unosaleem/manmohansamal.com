<!DOCTYPE html>
<html lang="en"> 
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
        <meta charset="utf-8">
        <title>Manmohan Samal</title>
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
        <meta name="description" content="Political Buddies - Election Campaign & Activism HTML5 Template">
        <meta name="author" content="xenioushk">
        <link rel="shortcut icon" href="{{asset('assets')}}/images/logo1.png" />

        <!-- HTML5 shim, for IE6-8 support of HTML5 elements -->
        <!--[if lt IE 9]>
          <script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
        <![endif]-->

        <!-- The styles -->
        <link rel="stylesheet" href="{{asset('assets')}}/css/bootstrap.min.css" />
        <link href="{{asset('assets')}}/css/font-awesome.min.css" rel="stylesheet" type="text/css" >
        <link href="{{asset('assets')}}/css/animate.css" rel="stylesheet" type="text/css" >
        <link href="{{asset('assets')}}/css/owl.carousel.css" rel="stylesheet" type="text/css" >
        <link href="{{asset('assets')}}/css/venobox.css" rel="stylesheet" type="text/css" >
        <link rel="stylesheet" href="{{asset('assets')}}/css/styles.css" />
        @yield('css')

    <body> 
        {{--<div id="preloader">
            <span class="margin-bottom"><img src="{{asset('assets')}}/images/loader.gif" alt="" /></span>
        </div>--}}
        @include('include.home_header')
        
        @yield('body')
        <!-- START FOOTER  -->

        @include('include.home_footer')

        <!-- END FOOTER  -->

        <!-- Back To Top Button  -->

        <a id="backTop">Back To Top</a>

        <script src="{{asset('assets')}}/js/jquery.min.js"></script>
        <script src="{{asset('assets')}}/js/bootstrap.min.js"></script>
        <script src="{{asset('assets')}}/js/wow.min.js"></script>
        <script src="{{asset('assets')}}/js/jquery.backTop.min.js"></script>
        <script src="{{asset('assets')}}/js/waypoints.min.js"></script>
        <script src="{{asset('assets')}}/js/waypoints-sticky.min.js"></script>
        <script src="{{asset('assets')}}/js/owl.carousel.min.js"></script>
        <script src="{{asset('assets')}}/js/jquery.stellar.min.js"></script>
        <script src="{{asset('assets')}}/js/jquery.counterup.min.js"></script>
        <script src="{{asset('assets')}}/js/venobox.min.js"></script>
        <script src="{{asset('assets')}}/js/jquery.countdown.min.js"></script>
        <script src="{{asset('assets')}}/js/custom-scripts.js"></script>
        @yield('js')
    </body>


<!-- Mirrored from templates.bwlthemes.com/political_buddies/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 17 Jun 2022 10:22:53 GMT -->
</html>