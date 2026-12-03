<style>
    .top-bar {background: #10ac47;color: #FFFFFF;font-size: 14px;}
    .navbar-default {border: none;background: transparent;margin-bottom: 0px;padding: 0px 0;}
</style>
<!--  HEADER -->
<header class="main-header clearfix" data-sticky_header="true">

<div class="top-bar hidden-xs hidden-sm visible-lg visible-md clearfix">
    <div class="container">
        <div class="row">
            <div class="col-md-8 col-sm-12">
                <p>
                    <span>&nbsp;<i class="fa fa-envelope-o"></i> <strong>Email: </strong><a href="mailto:manmohansamal19@gmail.com"> manmohansamal19@gmail.com</a></span>
                </p>
            </div>
            <div class="col-md-4 col-sm-12">
                <div class="top-bar-social">
                    <a href="https://www.facebook.com/SamalManmohan7" target="_blank" rel="noopener noreferrer"><i class="fa fa-facebook rounded-box"></i></a>
                    <a href="https://twitter.com/ManmohanSamal?ref_src=twsrc%5Etfw%7Ctwcamp%5Eembeddedtimeline%7Ctwterm%5Escreen-name%3AManmohanSamal%7Ctwcon%5Es1_c1" target="_blank"><i class="fa fa-twitter rounded-box"></i></a>
                </div>   
            </div> 
        </div>
    </div> <!--  end .container -->
</div> <!--  end .top-bar  -->

<section class="header-wrapper navgiation-wrapper">

    <div class="navbar navbar-default">			
        <div class="container">

            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="logo" href="{{url('/')}}"><img alt="" src="{{asset('assets')}}/images/logo1.png" style="width: 250px;"></a>
{{--            <p style="position:absolute;top:20px;left:200px;">Manmohan Samal <br/>Politician At Bharatiya Janata Party (BJP)</p>--}}
            </div>

            <div class="navbar-collapse collapse">
                <ul class="nav navbar-nav navbar-right">
                    
                    <li>
                        <a href="{{url('/')}}">Home</a>
                    </li>

                    
                    <li><a href="{{url('/biography')}}" title="About Us">Biography</a></li>

{{--                    <li><a href="#">Organisational Work</a></li>--}}
                    <li><a href="{{url('/in-press')}}">in press</a></li>
                    <li><a href="{{url('/gallery')}}">Gallery</a></li>
                    <li><a href="{{url('/contact-us')}}">Contact</a></li>
                </ul>
            </div>
        </div>
    </div>

</section>

</header> <!-- end main-header  -->