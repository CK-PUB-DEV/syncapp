@extends('pages.monitoring.layouts.app')


@section('headerscript')
      <link rel="stylesheet" href="{{ asset('plugins/select2/css/select2.min.css') }}">
      <link rel="stylesheet" href="{{ asset('plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
      <link rel="stylesheet" href="{{ asset('plugins/datatables-bs4/css/dataTables.bootstrap4.css') }}">
      <link rel="stylesheet" href="{{ asset('plugins/datatables-fixedcolumns/css/fixedColumns.bootstrap4.css') }}">
      <link rel="stylesheet" href="{{asset('plugins/toastr/toastr.min.css')}}">
      <style>
            div.dataTables_wrapper div.dataTables_filter input {
                  width: 70%;
            }
      </style>
@endsection

@section('content')

      @php
            $syncsetuplist = DB::table('setup')
                              ->where('deleted',0)
                              ->take(1)
                              ->get();
      @endphp
    
      
      <div class="modal fade" id="table_info_modal" style="display: none;" aria-hidden="true">
            <div class="modal-dialog modal-sm">
                  <div class="modal-content">
                        <div class="modal-header pb-2 pt-2 border-0">
                              <h4 class="modal-title" style="font-size: 1.1rem !important">Curriculum Form</h4>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">×</span></button>
                        </div>
                        <div class="modal-body pt-0">
                              <div class="row">
                                    <div class="col-md-12 form-group">
                                          <label for="">Interval</label>
                                          <input class="form-control form-control-sm" id="input_interval" oninput="this.value=this.value.replace(/[^0-9]/g,'');">
                                    </div>
                              </div>
                              <div class="row">
                                    <div class="col-md-12 form-group">
                                          <label for="">Synchcronization Date</label>
                                          <input class="form-control form-control-sm" id="input_date" type="date" format="yyyy-mm-dd">
                                    </div>
                              </div>
                              {{-- <div class="row">
                                    <div class="col-md-12 form-group">
                                          <label for="">Synchcronization Date</label>
                                          <input class="form-control form-control-sm" id="input_date" type="time">
                                    </div>
                              </div> --}}
                              <div class="row">
                                    <div class="col-md-12">
                                          <button class="btn btn-sm btn-primary" id="table_info_modal_button">Update</button>
                                    </div>
                              </div>
                        </div>
                  </div>
            </div>
      </div>   

      <div class="container-fluid">
            <div class="row">
                  <div class="col-md-8">
                        <div class="card">
                              <div class="card-header border-0">
                                    <h3 class="card-title"><b>Tables</b></h3>
                              </div>
                              <div class="card-body">
                                    <div class="row">
                                          <div class="col-md-12" style="font-size:.75rem !important">
                                                <table class="table table-sm table-bordered" id="tables" width="100%">
                                                      <thead>
                                                            <tr>
                                                                  <th width="5%"></th>
                                                                  <th width="30%">Table Name</th>
                                                                  <th width="5%" class="p-0 text-center align-middle">Int.</th>
                                                                  <th width="25%" class="p-0 text-center align-middle">Date</th>
                                                                  <th width="10%" class="p-0 text-center align-middle">Create</th>
                                                                  <th width="10%" class="p-0 text-center align-middle">Update</th>
                                                                  <th width="10%" class="p-0 text-center align-middle">Delete</th>
                                                                  <th width="5%"></th>
                                                            </tr>
                                                      </thead>
                                                </table>
                                          </div>
                                    </div>
                              </div>
                        </div>
                  </div>
                  <div class="col-md-4">
                        <div class="card">
                              <div class="card-header border-0">
                                    <h3 class="card-title"><b>Local Tables</b></h3>
                              </div>
                              <div class="card-body">
                                    <div class="row">
                                          <div class="col-md-12">
                                                <table class="table table-sm" id="local_tables" width="100%">
                                                      <thead>
                                                            <tr>
                                                                  <th width="90%">Table Name</th>
                                                                  <th width="10%"></th>
                                                            </tr>
                                                      </thead>
                                                </table>
                                          </div>
                                    </div>
                              </div>
                        </div>
                        {{-- <div class="card">
                              <div class="card-header">
                                    <div class="row">
                                          <div class="col-md-12">
                                                <h3 class="card-title"><b>Table Different</b></h3>
                                          </div>
                                    </div>
                              </div>
                              <div class="card-body">
                                    <div class="row">
                                          <div class="col-md-12">
                                                <table class="table table-striped table-bordered table-head-fixed nowrap display table-sm p-0" id="local_tables_diff" width="100%">
                                                      <thead>
                                                            <tr>
                                                                  <th width="60%">Table Name</th>
                                                                  <th width="20%">Local</th>
                                                                  <th width="20%">Cloud</th>
                                                            </tr>
                                                      </thead>
                                                      <tbody >
                                                            
                                                      </tbody>
                                                </table>
                                          </div>
                                    </div>
                              </div>
                        </div> --}}
                  </div>
            </div>
      </div>
