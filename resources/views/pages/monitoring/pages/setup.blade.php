@extends('pages.monitoring.layouts.app')


@section('headerscript')
      <link rel="stylesheet" href="{{ asset('plugins/select2/css/select2.min.css') }}">
      <link rel="stylesheet" href="{{ asset('plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
      <link rel="stylesheet" href="{{ asset('plugins/datatables-bs4/css/dataTables.bootstrap4.css') }}">
      <link rel="stylesheet" href="{{ asset('plugins/datatables-fixedcolumns/css/fixedColumns.bootstrap4.css') }}">
@endsection

@section('content')
    
      <div class="container-fluid">
            <div class="row">
                  <div class="col-md-6">
                        <div class="card">
                              <div class="card-body">
                                    <div class="row form-group">
                                          <div class="col-md-12">
                                                <label for="">Cloud URL</label>
                                                <input class="form-control" id="input_cloudurl">
                                          </div>
                                    </div>
                                    <div class="row form-group">
                                          <div class="col-md-12">
                                                <label for="">Local URL</label>
                                                <input class="form-control" id="input_localurl">
                                          </div>
                                    </div>
                                    <div class="row form-group">
                                          <div class="col-md-12">
                                                <label for="">Time Interval (Minutes)</label>
                                                <input class="form-control" id="input_timeinterval">
                                          </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                          <div class="col-md-6 form-group">
                                                <label for="">Date</label>
                                                <input type="date" id="input_date" class="form-control form-control-sm" >
                                          </div>
                                          <div class="col-md-6 form-group">
                                                <label for="">Time</label>
                                                <input type="time" id="input_time" class="form-control form-control-sm">
                                          </div>
                                    </div>
                                    <div class="row">
                                          <div class="col-md-12">
                                                <div class="custom-control custom-checkbox">
                                                      <input class="custom-control-input" type="checkbox" id="input_issyncdate">
                                                      <label for="input_issyncdate" class="custom-control-label">Set as last sync date</label>
                                                </div>
                                          </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                          <div class="col-md-4">
                                                <button class="btn btn-primary btn-sm" id="syncsetup_button"></button>
                                          </div>
                                    </div>
                                    
                              </div>
                        </div>
                  </div>
            </div>
      </div>
@endsection


@section('footerjavascript')

      <script src="{{asset('plugins/select2/js/select2.full.min.js') }}"></script>
	<script src="{{asset('plugins/datatables/jquery.dataTables.js') }}"></script>
	<script src="{{asset('plugins/datatables-bs4/js/dataTables.bootstrap4.js') }}"></script>
	<script src="{{asset('plugins/datatables-fixedcolumns/js/dataTables.fixedColumns.js') }}"></script>



      <script>
            $(document).ready(function(){

                  get_setup()
                  var syncsetup_all = []
                  var process = 'create'
           

                

                  $(document).on('click','#syncsetup_button',function(){
                        if(process == 'create'){
                              sycsetup_create()
                        }else if(process == 'update'){
                              sycsetup_update()
                        }
                  })
                  
                  function get_setup(){
                        $.ajax({
                              type:'GET',
                              url: '/sync/setup/list',
                              success:function(data) {
                                    syncsetup_all = data
                                    if(data.length == 0){
                                          $('#syncsetup_button').text('Create')
                                          process = 'create'
                                    }
                                    else{
                                          $('#syncsetup_button').text('Update')
                                          $('#input_cloudurl').val(data[0].cloudurl)
                                          $('#input_localurl').val(data[0].localurl)
                                          $('#input_timeinterval').val(data[0].timeinterval)
                                          $('#input_time').val(data[0].time)
                                          $('#input_date').val(data[0].date)

                                         data[0].issyncdate  == 1 ? $('#input_issyncdate').prop('checked',true):$('#input_issyncdate').prop('checked',false)
                                          

                                          process = 'update'
                                    }
                              }
                        })
                  }

                  function sycsetup_create(){

                        var syncdate = $('#input_date').val() +' '+$('#input_time').val()
                        var issyncdate = $('#input_issyncdate').prop('checked') ? 1 : 0

                        $.ajax({
                              type:'GET',
                              url: '/sync/setup/create',
                              data:{
                                    cloudurl:$('#input_cloudurl').val(),
                                    localurl:$('#input_localurl').val(),
                                    timeinterval:$('#input_timeinterval').val(),
                                    syncdate:syncdate,
                                    issyncdate:issyncdate
                              },
                              success:function(data) {
                                    if(data[0].status == 1){
							Swal.fire({
								type: 'success',
								title: data[0].message,
							});
						}else{
							Swal.fire({
								type: 'error',
								title: data[0].message,
							});
						}
                              }
                        })
                  }

                  function sycsetup_update(){

                        var syncdate = $('#input_date').val() +' '+$('#input_time').val()
                        var issyncdate = $('#input_issyncdate').prop('checked') ? 1 : 0


                        $.ajax({
                              type:'GET',
                              url: '/sync/setup/update',
                              data:{
                                    syncsetupid:syncsetup_all[0].id,
                                    cloudurl:$('#input_cloudurl').val(),
                                    localurl:$('#input_localurl').val(),
                                    timeinterval:$('#input_timeinterval').val(),
                                    syncdate:syncdate,
                                    issyncdate:issyncdate
                              },
                              success:function(data) {
                                    if(data[0].status == 1){
							Swal.fire({
								type: 'success',
								title: data[0].message,
							});
						}else{
							Swal.fire({
								type: 'error',
								title: data[0].message,
							});
						}
                              }
                        })
                  }

                  function sycsetup_delete(){
                        $.ajax({
                              type:'GET',
                              url: '/sync/setup/delete',
                              data:{
                                    syncsetupid:syncsetup_all[0].id
                              },
                              success:function(data) {
                                    if(data[0].status == 1){
							Swal.fire({
								type: 'success',
								title: data[0].message,
							});
						}else{
							Swal.fire({
								type: 'error',
								title: data[0].message,
							});
						}
                              }
                        })
                  }
                  
                  

              
		

            })
      </script>

@endsection
