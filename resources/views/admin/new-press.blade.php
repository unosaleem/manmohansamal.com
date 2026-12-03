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
                <li class="breadcrumb-item"><a href="javascript:void(0)">In Press</a></li>
                <li class="breadcrumb-item active"><a href="javascript:void(0)">New Press</a></li>
            </ol>
        </div>
        <!-- row -->
        <div class="row">
            <div class="col-xl-12 col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">New Press</h4>
                    </div>
                    <div class="card-body">
                        <div class="basic-form custom_file_input">
                            <form action="{{url('admin/new-press')}}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="where[id]" value="">
                                <div class="row">
                                    <div class="form-group col-md-6" id="upload-div">
                                        <label>Title<span style="color:red">*</span></label>
                                        <input type="text" class="form-control"  name="input[title]"/>
                                    </div>
                                    <div class="form-group col-md-6" id="upload-div">
                                        <label>Link<span style="color:red">*</span></label>
                                        <input type="text" class="form-control"  name="input[link]"/>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Media Type</label>
                                        <select name="input[media_type]" id="type" class="form-control">
                                            <option value="youtube">Youtube Url</option>
                                            <option value="video">upload Video</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-6" id="upload-div">
                                        <label>YouTube Url <span style="color:red">*</span></label>
                                        <input type="text" class="form-control"  name="input[youtube_url]"/>
                                    </div>
                                    <div class="form-group col-md-6" id="upload-url" style="display:none">
                                        <label>Upload Video <span style="color:red">*</span></label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Upload</span>
                                            </div>
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" name="video">
                                                <label class="custom-file-label">Choose file</label>
                                            </div>
                                            <span style="color:green;">Journey size 500 width * 550px height max size=1mb</span>
                                        </div>
                                    </div>
                                    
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
@section('js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.js" integrity="sha512-zP5W8791v1A6FToy+viyoyUUyjCzx+4K8XZCKzW28AnCoepPNIXecxh9mvGuy3Rt78OzEsU+VCvcObwAMvBAww==" crossorigin="anonymous" referrerpolicy="no-referrer"></script> 
<script>
    $(document).on("change", "select[name='input[media_type]']", function(){
        var mediaType = $(this).val();
        if(mediaType == "video"){
            $("#upload-div").css("display", "none");
            $("#upload-url").css("display", "block");
        }else if(mediaType == "youtube"){
            $("#upload-div").css("display", "block");
            $("#upload-url").css("display", "none");
        }
    });
</script>
@stop