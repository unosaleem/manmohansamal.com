<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use DB;
class AdminModel extends Model
{
    //

    function login($post){
        $sql = DB::table('tbl_login')->select('id', 'email', 'mobile','name');
        if(is_numeric($post['email'])){
            $sql->where(array('mobile'=> $post['email']));
        }else{
            $sql->where(array('email'=> $post['email']));
        }
        $result = $sql->where(array('password'=>md5($post['pass']), 'is_active'=>'1'))->first();
        if($result ==""){
            $resultArray = array('code'=>400, 'msg'=>'Check your login details');
        }else{
            $resultArray = array('code'=>200, 'msg'=>'login successful.', 'data'=> (array)$result);
        }
        return $resultArray;

    }
    function getData($table, $where="", $type, $orderby="", $orwhere =""){
        $sql = DB::table($table);
        if($where!=""){
            $sql->where($where);
        }
        if($orwhere !=""){
            $sql->orWhere($orwhere);
        }
        if($orderby !=""){
            foreach ($orderby as $key=>$row){
                $sql->orderBy($key, $row);
            }
        }
        switch($type){
            case 'first':
                $result = $sql->first();
                break;
            case 'get':
                $result = $sql->get();
                break;
            case 'paginate':
                $result = $sql->paginate(20);
                break;
        }
        return $result;
    }
    function insert_data($table, $insert){
        $sql = DB::table($table)->insertGetId($insert);
        if($sql!=""){
            return array('code'=> 200, 'msg'=> 'Data Insert Successful.', 'last_id'=> $sql);

        }else{
            return array('code'=> 404, 'msg'=> 'Data Not insert');
        }
    }
    function delete_data($table,$where){
        $sql = DB::table($table)->where($where)->delete();
        if($sql){
            $result = array('code'=>200, 'msg'=>'deleted successful..');
        }else{
            $result = array('code'=>400, 'msg'=>'deleted error');
        }
        return $result;
    }
    function update_data($table, $where, $data){
        $sql = DB::table($table)->where($where)->update($data);
        if($sql){
            return array('code'=> 200, 'msg'=> 'Data update success.');

        }else{
            return array('code'=> 404, 'msg'=> 'Data Not update');
        }
	}
    function update_data_all($table, $data, $where){
        $sql = DB::table($table)->where($where)->update($data);
        if($sql){
            $result = array('code'=>200, 'msg'=>'update successful..');
        }else{
            $result = array('code'=>400, 'msg'=>'update error');
        }
        return $result;
    }
    function getLastId($table, $col, $where=""){
        $sql = DB::table($table)->select($col);
        if($where !=""){
            $sql->where($where);
        }
        return $sql->orderBy('id', 'Desc')->first();
    }
    function getClass($id){
        $sql = DB::table('tbl_class')
                ->select('tbl_class.*','tbl_branch.id')
                ->join('tbl_branch', '.tbl_branch.id', '=', 'tbl_class.id')
                ->where(array('tbl_intrested.interested_to' =>$id, 'tbl_intrested.is_active' => '2'))
                //->orwhere(array('tbl_intrested.interested_form' =>$interested_form,'tbl_intrested.is_active' => '2'))*/
                ->get();
            echo "<pre>"; print_r( $sql); exit;
        return $sql;
    }
    function getAllNotes($type, $where="", $like="", $limit="", $orderBy=""){
        $sql = DB::table('tbl_notes')
                ->select('tbl_notes.*','tbl_class.class','tbl_subject.subject')
                ->leftJoin('tbl_class', 'tbl_class.id', '=', 'tbl_notes.class_id')
                ->leftJoin('tbl_subject', 'tbl_subject.id', '=', 'tbl_notes.subject_id');
        if($where != ""){
            $sql->where($where);
        }
        if($like !=""){
            foreach ($like as $key=>$row){
                if($row !=""){
                    $sql->where($key, 'LIKE', '%'.$row.'%');
                }

            }

        }
        if($orderBy !=""){
            foreach ($orderBy as $key=>$row){
                $sql->orderBy($key, $row);
            }
        }
        if($type == 'first'){
            $result = $sql->first();
        }else if($type == "get"){
            if($limit !=""){
                $sql->limit($limit);
            }
            $result = $sql->get();
        }else if($type == 'paginate'){
            $result = $sql->paginate(20);
        }
        return $result;
    }
}
