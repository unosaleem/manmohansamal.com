@extends('layout.admin_master')
@section('css') 
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.css">
<style>
    .ml-auto, .mx-auto {margin-left: auto !important;position: absolute;right: 5px;z-index: 999;top: 5px;}
    .mb-xxl-4 {margin-bottom: 0px !important;}
</style>
@stop
@section('body') 
 <!--**********************************
            Content body start
***********************************-->
<div class="content-body">
    <div class="container-fluid">
        <div class="page-titles">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0)">Media Coverage</a></li>
                <li class="breadcrumb-item active"><a href="javascript:void(0)">All Media Coverage</a></li>
            </ol>
        </div>
        <div class="row">
            @if(count($media)!="")
                @foreach($media as $row)
                    <div class="col-lg-12 col-xl-6">
                        <div class="card">
                            <div class="dropdown ml-auto">
                                <a href="#" class="btn btn-primary light sharp" data-toggle="dropdown" aria-expanded="true"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="18px" viewBox="0 0 24 24" version="1.1"><g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><rect x="0" y="0" width="24" height="24"></rect><circle fill="#000000" cx="5" cy="12" r="2"></circle><circle fill="#000000" cx="12" cy="12" r="2"></circle><circle fill="#000000" cx="19" cy="12" r="2"></circle></g></svg></a>
                                <ul class="dropdown-menu dropdown-menu-right">
                                    <li class="dropdown-item"><i class="fa fa-edit text-primary mr-2"></i> Edit</li>
                                    <li class="dropdown-item"><a href="javascript:void(0)" class="changeStatus" data-id="{!! $row->id !!}" data-status="2"><i class="fa fa-remove text-primary mr-2"></i>Delete</a></li>
                                </ul>
                            </div>
                            <div class="card-body">
                                <div class="row m-b-30">
                                    <div class="col-md-5 col-xxl-12">
                                        <div class="new-arrival-product mb-4 mb-xxl-4 mb-md-0">
                                            <div class="new-arrivals-img-contnent">
                                                <iframe src="{{$row->youtube_url}}" width="100%" height="300px" frameborder="0"></iframe>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</div>
<!--**********************************
    Content body end
***********************************-->
@stop

@section('js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.js"></script>
    <script type="text/javascript">
        $(document).on("click", ".changeStatus", function(){
            var id= $(this).data("id"), status = $(this).data("status");
            $.confirm({
                title: 'Confirm!',
                content: 'Are you sure do you want ?',
                buttons: {
                    Confirm: {
                        btnClass: 'btn-blue done',
                        action: function(){
                            $.post("{!! url('admin/update-status') !!}", {'where[id]': id, 'input[is_active]': status, 'tab': "journey", '_token': "{!! csrf_token() !!}"}, function(html){
                                var obj = $.parseJSON(html);
                                if(obj.code == 200){
                                    $.alert(obj.msg);
                                    setInterval(function(){ location.reload(); }, 3000);
                                }else{
                                    $.alert(obj.msg);
                                }
                            });

                        }
                    },
                    Cancel: {
                        btnClass: 'btn-red',
                        action: function(){
                            $.alert("You click cancel.");
                        }
                    },
                }
            });
        });
    </script>
    @stop