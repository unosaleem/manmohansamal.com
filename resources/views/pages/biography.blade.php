@extends('layout.home_master')
@section('css')
<style>
    .about-us-container {background: #F9FAFB;position: relative;width: 100%;z-index: 2;
        padding: 0px 0px 0px;margin-top: 0px;}
    ul.custom-bullet-list li:before {
        content: '';
        display: inline-block;
        width: 8px;
        background: transparent;
        border: 1px solid #dd8e53;
        margin: 0 11px 0 0;
        height: 8px;
        position: absolute;
        top: 15px;
        left: 6px;
        -webkit-border-radius: 100%;
        -moz-border-radius: 100%;
        border-radius: 100%;
        -webkit-background-clip: padding-box;
        -moz-background-clip: padding;
        background-clip: padding-box;
    }
    span.heading-separator {
        display: inline-block;
        width: 2px;
        height: 32px;
        background: #e6883e !important;
        margin-top: 12px;
    }
    .section-content-block {
        padding: 50px 0 50px 0;
        background: #FFFFFF;
    }
    .about-us-container {
        background: #F9FAFB;
        position: relative;
        width: 100%;
        z-index: 2;
        padding: 20px 20px 20px;
        margin-top: 0px;
    }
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
                        Biography
                    </h3>

                    <p class="page-breadcrumb">
                        <a href="{{url('/')}}">Home</a> / Biography
                    </p>


                </div>

            </div> <!-- end .row  -->

        </div> <!-- end .container  -->

    </section> <!-- end .page-header  -->
    <section class="section-content-block">

        <div class="container">

            <div class="row">

                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                    <div class="about-us-container theme-custom-box-shadow">

                        <div class="row section-heading-wrapper margin-bottom-11">

                            <div class="col-lg-12 col-md-12 col-sm-12 text-left no-img-separator">

                            </div> <!-- end .col-sm-10  -->

                        </div>

                        <div class="about-details">
                            <div class="row">
                                <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                                    <h4>1. Career Profile:</h4>
                                    <h4>Student Politics:</h4>
                                    <ul class="custom-bullet-list">
                                        <li>1978-79: President, Bhadrak College Student ‘s Union.</li>
                                        <li>1979 : State Asst. Secy. ABVP</li>
                                        <li>1981 : State Secretery, ABVP.</li>
                                        <li>1982 : State Vice-President ABVP</li>

                                    </ul>
                                    <h4>Public Life:</h4>
                                    <ul class="custom-bullet-list">
                                        <li>1982 :Joined BJP .</li>
                                        <li>1982 : President of BJP, G.P. Unit</li>
                                        <li>1983 : President of BJP Mandal ( Constituency Unit)</li>
                                        <li>1984 : State Executive Member, BJP</li>
                                        <li>1988 : State President, BJYM</li>
                                        <li>1990 : State Secretary, BJP</li>
                                        <li>1992 -1999: State General Secretary, BJP ( Three Terms)</li>
                                        <li>1999 ( 2nd November ) to 2004 ( May 17): State President, BJP Odisha</li>

                                    </ul>
                                </div>
                                <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">

                                    <figure class="about-img theme-custom-box-shadow">
                                        <img src="{{asset('assets')}}/images/about_feat_bg_2.jpg" alt="about"/>
                                    </figure> <!-- end .cause-img  -->

                                </div> <!--  end .col-lg-6 col-md-6 col-sm-12 col-xs-12  -->
                            </div>

                            <h4>2. Achievements as State President as follows:</h4>
                              <ul class="custom-bullet-list">
                                  <li>2000 : 38 MLAs & 9 MPs elected</li>
                                  <li>2004 : 32 MLAs & 7 MPs elected</li>
                                  <li>2002 : 7 Zilla Parishad Presidents, 12 Zila Parishad Vice-Presidents & 27 Chairmen of
                                  </li>Municipalities elected</li>
                                  <li>2000-2004: Member of Parliament, Rajya Sabha</li>
                                  <li>2004 (May) - 2008 (December) : Minister of Revenue & Disaster Management,
                                  Food Supplies & Consumer Welfare, Govt. of Odisha.</li>
                              </ul>
                            <h4>3. Performance Highlights:</h4>
                            <ul class="custom-bullet-list">
                               <li> a) Formulation of a Resettlement & Rehabilitation Policy which is 1st of it’s kind in India
                                and acclaimed as the best tender policy of Odisha in the year 2005 and in the world,</li>
                               <li> b) Distribution of Land to 5 Lac Landless Poor in General & SC/ST in particular under
                                Basundhara Yojana,</li>
                               <li> c) Opening of new Tehsils, raising their number from 171 to 814, enabling the Revenue
                                Administration to reach the grass roots,</li>
                               <li> d) Disaster Management Strengthened. Odisha became a pioneering state in the
                                country in this regard,</li>
                               <li> e) For the first time in India, House Building Grant & Crop Loss Assistance was
                                disbursed by cheque in order to check corruption.52 Lac ‘0’ Accounts were opened
                                in 2004 for disbursement of relief.</li>
                               <li> f) Major change in Odisha Relief Code made to make it more people oriented. A new
                                revolutionary measure introduced in terms of the Code called ‘Vasundhara Yojana’
                                for pre-procurement of Rice to the extent of 46 Lacs tonnes from farmers.6 Lac MTs
                                capacity Godowns were created. Distress Cell of Paddy was set-up,</li>
                               <li> g) Process for simplification of Revenue Law was initiated and Land Passbooks with all
                                Revenue documents distributed to 86 Lac families,</li>
                               <li> h) Forest land de-reserved and distributed to about 3 Lacs landless tribals,</li>
                               <li> i) In terms of Paddy procurement, Odisha rose upto 2nd Rank ,from 26th place in the
                                country. The achievement was highly appreciated by the Govt. of India Authorities,</li>
                               <li> j) Payment to farmers disbursed through Cheque to free them from the corrupt
                                middlemen. It was a pioneering initiative in India. States like Punjab and Haryana
                                followed it later.</li>
                            </ul>
                            <h4>4. Present Assignments:</h4>
                            <ul class="custom-bullet-list">
                                <li>Member BJP Stare Core Team,</li>
                                <li>Chairman of Discipline Committee,</li>
                                <li>State Convenor , Aajeevan Sehyog Nidhi.</li>
                            </ul>
                        </div> <!--  end .about-details -->

                    </div>

                </div> <!--  end .col-lg-6 col-md-6 col-sm-12 col-xs-12 -->

                </div> <!--  end .row  -->
        </div>

    </section> <!--  end .section-about-us -->
@stop