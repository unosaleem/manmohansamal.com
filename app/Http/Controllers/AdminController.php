<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Session;
use App\AdminModel;
use Image;
use Mail;
class AdminController extends Controller
{
    //
    public function dashboard(){
        if(Session::has('admin')){
        $data['title']="dashboard";
        $data['nav']="dashboard";
        return view('admin.dashboard',$data);
        }else{
            return redirect('auth/');
        }
    }
    public function new_slider(){
        if(Session::has('admin')){
        $data['title']="new-slider";
        $data['nav']="new-slider";
		return view('admin.new-slider',$data);
        }else{
            return redirect('auth/');
        }
    }
    public function post_new_slider(Request $request){
        if(Session::has('admin')){
            $post = $request->all();
            //echo '<pre>'; print_r($post['input']); exit;
            $model = new AdminModel();
            if($request->hasFile('slider_image')) {
                $image = $request->file('slider_image');
                $path = "admin-assets/images/slider/";
                $uploadImage = $this->storeImages($image, $path, 1920, 500);
                $post['input']['slider_image'] = $path . '/thumbnail_images/' . $uploadImage;
            }
            //echo '<pre>'; print_r($_SERVER); exit;
            $post['input']['date_time'] = date('Y-m-d', time());
            $post['input']['is_active'] = "1";
            //echo '<pre>'; print_r($post['input']); exit;
            $sql=$model->insert_data('tbl_slider',$post['input']);
            if($sql['code'] == 200){
                Session::flash('success', 'slider Inserted successful.');
            }else{
                Session::flash('error', 'getting error.');
            }
            return redirect($_SERVER['HTTP_REFERER']);
        }else{
            return redirect('auth/');
        }
    }
    public function all_slider(){
        if(Session::has('admin')){
        $model = new AdminModel();
        $data['title']="all-slider";
        $data['nav']="all-slider";
        $data['slider'] = $model->getData('tbl_slider', array('is_active' =>'1'), 'get', array('id' => 'Desc'));
		return view('admin.all-slider',$data);
        }else{
            return redirect('auth/');
        }
    }
    public function new_Journey(){
        if(Session::has('admin')){
            $data['title']="Manmohan Samal || Admin";
            $data['nav']="new-journey";
            return view('admin.new-journey',$data);
        }else{
            return redirect('auth/');
        }
    }
    public function post_new_Journey(Request $request){
        if(Session::has('admin')){
            $post = $request->all();
            //echo '<pre>'; print_r($post['input']); exit;
            $model = new AdminModel();
            if($request->hasFile('image')) {
                $image = $request->file('image');
                $path = "admin-assets/images/journey/";
                $uploadImage = $this->storeImages($image, $path, 700, 550);
                $post['input']['image'] = $path . '/thumbnail_images/' . $uploadImage;
            }
            //echo '<pre>'; print_r($_SERVER); exit;
            $post['input']['date_time'] = date('Y-m-d', time());
            $post['input']['is_active'] = "1";
            //echo '<pre>'; print_r($post['input']); exit;
            $sql=$model->insert_data('tbl_journey',$post['input']);
            if($sql['code'] == 200){
                Session::flash('success', 'new journey image Inserted successful.');
            }else{
                Session::flash('error', 'getting error.');
            }
            return redirect($_SERVER['HTTP_REFERER']);
        }else{
            return redirect('auth/');
        }
    }
    public function all_Journey(){
        if(Session::has('admin')){
        $model = new AdminModel();
        $data['title']="all-journey";
        $data['nav']="all-journey";
        $data['journey'] = $model->getData('tbl_journey', array('is_active' =>'1'), 'get', array('id' => 'Desc'));
		return view('admin.all-journey',$data);
        }else{
            return redirect('auth/');
        }
    }
    public function new_media_coverage(){
        if(Session::has('admin')){
            $data['title']="Manmohan Samal || Admin";
            $data['nav']="new-journey";
            return view('admin.new-media-coverage',$data);
        }else{
            return redirect('auth/');
        }
    }
    public function post_new_media_coverage(Request $request)
    {
        $url = url()->current();
        if (Session::has('admin')) {
            $model = new AdminModel();
            $post = $request->all();
            if($request->hasFile('video')) {
                $image = $request->file('video');
                $path = "admin-assets/images/video/";
                $uploadImage = $this->storeImages($image, $path, 500, 500);
                $post['input']['video'] = $path . '/thumbnail_images/' . $uploadImage;
            }
            if ($post['where']['id'] == "") {
                //insert
                // $check = $model->getData('tbl_about_section', array('course_url' => $post['input']['course_url']), 'first');
                // if ($check == "") {
                    //insert
                    $sql = $model->insert_data('tbl_media_coverage', array_merge($post['input'], array('is_active' => '1', 'date_time' => date('Y-m-d', time()))));
                    if ($sql['code'] == 200) {
                        Session::flash('success', 'media coverage Insert Successful.');
                    } else {
                        Session::flash('error', 'Getting Error');
                    }
                // } else {
                //     Session::flash('warning', $post['input']['title'] . ' Course exits.');

                // }
            } else {
                //update
                $sql = $model->update_course('tbl_media_coverage', $post['where'], $post['input']);
                if ($sql['code'] == 200) {
                    Session::flash('success', 'Update media coverage Successful.');
                } else {
                    Session::flash('error', 'Getting Error');
                }
            }
            return redirect($_SERVER['HTTP_REFERER']);


        } else {
            return redirect('/auth?url=' . $url);
        }
    }
    public function all_media_coverage(){
        if(Session::has('admin')){
        $model = new AdminModel();
        $data['title']="all-media-coverage";
        $data['nav']="all-media-coverage";
        $data['media'] = $model->getData('tbl_media_coverage', array('is_active' =>'1'), 'get', array('id' => 'Desc'));
		return view('admin.all-media-coverage',$data);
        }else{
            return redirect('auth/');
        }
    }
    public function new_press(){
        if(Session::has('admin')){
            $data['title']="Manmohan Samal || Admin";
            $data['nav']="new-press";
            return view('admin.new-press',$data);
        }else{
            return redirect('auth/');
        }
    }
    public function post_new_press(Request $request)
    {
        $url = url()->current();
        if (Session::has('admin')) {
            $model = new AdminModel();
            $post = $request->all();
            if($request->hasFile('video')) {
                $image = $request->file('video');
                $path = "admin-assets/images/video/";
                $uploadImage = $this->storeImages($image, $path, 500, 500);
                $post['input']['video'] = $path . '/thumbnail_images/' . $uploadImage;
            }
            if ($post['where']['id'] == "") {
                //insert
                // $check = $model->getData('tbl_about_section', array('course_url' => $post['input']['course_url']), 'first');
                // if ($check == "") {
                    //insert
                    $sql = $model->insert_data('tbl_press', array_merge($post['input'], array('is_active' => '1', 'date_time' => date('Y-m-d', time()))));
                    if ($sql['code'] == 200) {
                        Session::flash('success', 'press Insert Successful.');
                    } else {
                        Session::flash('error', 'Getting Error');
                    }
                // } else {
                //     Session::flash('warning', $post['input']['title'] . ' Course exits.');

                // }
            } else {
                //update
                $sql = $model->update_course('tbl_press', $post['where'], $post['input']);
                if ($sql['code'] == 200) {
                    Session::flash('success', 'Update press Successful.');
                } else {
                    Session::flash('error', 'Getting Error');
                }
            }
            return redirect($_SERVER['HTTP_REFERER']);


        } else {
            return redirect('/auth?url=' . $url);
        }
    }
    public function all_press(){
        if(Session::has('admin')){
        $model = new AdminModel();
        $data['title']="all-gallery";
        $data['nav']="all-gallery";
        $data['press'] = $model->getData('tbl_press', array('is_active' =>'1'), 'get', array('id' => 'Desc'));
		return view('admin.all-press',$data);
        }else{
            return redirect('auth/');
        }
    }
    public function new_gallery(){
        if(Session::has('admin')){
            $data['title']="Manmohan Samal || Admin";
            $data['nav']="new-gallery";
            return view('admin.new-gallery',$data);
        }else{
            return redirect('auth/');
        }
    }
    public function post_new_gallery(Request $request){
        if(Session::has('admin')){
            $post = $request->all();
            //echo '<pre>'; print_r($post['input']); exit;
            $model = new AdminModel();
            if($request->hasFile('image')) {
                $image = $request->file('image');
                $path = "admin-assets/images/gallery/";
                $uploadImage = $this->storeImages($image, $path, 1080, 1080);
                $post['input']['image'] = $path . '/thumbnail_images/' . $uploadImage;
            }
            //echo '<pre>'; print_r($_SERVER); exit;
            $post['input']['date_time'] = date('Y-m-d', time());
            $post['input']['is_active'] = "1";
            //echo '<pre>'; print_r($post['input']); exit;
            $sql=$model->insert_data('tbl_gallery',$post['input']);
            if($sql['code'] == 200){
                Session::flash('success', 'new gallery image Inserted successful.');
            }else{
                Session::flash('error', 'getting error.');
            }
            return redirect($_SERVER['HTTP_REFERER']);
        }else{
            return redirect('auth/');
        }
    }
    public function all_gallery(){
        if(Session::has('admin')){
        $model = new AdminModel();
        $data['title']="all-gallery";
        $data['nav']="all-gallery";
        $data['gallery'] = $model->getData('tbl_gallery', array('is_active' =>'1'), 'get', array('id' => 'Desc'));
		return view('admin.all-gallery',$data);
        }else{
            return redirect('auth/');
        }
    }
    public function new_branch()
    {
        $url = url()->current();
        if (Session::has('admin')) {
            $model = new BranchModel();
            $data['title'] = "kids School || Admin";
            $data['nav'] = "new-branch";
            $lastId = $model->getLastId('tbl_branch', 'id', '');
            if ($lastId == "") {
                $data['last_id'] = 1;
            } else {
                $data['last_id'] = $lastId->id + 1;
            }
            $data['data'] = $model->getData('tbl_branch', '', 'get');
            return view('admin.new-branch', $data);

        } else {
            return redirect('/auth?url=' . $url);
        }
    }
    public function storeImages($pic, $destinationPath, $width, $height)
    {
        //$originalImage= $request->file('filename');
        $thumbnailImage = Image::make($pic);
        $thumbnailPath = $destinationPath . 'thumbnail_images/';
        $originalPath = $destinationPath;
        $file = time() . $pic->getClientOriginalName();
        $thumbnailImage->save($originalPath . $file);
        $thumbnailImage->resize($width, $height);
        $thumbnailImage->save($thumbnailPath . $file);
        return $file;
    }
    public function post_new_branch(Request $request)
    {
        $url = url()->current();
        if (Session::has('admin')) {
            $model = new BranchModel();
            $post = $request->all();
            if($request->hasFile('logo')) {
                $image = $request->file('logo');
                $path = "admin-assets/images/branch_logo/";
                $uploadImage = $this->storeImages($image, $path, 100, 100);
                $post['input']['logo'] = $path . '/thumbnail_images/' . $uploadImage;
            }
            if ($post['where']['id'] == "") {
                //insert
                $sql = $model->insert_data('tbl_branch', array_merge($post['input'], array('is_active' => '1', 'date_time' => date('Y-m-d', time()))));
                if ($sql['code'] == 200) {
                    $branch_id = $sql['last_id'];
                    if(count($post['branch_login']) !=0){
                        foreach ($post['branch_login'] as $row){
                            $data_login = array(
                                'branch_id' => $branch_id,
                                'name' => $row['name'],
                                'email' => $row['email'],
                                'password' => md5($row['password']),
                                'salt_password' => $row['salt_password'],
                                'is_active' => '1',
                                'date_time' => date('Y-m-d', time()),
                            );
                            $model->insert_data('tbl_login', $data_login);
                        }
                    }
                    Session::flash('success', 'branch Insert Successful.');

                } else {
                    Session::flash('success', 'Getting Error');
                }
                //echo '<pre>'; print_r($sql['input']); exit;
                
            } else {
                //echo '<pre>'; print_r($post['input']); exit;
                $sql = $model->update_data('tbl_branch',$post['where'], $post['input']);
                if ($sql['code'] == 200) {
                     Session::flash('success', 'Update branch Successful.');
                } else {
                    Session::flash('error', 'Getting Error');
                }
            }
            return redirect($_SERVER['HTTP_REFERER']);

        } else {
            return redirect('/auth?url=' . $url);
        }
    }
    public function update_branch()
    {
        $url = url()->current();
        if (Session::has('admin')) {
            $model = new BranchModel();
            $data['id'] = $_GET['id'];
            $data['title'] = "kids School || Admin";
            $data['nav'] = "new-branch";
            $data['details'] = $model->getData('tbl_branch', array('id' => $_GET['id']), 'first', array('id' => 'Desc'));

            return view('admin.new-branch', $data);

        } else {
            return redirect('/auth?url=' . $url);
        }
    }
    public function get_single_details(){
        if(Session::has('admin')){
            $model = new AdminModel();
            $sql = $model->getData('tbl_'.$_GET['tab'], $_GET['where'], 'first');
            return json_encode(array('code'=> 200, 'data'=> $sql));
        }else{
            return json_encode(array('code'=>404, 'msg'=>'Auth not fond try again.'));
        }
    }
    public function update_status(Request $request){
        $model = new AdminModel();
        $post = $request->all();
        $sql = $model->update_data('tbl_' . $post['tab'], $post['where'], $post['input']);
        if ($sql['code'] == 200) {
            return json_encode(array('code' => 200, 'msg' => 'Status update successful.'));
        } else {
            return json_encode(array('code' => 400, 'msg' => 'Getting Errro.'));
        }
    }
    
    
    
}
