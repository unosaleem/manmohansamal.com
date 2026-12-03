@extends('layout.admin_master')
@section('css') 
<style>
    .btn {padding: 10px 10px !important;border-radius: 0.75rem;font-weight: 500;font-size: 1rem;}
    .input-group-text {margin-bottom: 15px;}
</style>
@stop
@section('body') 

<!--**********************************
    Content body start
***********************************-->
<div class="content-body">
    <div class="container-fluid">
        @include('include/flash-msg')
        <div class="page-titles">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0)">Slider</a></li>
                <li class="breadcrumb-item active"><a href="javascript:void(0)">New Slider</a></li>
            </ol>
        </div>
        <!-- row -->
        <div class="row">
            <div class="col-xl-6 col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">New Slider</h4>
                    </div>
                    <div class="card-body">
                        <div class="basic-form custom_file_input">
                            <form action="{{url('admin/new-slider')}}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Upload</span>
                                    </div>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" name="slider_image">
                                        <label class="custom-file-label">Choose file</label>
                                    </div>
                                    <span style="color:green;">slider size 1920 width * 500px height max size=1mb</span>
                                </div>
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--**********************************
    Content body end
***********************************-->
@stop