@endsection


@section('footerjavascript')

      <script src="{{asset('plugins/select2/js/select2.full.min.js') }}"></script>
	<script src="{{asset('plugins/datatables/jquery.dataTables.js') }}"></script>
	<script src="{{asset('plugins/datatables-bs4/js/dataTables.bootstrap4.js') }}"></script>
	<script src="{{asset('plugins/datatables-fixedcolumns/js/dataTables.fixedColumns.js') }}"></script>
      <script src="{{asset('plugins/toastr/toastr.min.js')}}"></script>

      <script>
            
            var table_all = []
            

      </script>



      <script>
            $(document).ready(function(){
                  
                  var all_local_table = []
                  var selected_local_table 
                  var status
                  var table_diff = []

                  const Toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 2000,
                  })

                  toastr.options = {
                        "timeOut": "1000",
                  }

                  var syncsetup_all = @json($syncsetuplist);

                  get_local_table()
                  get_table()
                 
                  $(document).on('click','.update_info',function(){
                        selected_local_table = $(this).attr('data-id')
                        var temp_info = table_all.filter(x=>x.id == selected_local_table)
                        $('#input_interval').val(temp_info[0].timeinterval)
                        $('#input_date').val(temp_info[0].syncdate_format2)
                        $('#table_info_modal').modal();
                  })

                  $(document).on('click','#table_info_modal_button',function(){
                        $.ajax({
                              type:'GET',
                              url: '/sync/setup/info/local/update',
                              data:{
                                    id:selected_local_table,
                                    timeinterval:$('#input_interval').val(),
                                    syncdate:$('#input_date').val()
                              },
                              success:function(data) {
                                    if(data[0].status == 1){
                                          toastr.success(data[0].message)
                                          get_table()
                                    }else{
                                          toastr.error(data[0].message)
                                    }
                              }
                        })
                  })

                  $(document).on('click','.add',function(){
                        selected_local_table = $(this).attr('data-id')
                        table_create()
                  })
                  
                  $(document).on('click','.delete',function(){
                        selected_local_table = $(this).attr('data-id')
                        table_remove()
                  })

                  $(document).on('click','.update_active',function(){
                        selected_local_table = $(this).attr('data-id')
                        status = $(this).attr('data-status')
                        table_update_active()
                  })

                  $(document).on('click','.update_create',function(){
                        selected_local_table = $(this).attr('data-id')
                        status = $(this).attr('data-status')
                        table_update_create()
                  })

                  $(document).on('click','.update_update',function(){
                        selected_local_table = $(this).attr('data-id')
                        status = $(this).attr('data-status')
                        table_update_update()
                  })


                  $(document).on('click','.update_delete',function(){
                        selected_local_table = $(this).attr('data-id')
                        status = $(this).attr('data-status')
                        table_update_delete()
                  })


                  function get_table(){
                        $.ajax({
                              type:'GET',
                              url: '/sync/tablelocal/list',
                              success:function(data) {
                                    table_all = data
                                    table_diff = data
                                    $.each(table_diff,function(a,b){b.status = true})
                                    loaddatatable()
                              }
                        })
                  }

                  function table_create(){
                        $.ajax({
                              type:'GET',
                              url: '/sync/tablelocal/create',
                              data:{
                                    tablename:selected_local_table
                              },
                              success:function(data) {
                                    if(data[0].status == 1){
                                          toastr.success(data[0].message)
                                          all_local_table = all_local_table.filter(x=>x.tablename != selected_local_table)
                                         
                                          table_all.push({
                                                            'active': 1,
                                                            'create': 0,
                                                            'delete': 0,
                                                            'deleted': 0,
                                                            'id': data[0].id,
                                                            'tablename': selected_local_table,
                                                            'timeinterval': data[0].timeinterval,
                                                            'syncdate': data[0].syncdate,
                                                            'syncdate_format1': data[0].syncdate_format1,
                                                            'syncdate_format2': data[0].syncdate_format2,
                                                            'update': 0,
                                                            'status':true
                                                      })
                                          loaddatatable()
                                          localtable_loaddatatable()
						}else{
                                          toastr.success(data[0].error)
						}
                              }
                        })
                  }

                  function table_remove(){
                        $.ajax({
                              type:'GET',
                              url: '/sync/tablelocal/remove',
                              data:{
                                    tableid:selected_local_table
                              },
                              success:function(data) {
                                    if(data[0].status == 1){
                                          toastr.success(data[0].message)
                                          var temp_tablename = table_all.filter(x=>x.id == selected_local_table)
                                          table_all = table_all.filter(x=>x.id != selected_local_table)
                                          all_local_table.push({tablename:temp_tablename[0].tablename})
                                          loaddatatable()
                                          localtable_loaddatatable()
						}else{
                                          toastr.error(data[0].message)
						}
                              }
                        })
                  }


                  //update active
                  function table_update_active(){
                        if(status == 0){
                              status = 1
                        }else{
                              status = 0
                        }
                        $.ajax({
                              type:'GET',
                              url: '/sync/tablelocal/update/active',
                              data:{
                                    tableid:selected_local_table,
                                    status:status
                              },
                              success:function(data) {
                                    if(data[0].status == 1){
                                          toastr.success(data[0].message)
                                          var table_index = table_all.findIndex(x => x.id == selected_local_table)
                                          table_all[table_index].active = status
                                          loaddatatable()
						}else{
                                          toastr.error(data[0].message)
						}
                              }
                        })
                  }

                  //update create
                  function table_update_create(){
                        if(status == 0){
                              status = 1
                        }else{
                              status = 0
                        }
                        $.ajax({
                              type:'GET',
                              url: '/sync/tablelocal/update/create',
                              data:{
                                    tableid:selected_local_table,
                                    status:status
                              },
                              success:function(data) {
                                    if(data[0].status == 1){
                                          toastr.success(data[0].message)
                                          var table_index = table_all.findIndex(x => x.id == selected_local_table)
                                          table_all[table_index].create = status
                                          loaddatatable()
						}else{
                                          toastr.error(data[0].message)
						}
                              }
                        })
                  }

                  //update update
                  function table_update_update(){
                        if(status == 0){
                              status = 1
                        }else{
                              status = 0
                        }
                        $.ajax({
                              type:'GET',
                              url: '/sync/tablelocal/update/update',
                              data:{
                                    tableid:selected_local_table,
                                    status:status
                              },
                              success:function(data) {
                                    if(data[0].status == 1){
                                          toastr.success(data[0].message)
                                          var table_index = table_all.findIndex(x => x.id == selected_local_table)
                                          table_all[table_index].update = status
                                          loaddatatable()
						}else{
                                          toastr.error(data[0].message)
						}
                              }
                        })
                  }

                  //update delete
                  function table_update_delete(){
                        if(status == 0){
                              status = 1
                        }else{
                              status = 0
                        }
                        $.ajax({
                              type:'GET',
                              url: '/sync/tablelocal/update/delete',
                              data:{
                                    tableid:selected_local_table,
                                    status:status
                              },
                              success:function(data) {
                                    if(data[0].status == 1){
                                          toastr.success(data[0].message)
                                          var table_index = table_all.findIndex(x => x.id == selected_local_table)
                                          table_all[table_index].delete = status
                                          loaddatatable()
						}else{
                                          toastr.error(data[0].message)
						}
                              }
                        })
                  }

                  function get_local_table(){
                        all_local_table = []
                        $.ajax({
                              type:'GET',
                              url: syncsetup_all[0].localurl+'/monitoring/tables',
                              success:function(data) {
                                    var temp_local_table = data
                                    $.each(temp_local_table,function(a,b){
                                          var count = table_all.filter(x=>x.tablename == b).length
                                          if(count == 0){
                                                all_local_table.push({
                                                      'tablename':b
                                                })
                                          }
                                    })
                                   
                                    localtable_loaddatatable()
                              }
                        })
                  }
                  

                  function loaddatatable(){
                        $("#tables").DataTable({
                                    destroy: true,
                                    data:table_all,
                                    order: [[ 1, "asc" ]],
                                    pageLength: 50,
                                    autoWidth: false,
                                    columns: [
                                          { "data": "active" },
                                          { "data": "tablename" },
                                          { "data": "timeinterval" },
                                          { "data": "syncdate_format1" },
                                          { "data": "create" },
                                          { "data": "update" },
                                          { "data": "delete" },
                                          { "data": null }
                                    ],
                                    columnDefs: [
                                                {
                                                      'targets': 0,
                                                      'orderable': false, 
                                                      'createdCell':  function (td, cellData, rowData, row, col) {
                                                            $(td).addClass('text-center')

                                                            if(rowData.active == 1){
                                                                  var buttons = '<a href="javascript:void(0)" class="update_active" data-id="'+rowData.id+'" data-status="1"><i class="fas fa-check-circle text-success"></i></a>';
                                                            }
                                                            else{
                                                                  var buttons = '<a href="javascript:void(0)" class="update_active" data-id="'+rowData.id+'" data-status="0"><i class="fas fa-times-circle text-danger"></i></a>';
                                                            }

                                                            $(td)[0].innerHTML =  buttons
                                                           
                                                      }
                                                },
                                                {
                                                      'targets': 1,
                                                      'orderable': false, 
                                                      'createdCell':  function (td, cellData, rowData, row, col) {
                                                            var buttons = '<a href="javascript:void(0)" class="update_info" data-id="'+rowData.id+'">'+rowData.tablename+'</a>';
                                                            $(td)[0].innerHTML =  buttons
                                                           
                                                      }
                                                },
                                                {
                                                      'targets': 2,
                                                      'orderable': false, 
                                                      'createdCell':  function (td, cellData, rowData, row, col) {
                                                            $(td).addClass('text-center')
                                                      }
                                                },
                                                {
                                                      'targets': 3,
                                                      'orderable': false, 
                                                      'createdCell':  function (td, cellData, rowData, row, col) {
                                                            $(td).addClass('text-center')
                                                      }
                                                },
                                                {
                                                      'targets': 4,
                                                      'orderable': false, 
                                                      'createdCell':  function (td, cellData, rowData, row, col) {
                                                            $(td).addClass('text-center')

                                                            if(rowData.create == 1){
                                                                  var buttons = '<a href="javascript:void(0)" class="update_create" data-id="'+rowData.id+'" data-status="1"><i class="fas fa-check-circle"></i></a>';
                                                            }
                                                            else{
                                                                  var buttons = '<a href="javascript:void(0)" class="update_create" data-id="'+rowData.id+'" data-status="0"><i class="fas fa-times-circle text-danger"></i></a>';
                                                            }

                                                            $(td)[0].innerHTML =  buttons
                                                           
                                                      }
                                                },
                                                {
                                                      'targets': 5,
                                                      'orderable': false, 
                                                      'createdCell':  function (td, cellData, rowData, row, col) {
                                                            $(td).addClass('text-center')

                                                            if(rowData.update == 1){
                                                                  var buttons = '<a href="javascript:void(0)" class="update_update" data-id="'+rowData.id+'" data-status="1"><i class="fas fa-check-circle"></i></a>';
                                                            }
                                                            else{
                                                                  var buttons = '<a href="javascript:void(0)" class="update_update" data-id="'+rowData.id+'" data-status="0"><i class="fas fa-times-circle text-danger"></i></a>';
                                                            }

                                                            $(td)[0].innerHTML =  buttons
                                                           
                                                      }
                                                },
                                                {
                                                      'targets': 6,
                                                      'orderable': false, 
                                                      'createdCell':  function (td, cellData, rowData, row, col) {
                                                            $(td).addClass('text-center')

                                                            if(rowData.delete == 1){
                                                                  var buttons = '<a href="javascript:void(0)" class="update_delete" data-id="'+rowData.id+'" data-status="1"><i class="fas fa-check-circle"></i></a>';
                                                            }
                                                            else{
                                                                  var buttons = '<a href="javascript:void(0)" class="update_delete" data-id="'+rowData.id+'" data-status="0"><i class="fas fa-times-circle text-danger"></i></a>';
                                                            }

                                                            $(td)[0].innerHTML =  buttons
                                                           
                                                      }
                                                },
                                                {
                                                      'targets': 7,
                                                      'orderable': false, 
                                                      'createdCell':  function (td, cellData, rowData, row, col) {
                                                            var buttons = '<a href="javascript:void(0)" class="delete" data-id="'+rowData.id+'"><i class="far fa-trash-alt text-danger"></i></a>';
                                                            $(td)[0].innerHTML =  buttons
                                                            $(td).addClass('text-center')
                                                      }
                                                },
                                          ]
                              })
                  }

                  function localtable_loaddatatable(){

                        $("#local_tables").DataTable({
                              destroy: true,
                              data:all_local_table,
                              "scrollCollapse": true,
                              "scrollY": "200px",
                              "paging": false,
                              "order": [[ 0, "asc" ]],
                              "showNEntries" : false,
                              "columns": [
                                    { "data": "tablename" },
                                    { "data": null },
                              ],
                              columnDefs: [
                                                {
                                                      'targets': 1,
                                                      'orderable': true, 
                                                      'createdCell':  function (td, cellData, rowData, row, col) {
                                                            var buttons = '<a href="javascript:void(0)" class="add pr-4" data-id="'+rowData.tablename+'"><i class="fas fa-plus-square"></i></a>';
                                                            $(td)[0].innerHTML =  buttons
                                                            $(td).addClass('text-center')
                                                      }
                                                },
                                          ]
                        })

                  }


                  

            })
      </script>

@endsection
