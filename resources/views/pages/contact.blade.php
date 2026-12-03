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
    <section class="page-header" data-stellar-background-ratio="1.2">

        <div class="container">

            <div class="row">

                <div class="col-sm-12 text-center">


                    <h3>
                        Contact Us
                    </h3>

                    <p class="page-breadcrumb">
                        <a href="{{url('/')}}">Home</a> / Contact
                    </p>


                </div>

            </div> <!-- end .row  -->

        </div> <!-- end .container  -->

    </section> <!-- end .page-header  -->

    <!--  MAIN CONTENT  -->
{{--    <section class="section-content-block">--}}

{{--        <div class="container">--}}

{{--            <div class="row">--}}

{{--                <div class ="col-md-12">--}}
{{--                    <h2 class="contact-title">Contact us</h2>--}}
{{--                </div>--}}

{{--                <div class="col-md-3">--}}

{{--                    <ul class="contact-info">--}}
{{--                        <li>--}}
{{--                            <span class="icon-container"><i class="fa fa-home"></i></span>--}}
{{--                            <address>3100 C/A Mouchak,Sylhet,UK</address>--}}
{{--                        </li>--}}
{{--                    </ul>--}}

{{--                </div>--}}

{{--                <div class="col-md-3">--}}

{{--                    <ul class="contact-info">--}}

{{--                        <li>--}}
{{--                            <span class="icon-container"><i class="fa fa-phone"></i></span>--}}
{{--                            <address><a href="tel:+919437019822">+9194370 19822</a></address>--}}
{{--                        </li>--}}

{{--                    </ul>--}}

{{--                </div>--}}

{{--                <div class="col-md-3">--}}
{{--                    <ul class="contact-info">--}}
{{--                        <li>--}}
{{--                            <span class="icon-container"><i class="fa fa-envelope"></i></span>--}}
{{--                            <address><a href="mailto:manmohansamal19@gmail.com">manmohansamal19@gmail.com--}}
{{--                                </a></address>--}}
{{--                        </li>--}}
{{--                    </ul>--}}

{{--                </div>--}}

{{--                <div class="col-md-3">--}}

{{--                    <ul class="contact-info">--}}
{{--                        <li>--}}
{{--                            <span class="icon-container"><i class="fa fa-globe"></i></span>--}}
{{--                            <address><a href="#">www.yourdomain.com</a></address>--}}
{{--                        </li>--}}
{{--                    </ul>--}}

{{--                </div>--}}

{{--            </div>--}}

{{--        </div>--}}

{{--    </section>--}}
    <section class="section-content-block section-secondary-bg">

        <div class="container">

            <div class="row">

                <div class="col-sm-6 wow fadeInLeft">

                    <div class="contact-form-block">

                        <h2 class="contact-title">Get In Touch</h2>

                        <form role="form" action="#" method="post" id="contact-form">
                            <div class="row">
                                <div class="col-sm-6 col-md-6">
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="user_name" name="user_name" placeholder="Name" data-msg="Please Write Your Name" />
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6">
                                    <div class="form-group">
                                        <input type="email" class="form-control" id="user_email" name="user_email" placeholder="Email" data-msg="Please Write Your Valid Email" />
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6 col-md-6">
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="contact_us" name="email_subject" placeholder="Contact number" data-msg="Please Write Your Message Subject" />
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6">
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="subject" name="email_subject" placeholder="Subject" data-msg="Please Write Your Message Subject" />
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12 col-md-12">
                                    <div class="form-group">
                                        <textarea class="form-control" rows="5" name="email_message" id="email_message" placeholder="Message" data-msg="Please Write Your Message" ></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <button type="submit" class="btn btn-theme">Send Now</button>
                            </div>

                        </form>

                    </div> <!-- end .contact-form-block  -->

                </div> <!--  end col-sm-6  -->

                <div class="col-sm-6 wow fadeInRight">

{{--                    <h2 class="contact-title">Our Location</h2>--}}


                    <div class="section-google-map-block wow fadeInUp">

                        <ul class="contact-info">
                            <li>
                                <span class="icon-container"><i class="fa fa-home"></i></span>
                                <address>BJP State Office Unit-3, 4R-3/2, Janpath Rd, Ekamra Vihar,<br/> Kharvela Nagar, Bhubaneswar, Odisha 751001.</address>
                            </li>
                            <li>
                                <span class="icon-container"><i class="fa fa-phone"></i></span>
                                <address><a href="tel:+919437019822">+9194370 19822</a></address>
                            </li>
                            <li>
                                <span class="icon-container"><i class="fa fa-envelope"></i></span>
                                <address><a href="mailto:manmohansamal19@gmail.com">manmohansamal19@gmail.com
                                    </a></address>
                            </li>

                        </ul>

                    </div> <!-- end .section-content-block  -->

                </div> <!--  end col-sm-6  -->

            </div> <!-- end row  -->

        </div> <!--  end .container -->

    </section> <!-- end .section-content-block  -->

@stop