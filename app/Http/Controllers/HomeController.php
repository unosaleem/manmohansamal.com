<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\AdminModel;
class HomeController extends Controller
{
    //
    public function index(){
        $model = new AdminModel();
        $data['title']="home";
        $data['nav']="home";
        $data['data'] = $model->getData('tbl_journey', array('is_active' =>'1'), 'get', array('id' => 'Desc'));
        $data['media'] = $model->getData('tbl_media_coverage', array('is_active' =>'1'), 'get', array('id' => 'Desc'));
        $data['type'] = $this->is_mobile();
        return view('pages.index',$data);
    }
    public function Biography(){
        $data['title']="biography";
        $data['nav']="biography";
        return view('pages.biography',$data);
    }
    public function In_Press(){
        $model = new AdminModel();
        $data['title']="in-press";
        $data['nav']="in-press";
        $data['data'] = $model->getData('tbl_press', array('is_active' =>'1'), 'get', array('id' => 'Desc'));
        return view('pages.in-press',$data);
    }
    public function Gallery(){
        $model = new AdminModel();
        $data['title']="about-us";
        $data['nav']="gallery";
        $data['data'] = $model->getData('tbl_gallery', array('is_active' =>'1'), 'get', array('id' => 'Desc'));
        return view('pages.gallery',$data);
    }
    public function Contact(){
        $data['title']="about-us";
        $data['nav']="about-us";
        return view('pages.contact',$data);
    }
    public function is_mobile(){
        $useragent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $iPod = stripos($useragent, "iPod");
        $iPad = stripos($useragent, "iPad");
        $iPhone = stripos($useragent, "iPhone");
        $Android = stripos($useragent, "Android");
        $iOS = stripos($useragent, "iOS");
        //-- You can add billion devices

        $DEVICE = ($iPod||$iPad||$iPhone||$Android||$iOS);

        if ($DEVICE !=true) {
            return  array('code' =>200 ,'device' =>'web' );
        }else{
            return  array('code' =>201 ,'device' =>'mobile' );
        }
    }
}
