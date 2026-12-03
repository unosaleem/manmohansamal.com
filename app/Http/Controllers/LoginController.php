<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Session;
use App\AdminModel;
use Image;
use Mail;
class LoginController extends Controller
{
    //
    public function loginAdmin(Request $request)
    {
        if (Session::has('admin')) {
            return redirect('admin/dashboard');
        } else {
            $model = new AdminModel();
            $post = $request->all();
            $sql = $model->login($post);
            if ($sql['code'] == 200) {
                Session::put('admin', $sql['data']);
            } else {
                Session::flash('error', $sql['msg']);

            }
            return redirect('admin/dashboard');
        }
    }
     // start Logout =====================================================================================
     public function logout()
     {
         Session::flush();
         return redirect('auth/');
     }
     public function index()
     {
         if (Session::has('admin')) {
             return redirect('admin/dashboard');
         } else {
             $data['title'] = "Manmohansamal || Admin";
             if (isset($_GET['url'])) {
                 $data['url'] = $_GET['url'];
             } else {
                 $data['url'] = url('admin/dashboard');
             }
             return view('admin.login', $data);
         }
     }
}
