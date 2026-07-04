@extends('pages.monitoring.layouts.app')


@section('headerscript')
      <link rel="stylesheet" href="{{ asset('plugins/select2/css/select2.min.css') }}">
      <link rel="stylesheet" href="{{ asset('plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
      <link rel="stylesheet" href="{{ asset('plugins/datatables-bs4/css/dataTables.bootstrap4.css') }}">
      <link rel="stylesheet" href="{{ asset('plugins/datatables-fixedcolumns/css/fixedColumns.bootstrap4.css') }}">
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
      <div class="container-fluid">
            <div class="row">
                  <div class="col-md-7">
                        <div class="row">
                              <div class="col-md-12">
                                    <div class="card">
                                          <div class="card-header">
                                                <div class="row">
                                                      <h3 class="card-title"><b>Synching Local <span style="font-size:.7rem !important">({{$syncsetuplist[0]->localurl}})</span> To Cloud <span style="font-size:.7rem !important">({{$syncsetuplist[0]->cloudurl}})</span></b></h3>
                                                </div>
                                          </div>
                                          <div class="card-body">
                                                <div class="row">
                                                      <div class="col-md-12">
                                                            <table class="table table-striped table-bordered table-head-fixed nowrap display table-sm p-0" id="local_tables" width="100%">
                                                                  <thead>
                                                                        <tr>
                                                                              <th width="40%">Table Name</th>
                                                                              <th width="20%" class="text-center">Created</th>
                                                                              <th width="20%" class="text-center">Updated</th>
                                                                              <th width="20%" class="text-center">Deleted</th>
                                                                        </tr>
                                                                  </thead>
                                                                  <tbody >
                                                                        
                                                                  </tbody>
                                                            </table>
                                                      </div>
                                                </div>
                                          </div>
                                    </div>
                              </div>
                        </div>
                        <div class="row">
                              <div class="col-md-12">
                                    <div class="card">
                                          <div class="card-header">
                                                <div class="row">
                                                      <h3 class="card-title"><b>Synching Cloud <span style="font-size:.7rem !important">({{$syncsetuplist[0]->cloudurl}})</span> To Local <span style="font-size:.7rem !important">({{$syncsetuplist[0]->localurl}})</span></b></h3>
                                                </div>
                                          </div>
                                          <div class="card-body">
                                                <div class="row">
                                                      <div class="col-md-12">
                                                            <table class="table table-striped table-bordered table-head-fixed nowrap display table-sm p-0" id="cloud_tables" width="100%">
                                                                  <thead>
                                                                        <tr>
                                                                              <th width="40%">Table Name</th>
                                                                              <th width="20%" class="text-center">Created</th>
                                                                              <th width="20%" class="text-center">Updated</th>
                                                                              <th width="20%" class="text-center">Deleted</th>
                                                                        </tr>
                                                                  </thead>
                                                                  <tbody >
                                                                        
                                                                  </tbody>
                                                            </table>
                                                      </div>
                                                </div>
                                          </div>
                                    </div>
                              </div>
                        </div>
                  </div>
                  <div class="col-md-5">
                        <div class="row">
                              <div class="col-md-12">
                                    <div class="card">
                                          <div class="card-header">
                                                <div class="row">
                                                      <div class="col-md-12">
                                                            <h3 class="card-title"><b>Table Different</b></h3>
                                                      </div>
                                                </div>
                                          </div>
                                          <div class="card-body">
                                                <div class="row">
                                                      <div class="col-md-6">
                                                            <h3 class="card-title">Status: <span id="process_status" class="badge badge-warning"></span></h3>
                                                      </div>
                                                      <div class="col-md-6">
                                                            <h3 class="card-title">Proccess Time: <span id="process_duration" class="badge badge-primary"></span></h3>
                                                      </div>
                                                </div>
                                                <div class="row mt-2">
                                                      <div class="col-md-12">
                                                            <h3 class="card-title">Reload date time: <span id="last_updated"></span></h3>
                                                      </div>
                                                </div>
                                                <hr>
                                                <div class="row mt-4">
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
                                    </div>
                              </div>
                              <div class="col-md-12">
                                    <div class="card">
                                          <div class="card-header">
                                                <div class="row">
                                                      <div class="col-md-12">
                                                            <h3 class="card-title"><b>Update Logs</b></h3>
                                                      </div>
                                                </div>
                                          </div>
                                          <div class="card-body p-0">
                                                <table class="table table-sm">
                                                      <tr>
                                                            <th>Local</th>
                                                            <th>Cloud</th>
                                                      </tr>
                                                      <tr>
                                                            <td id="update_logs_local">Waiting...</td>
                                                            <td id="update_logs_cloud">Waiting...</td>
                                                      </tr>
                                                </table>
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
                  var table_all = []
                  var local_table_all = []
                  var local_tables_forsync = []
                  var all_create_table = []
                  var syncsetup_all = []
                  var deleted_data = []
                  var process_time = 0;
                  var process_complete = false;
                  var time_sync = null
                  var with_error_update = false

                  setInterval(function() {
                        if(!process_complete){
                              process_time += 1;
                              var minutes = Math.floor(process_time / 60) % 60 
                              var seconds = process_time % 60 

                              var temp_time = ''

                              temp_time += minutes != 0 ? minutes + ' m : ' : ''
                              temp_time += seconds != 0 ? seconds + ' s' : ''

                              $('#process_duration').text(temp_time)
                        }
                  }, 1000)

                  get_table()

                  var interval_time = 0;

                  function set_interval(){
                        setInterval(function(){
                              get_table()
                        }, 60000 * interval_time); 
                  }

                  function get_table(){
                        process_time = 0
                        process_complete = false;
                        $.ajax({
                              type:'GET',
                              url: '/sync/tablelocal/list',
                              success:function(data) {
                                    local_table_all = data
                                    local_tables_forsync = data
                                    get_setup()
                                    loaddatatable()
                                   
                              },error:function(){
                                    get_table()
                              }
                        })
                  }

                  function last_date_sync_local(){
                        $.ajax({
                              type:'GET',
                              url: syncsetup_all[0].localurl+'/monitoring/get/lastdatesync',
                              success:function(data) {
                                    time_sync = data[0].lastsynct5format1
                              }
                        })
                  }

                  //get setup start
                  function get_setup(){
                        $.ajax({
                              type:'GET',
                              url: '/sync/setup/list',
                              success:function(data) {
                                    syncsetup_all = data
                                    if(interval_time == 0){
                                          interval_time = syncsetup_all[0].timeinterval
                                          set_interval()
                                    }
                                    if(syncsetup_all[0].issyncdate == 1){
                                          time_sync = data[0].syncdate
                                    }else{
                                          last_date_sync_local()
                                    }
                                    proccess_local_sync()
                              }
                        })
                  }
                  //get setup end

                  function get_lastindex(tabledata){
                        $.ajax({
                              type:'GET',
                              url: syncsetup_all[0].cloudurl+'/monitoring/tablecount',
                              data:{
                                    tablename: tabledata.tablename
                              },
                              success:function(data) {
                                    lastindex = data[0].lastindex
                                    update_local_table_display(tabledata,lastindex)
                              },
                              error:function() {
                                    local_tables_forsync = local_tables_forsync.filter(x=>x.tablename != tabledata.tablename)
                                    get_updated(tabledata)
                              }
                        })
                  }

                  function update_local_table_display(tabledata,lastindex){
                        $.ajax({
                              type:'GET',
                              url: syncsetup_all[0].localurl+'/monitoring/table/data',
                              data:{
                                    tablename: tabledata.tablename,
                                    tableindex:lastindex
                              },
                              success:function(data) {
                                    if(data.length > 0){
                                          $('td[data-tablename="'+tabledata.tablename+'"]')[0].innerHTML = '<span class="create_process" data-tablename="'+tabledata.tablename+'" data-type="localtocloud">0</span> / '+ data.length
                                          all_create_table = data
                                          process_count = 0
                                          process_create(tabledata)
                                    }else{
                                          $('td[data-tablename="'+tabledata.tablename+'"]')[0].innerHTML = '<span class="create_process" data-tablename="'+tabledata.tablename+'" data-type="localtocloud">0</span> / '+ data.length
                                          get_updated(tabledata)
                                    }
                              },
                              error:function(){
                                    $('td[data-tablename="'+tabledata.tablename+'"]')[0].innerHTML = 'Error!'
                                    get_updated(tabledata)
                              }
                        })
                  }

                  var process_count = 0;

                  function proccess_local_sync(){
                        if(local_tables_forsync.length == 0){
                              syncomplete()
                              return false
                        }
                        var tabledata = local_tables_forsync[0]
                        if( tabledata.active == 1 &&  tabledata.create == 1){
                              get_lastindex(tabledata)
                        }else{
                              get_updated(tabledata)
                        }
                  }

                  function process_create(tabledata){
                        if(all_create_table.length == 0){
                              get_updated(tabledata)
                              return false;
                        }
                        var b = all_create_table[0]
                        $.ajax({
                              type:'GET',
                              url: syncsetup_all[0].cloudurl+'/synchornization/insert',
                              data:{
                                    tablename: tabledata.tablename,
                                    data:b
                              },
                              success:function(data) {
                                    process_count += 1
                                    $('.create_process[data-type="localtocloud"][data-tablename="'+tabledata.tablename+'"]').text(process_count)
                                    var temp_diff_count = $('.tablediff_cloud[data-tablename="'+tabledata.tablename+'"]').text()
                                    $('.tablediff_cloud[data-tablename="'+tabledata.tablename+'"]').text(parseInt(temp_diff_count) + 1)
                                    all_create_table = all_create_table.filter(x=>x.id != b.id)
                                    process_create(tabledata)
                              },
                              error:function(){
                                    $('.tablediff_cloud[data-tablename="'+tabledata.tablename+'"]').text(parseInt(temp_diff_count) + 1)
                                    all_create_table = all_create_table.filter(x=>x.id != b.id)
                                    process_create(tabledata)
                              }
                        })
                          
                  }

                  function get_updated(tabledata){
                       
                        if(tabledata.update == 1){
                              $.ajax({
                                    type:'GET',
                                    url: syncsetup_all[0].localurl+'/monitoring/table/data/updated',
                                    data:{
                                          tablename: tabledata.tablename,
                                          date:time_sync
                                    },
                                    success:function(data) {
                                          updated_data = data
                                          console.log(updated_data)
                                          $('td[data-type="localtocloud"][data-tablename="'+tabledata.tablename+'"][data-process="updated"]')[0].innerHTML = '<span data-tablename="'+tabledata.tablename+'" data-process="updated" data-type="localtocloud">0</span> / ' +data.length
                                          process_update(tabledata)
                                    },
                                    error:function(xhr){
                                          $('td[data-type="localtocloud"][data-tablename="'+tabledata.tablename+'"][data-process="updated"]')[0].innerHTML = "Error!"
                                    }
                              })
                        }else{
                              get_deleted(tabledata)
                        }
                  }

                  function process_update(tabledata){
                        if (updated_data.length == 0){
                              get_deleted(tabledata)
                              return false
                        }
                        var b = updated_data[0]
                        $.ajax({
                              type:'GET',
                              url: syncsetup_all[0].cloudurl+'/synchornization/update',
                              data:{
                                    tablename: tabledata.tablename,
                                    data:b
                              },
                              success:function(data) {
                                    var temp_number = $('span[data-type="localtocloud"][data-tablename="'+tabledata.tablename+'"][data-process="updated"]').text()
                                    $('span[data-tablename="'+tabledata.tablename+'"][data-process="updated"]').text( parseInt(temp_number) + 1)
                                    updated_data = updated_data.filter(x=>x.id != b.id)
                                    process_update(tabledata)
                              },
                              error:function(xhr){
                                    updated_data = updated_data.filter(x=>x.id != b.id)
                                    process_update(tabledata)
                                    with_error_update = true
                              }
                        })
                  }
                  //updated end

                  //deleted start
                  function get_deleted(tabledata){
                        if(tabledata.delete == 1){
                              $.ajax({
                                    type:'GET',
                                    url: syncsetup_all[0].localurl+'/monitoring/table/data/deleted',
                                    data:{
                                          tablename: tabledata.tablename,
                                          date:time_sync
                                    },
                                    success:function(data) {
                                          deleted_data = data
                                          $('td[data-type="localtocloud"][data-tablename="'+tabledata.tablename+'"][data-process="deleted"]')[0].innerHTML = '<span data-tablename="'+tabledata.tablename+'" data-process="deleted" data-type="localtocloud">0</span> / ' +data.length
                                          process_deleted(tabledata)
                                    },
                                    error:function(xhr){
                                          $('td[data-type="localtocloud"][data-tablename="'+tabledata.tablename+'"][data-process="deleted"]')[0].innerHTML = "Error!"
                                          local_tables_forsync = local_tables_forsync.filter(x=>x.tablename != tabledata.tablename)
                                          proccess_local_sync()
                                    }
                              })
                        }else{
                              local_tables_forsync = local_tables_forsync.filter(x=>x.tablename != tabledata.tablename)
                              proccess_local_sync()
                        }
                  }

                  function process_deleted(tabledata){
                        if(deleted_data.length == 0){
                              local_tables_forsync = local_tables_forsync.filter(x=>x.tablename != tabledata.tablename)
                              proccess_local_sync()
                              return false;
                        }
                        var b = deleted_data[0]
                        $.ajax({
                              type:'GET',
                              url: syncsetup_all[0].cloudurl+'/synchornization/delete',
                              data:{
                                    tablename: tabledata.tablename,
                                    data:b
                              },
                              success:function(data) {
                                    var temp_number = $('span[data-tablename="'+tabledata.tablename+'"][data-process="deleted"]').text()
                                    $('span[data-tablename="'+tabledata.tablename+'"][data-process="deleted"]').text( parseInt(temp_number) + 1)
                                    deleted_data = deleted_data.filter(x=>x.id != b.id)
                                    process_deleted(tabledata)
                              },
                              error:function(xhr){
                                    with_error_update = true
                                    deleted_data = deleted_data.filter(x=>x.id != b.id)
                                    process_deleted(tabledata)
                              }
                        })          
                  }
                  //deleted end

                  function syncomplete(){
                        $('#process_status').text('Complete')
                        $('#process_status').removeClass('badge-warning')
                        $('#process_status').addClass('badge-success')
                        process_complete = true;
                        var date
                        if(!with_error_update){
                              $.ajax({
                                    type:'GET',
                                    url: '/time',
                             
                                    success:function(data) {
                                          date = data
                                          $('#last_updated').text(data)
                                          $.ajax({
                                                type:'GET',
                                                url: syncsetup_all[0].localurl+'/synchornization/insert/synclogs',
                                                data:{
                                                      date:date
                                                },
                                                success:function(data) {
                                                      if(syncsetup_all[0].issyncdate == 1){
                                                            time_sync = data[0].syncdate
                                                      }else{
                                                            last_date_sync_local()
                                                      }
                                                },
                                                error:function(){}
                                          })
                                    }
                              })
                        }else{
                              $('#last_updated').text(time_sync)
                              last_date_sync_local()
                        }
                        return false
                  }
                  
                  function loaddatatable(){

                        $("#local_tables").DataTable({
                                    destroy: true,
                                    data:local_table_all,
                                    order: [[ 1, "asc" ]],
                                    pageLength: 50,
                                    columns: [
                                          { "data": "tablename" },
                                          { "data": null },
                                          { "data": null },
                                          { "data": null }
                                    ],
                                    columnDefs: [
                                                      {
                                                            'targets': 0,
                                                            'orderable': true, 
                                                            'createdCell':  function (td, cellData, rowData, row, col) {
                                                                  if(rowData.active == 0){
                                                                        $(td).addClass('bg-danger')
                                                                  }
                                                            }
                                                      },
                                                      {
                                                            'targets': 1,
                                                            'orderable': true, 
                                                            'createdCell':  function (td, cellData, rowData, row, col) {
                                                                  $(td).text('')
                                                                  if(rowData.create == 0){
                                                                        $(td).addClass('bg-danger')
                                                                  }
                                                                  else{
                                                                        
                                                                        $(td).attr('data-tablename',rowData.tablename)
                                                                        $(td).attr('data-process','created')
                                                                        $(td).text('Waiting...') 
                                                                        $(td).attr('data-type','localtocloud')
                                                                        $(td).addClass('text-center')
                                                                  
                                                                  }
                                                            }
                                                      },
                                                      {
                                                            'targets': 2,
                                                            'orderable': true, 
                                                            'createdCell':  function (td, cellData, rowData, row, col) {
                                                                  $(td).text('')
                                                                  if(rowData.update == 0){
                                                                        $(td).addClass('bg-danger')
                                                                  }
                                                                  else{
                                                                       
                                                                        $(td).attr('data-tablename',rowData.tablename)
                                                                        $(td).attr('data-process','updated')
                                                                        $(td).attr('data-type','localtocloud')
                                                                        $(td).text('Waiting...') 
                                                                        $(td).addClass('text-center')
                                                                       
                                                                  }
                                                            }
                                                      },
                                                      {
                                                            'targets': 3,
                                                            'orderable': true, 
                                                            'createdCell':  function (td, cellData, rowData, row, col) {
                                                                  $(td).text('')
                                                                  if(rowData.delete == 0){
                                                                        $(td).addClass('bg-danger')
                                                                  }
                                                                  else{
                                                                       
                                                                        $(td).attr('data-tablename',rowData.tablename)
                                                                        $(td).text('Waiting...') 
                                                                        $(td).addClass('text-center')
                                                                        $(td).attr('data-type','localtocloud')
                                                                        $(td).attr('data-process','deleted')
                                                                       
                                                                  }
                                                            }
                                                      },
                                                ]
                              })
                  }
              
            })
      </script>

      <script>
            $(document).ready(function(){
                  get_setup()
                  var interval_time = null
                  var syncsetup_all = []
                  var local_update_logs = []
                  var cloud_update_logs = []


                  function set_interval(){
                        setInterval(function(){
                              get_setup()
                        }, 60000 * interval_time); 
                  }


                  function get_setup(){
                        $.ajax({
                              type:'GET',
                              url: '/sync/setup/list',
                              success:function(data) {
                                    syncsetup_all = data
                                    if(interval_time == null){
                                          interval_time = syncsetup_all[0].timeinterval
                                          set_interval()
                                    }
                                    get_local_update()
                                    get_cloud_update()
                              }
                        })
                  }


                  //local to cloud
                  function get_local_update(){
                        $.ajax({
                              type:'GET',
                              url: syncsetup_all[0].localurl + '/monitoring/get/updatelogs',
                              success:function(data) {
                                    if(data.length != 0){
                                          local_update_logs = data
                                          if(local_update_logs.length > 0){
                                                process_local_update()
                                          }
                                    }else{
                                          $('#update_logs_local').text(0)
                                    }
                              }
                        })
                  }

                  var p_count = 0
                  var c_count = 0

                  function process_local_update(){
                        if(local_update_logs.length != 0){
                             
                              var b = local_update_logs[0]
                              c_count = 0
                              if(b.sql.includes(",{")){
                                    var all_query = b.sql.split(',{')
                                    p_count = all_query.length
                                    $.each(all_query,function(c,d){
                                          var string = d;
                                          if(c == 0){
                                                string =  string 
                                                string =  string
                                                string = string.substring(1, string.length);
                                          }else{
                                                string =  '{' + string + '}'
                                                string = string.substring(0, string.indexOf('}]')) + '}';
                                          }
                                          var obj = JSON.parse(string)
                                          $.ajax({
                                                type:'GET',
                                                url: syncsetup_all[0].cloudurl + '/synchornization/process/updatelogs',
                                                data:{
                                                      query:obj.query,
                                                      binding:obj.bindings,
                                                },
                                                success:function(data) {
                                                      c_count += 1
                                                      if(p_count == c_count){
                                                            local_update_logs = local_update_logs.filter(x=>x.id != b.id)
                                                            update_local_update_status(b.id)
                                                      }
                                                }
                                          })
                                    })
                              }else{
                                    var string = b.sql.substring(1, b.sql.length);
                                    string =  string = string.substring(0, string.indexOf('}]')) + '}';
                                    var obj = JSON.parse(string)
                                    $.ajax({
                                          type:'GET',
                                          url: syncsetup_all[0].cloudurl + '/synchornization/process/updatelogs',
                                          data:{
                                                query:obj.query,
                                                binding:obj.bindings,
                                          },
                                          success:function(data) {
                                                local_update_logs = local_update_logs.filter(x=>x.id != b.id)
                                                $('#update_logs_local').text(local_update_logs.length)
                                                update_local_update_status(b.id)
                                          }
                                    })
                              } 
                        }          
                  }

                  function update_local_update_status(id){
                        $.ajax({
                              type:'GET',
                              url: syncsetup_all[0].localurl + '/synchornization/process/updatelogs/status',
                              data:{
                                    id:id,
                              },
                              success:function(data) {
                                    process_local_update()
                              }
                        })
                  }

                  //cloud to local
                  function get_cloud_update(){
                        p_count = 0
                        c_count = 0
                        $.ajax({
                              type:'GET',
                              url: syncsetup_all[0].cloudurl + '/monitoring/get/updatelogs',
                              success:function(data) {
                                    if(data.length != 0){
                                          cloud_update_logs = data
                                          if(cloud_update_logs.length > 0){
                                                process_cloud_update()
                                          }
                                    }else{
                                          $('#update_logs_cloud').text(0)
                                    }
                              }
                        })
                  }

                  var pc_count = 0
                  var cc_count = 0

                  function process_cloud_update(){
                        if(cloud_update_logs.length != 0 ){
                              var b = cloud_update_logs[0]
                              cc_count = 0
                              if(b.sql.includes(",{")){
                                    var all_query = b.sql.split(',{')
                                    pc_count = all_query.length
                                    $.each(all_query,function(c,d){
                                          var string = d;
                                          if(c == 0){
                                                string =  string 
                                                string =  string
                                                string = string.substring(1, string.length);
                                          }else{
                                                string =  '{' + string + '}'
                                                string = string.substring(0, string.indexOf('}]')) + '}';
                                          }
                                          var obj = JSON.parse(string)
                                          $.ajax({
                                                type:'GET',
                                                url: syncsetup_all[0].localurl + '/synchornization/process/updatelogs',
                                                data:{
                                                      query:obj.query,
                                                      binding:obj.bindings,
                                                },
                                                success:function(data) {
                                                      cc_count += 1
                                                      if(pc_count == cc_count){
                                                            cloud_update_logs = cloud_update_logs.filter(x=>x.id != b.id)
                                                            $('#update_logs_cloud').text(cloud_update_logs.length)
                                                            update_cloud_update_status(b.id)
                                                      }
                                                }
                                          })
                                    })
                              }else{
                                    var string = b.sql.substring(1, b.sql.length);
                                    string =  string = string.substring(0, string.indexOf('}]')) + '}';
                                    var obj = JSON.parse(string)
                                    $.ajax({
                                          type:'GET',
                                          url: syncsetup_all[0].localurl + '/synchornization/process/updatelogs',
                                          data:{
                                                query:obj.query,
                                                binding:obj.bindings,
                                          },
                                          success:function(data) {
                                                $('#cloud_logs_processed').text(c_count)
                                                cloud_update_logs = cloud_update_logs.filter(x=>x.id != b.id)
                                                update_cloud_update_status(b.id)
                                          }
                                    })
                              }   
                        }            
                  }

                  function update_cloud_update_status(id){
                        $.ajax({
                              type:'GET',
                              url: syncsetup_all[0].cloudurl + '/synchornization/process/updatelogs/status',
                              data:{
                                    id:id,
                              },
                              success:function(data) {
                                    process_cloud_update()
                              }
                        })
                  }
                 
            })
      </script>


      <script>
            $(document).ready(function(){

                  get_table()

                  var interval_time = null
                  var syncsetup_all = []

                  function set_interval(){
                        setInterval(function(){
                              get_table()
                        }, 60000 * interval_time); 
                  }

                  function get_setup(){
                        $.ajax({
                              type:'GET',
                              url: '/sync/setup/list',
                              success:function(data) {
                                    syncsetup_all = data
                                    if(interval_time == null){
                                          interval_time = syncsetup_all[0].timeinterval
                                          set_interval()
                                    }
                                    
                                    get_table_diff()
                              }
                        })
                  }

                  function get_table(){
                        
                        process_time = 0
                        process_complete = false;
                        table_diff = []

                        $.ajax({
                              type:'GET',
                              url: '/sync/tablelocal/list',
                              success:function(data) {
                                    $.each(data,function(a,b){
                                          table_diff.push(b)
                                    })
                                    get_setup()
                                    loaddatatable_tablediff()
                              }
                        })

                        // $.ajax({
                        //       type:'GET',
                        //       url: '/sync/tablecloud/list',
                        //       success:function(data) {
                        //             $.each(data,function(a,b){
                        //                   table_diff.push(b)
                        //             })
                        //             loaddatatable_tablediff()
                        //       }
                        // })

                  }

                  function get_table_diff(){
                        if(table_diff.length > 0){
                              var b = table_diff[0]
                              get_local_tablediff(b.tablename)
                        }
                  }

                  function get_local_tablediff(tablename){
                        $.ajax({
                              type:'GET',
                              url: syncsetup_all[0].localurl+'/monitoring/tablecount',
                              data:{
                                    tablename: tablename
                              },
                              success:function(data) {
                                    $('#table_diff_local[table="'+tablename+'"]').text(data[0].tablecount)
                                    get_cloud_tablediff(tablename)
                              },
                              error:function() {
                                    $('#table_diff_local[table="'+tablename+'"]').text('Error!')
                                    get_cloud_tablediff(tablename)
                              }
                        })
                  }

                  function get_cloud_tablediff(tablename){
                        console.log("sdfdf")
                        $.ajax({
                              type:'GET',
                              url: syncsetup_all[0].cloudurl+'/monitoring/tablecount',
                              data:{
                                    tablename: tablename
                              },
                              success:function(data) {
                                    $('#table_diff_cloud[table="'+tablename+'"]').text(data[0].tablecount)
                                    table_diff = table_diff.filter(x=>x.tablename != tablename)
                                    get_table_diff()
                              },
                              error:function() {
                                    $('#table_diff_cloud[table="'+tablename+'"]').text('Error!')
                                    table_diff = table_diff.filter(x=>x.tablename != tablename)
                                    get_table_diff()
                              }
                        })
                  }

                  function loaddatatable_tablediff(){
                        
                        $("#local_tables_diff").DataTable({
                              destroy: true,
                              data:table_diff,
                              order: [[ 0, "asc" ]],
                              pageLength: 50,
                              lengthChange: false,
                              columns: [
                                    { "data": "tablename" },
                                    { "data": null },
                                    { "data": null },
                              ],
                              columnDefs: [
                                    {
                                          'targets': 1,
                                          'orderable': true, 
                                          'createdCell':  function (td, cellData, rowData, row, col) {
                                                $(td).text('Waiting...')
                                                $(td).attr('table',rowData.tablename)
                                                $(td).attr('id','table_diff_local')
                                          }
                                    },
                                    {
                                          'targets': 2,
                                          'orderable': true, 
                                          'createdCell':  function (td, cellData, rowData, row, col) {
                                                $(td).text('Waiting...')
                                                $(td).attr('table',rowData.tablename)
                                                $(td).attr('id','table_diff_cloud')
                                          }
                                    },
                                    
                              ]
                        })
                      
                  }
                  
            
            })
      </script>

      //cloud sync
      <script>
            $(document).ready(function(){
                  var table_all = []
                  var local_table_all = []
                  var local_tables_forsync = []
                  var all_create_table_cloud = []
                  var syncsetup_all = []
                  var deleted_data_cloud = []
                  var process_time = 0;
                  var process_complete = false;
                  var time_sync = null
                  var with_error_update = false

                  get_table()

                  var interval_time = 0;

                  function set_interval(){
                        setInterval(function(){
                              get_table()
                        }, 60000 * interval_time); 
                  }

                  function get_table(){
                        process_time = 0
                        process_complete = false;
                        $.ajax({
                              type:'GET',
                              url: '/sync/tablecloud/list',
                              success:function(data) {
                                    local_table_all = data
                                    local_tables_forsync = data
                                    get_setup()
                                    loaddatatable()
                              
                              },error:function(){
                                    get_table()
                              }
                        })
                  }

                  function last_date_sync_local(){
                        $.ajax({
                              type:'GET',
                              url: syncsetup_all[0].localurl+'/monitoring/get/lastdatesync',
                              success:function(data) {
                                    time_sync = data[0].lastsynct5format1
                              }
                        })
                  }

                  //get setup start
                  function get_setup(){
                        $.ajax({
                              type:'GET',
                              url: '/sync/setup/list',
                              success:function(data) {
                                    syncsetup_all = data
                                    if(interval_time == 0){
                                          interval_time = syncsetup_all[0].timeinterval
                                          set_interval()
                                    }
                                    if(syncsetup_all[0].issyncdate == 1){
                                          time_sync = data[0].syncdate
                                    }else{
                                          last_date_sync_local()
                                    }
                                    proccess_cloud_sync()
                              }
                        })
                  }
                  //get setup end

                  function get_lastindex(tabledata){
                        $.ajax({
                              type:'GET',
                              url: syncsetup_all[0].localurl+'/monitoring/tablecount',
                              data:{
                                    tablename: tabledata.tablename
                              },
                              success:function(data) {
                                    lastindex = data[0].lastindex
                                    update_cloud_table_display(tabledata,lastindex)
                              },
                              error:function() {
                                    local_tables_forsync = local_tables_forsync.filter(x=>x.tablename != tabledata.tablename)
                                    get_updated(tabledata)
                              }
                        })
                  }

                  function update_cloud_table_display(tabledata,lastindex){
                        console.log("sdfdf")
                        $.ajax({
                              type:'GET',
                              url: syncsetup_all[0].cloudurl+'/monitoring/table/data',
                              data:{
                                    tablename: tabledata.tablename,
                                    tableindex:lastindex
                              },
                              success:function(data) {
                                    if(data.length > 0){
                                          $('td[data-type="cloudtolocal"][data-tablename="'+tabledata.tablename+'"]')[0].innerHTML = '<span class="create_process" data-tablename="'+tabledata.tablename+'" data-type="cloudtolocal">0</span> / '+ data.length
                                          all_create_table_cloud = data
                                          process_count = 0
                                          process_create(tabledata)
                                    }else{
                                          $('td[data-type="cloudtolocal"][data-tablename="'+tabledata.tablename+'"]')[0].innerHTML = '<span class="create_process" data-tablename="'+tabledata.tablename+'" data-type="cloudtolocal">0</span> / '+ data.length
                                          get_updated(tabledata)
                                    }
                              },
                              error:function(){
                                    $('td[data-type="cloudtolocal"][data-tablename="'+tabledata.tablename+'"]')[0].innerHTML = 'Error!'
                                    get_updated(tabledata)
                              }
                        })
                  }

                  var process_count = 0;

                  function proccess_cloud_sync(){
                        if(local_tables_forsync.length == 0){
                              syncomplete()
                              return false
                        }
                        var tabledata = local_tables_forsync[0]

                        if( tabledata.active == 1 &&  tabledata.create == 1){
                              get_lastindex(tabledata)
                        }else{
                              get_updated(tabledata)
                              return false
                        }
                  }

                  function process_create(tabledata){
                        if(all_create_table_cloud.length == 0){
                              get_updated(tabledata)
                              return false;
                        }
                      
                        var b = all_create_table_cloud[0]
                        $.ajax({
                              type:'GET',
                              url: syncsetup_all[0].localurl+'/synchornization/insert',
                              data:{
                                    tablename: tabledata.tablename,
                                    data:b
                              },
                              success:function(data) {
                                    process_count += 1
                                    $('.create_process[data-type="cloudtolocal"][data-tablename="'+tabledata.tablename+'"]').text(process_count)
                                    var temp_diff_count = $('.tablediff_cloud[data-tablename="'+tabledata.tablename+'"]').text()
                                    $('.tablediff_cloud[data-tablename="'+tabledata.tablename+'"]').text(parseInt(temp_diff_count) + 1)
                                    all_create_table_cloud = all_create_table_cloud.filter(x=>x.id != b.id)
                                    process_create(tabledata)
                              },
                              error:function(){
                                    $('.tablediff_cloud[data-tablename="'+tabledata.tablename+'"]').text(parseInt(temp_diff_count) + 1)
                                    all_create_table_cloud = all_create_table_cloud.filter(x=>x.id != b.id)
                                    process_create(tabledata)
                              }
                        })
                        
                  }

                  function get_updated(tabledata){
                        console.log(tabledata)
                        if(tabledata.update == 1){
                              $.ajax({
                                    type:'GET',
                                    url: syncsetup_all[0].cloudurl+'/monitoring/table/data/updated',
                                    data:{
                                          tablename: tabledata.tablename,
                                          date:time_sync
                                    },
                                    success:function(data) {
                                          updated_data_cloud = data
                                          $('td[data-type="cloudtolocal"][data-tablename="'+tabledata.tablename+'"][data-process="updated"]')[0].innerHTML = '<span data-tablename="'+tabledata.tablename+'" data-process="updated" data-type="cloudtolocal">0</span> / ' +data.length
                                          process_update(tabledata)
                                    },
                                    error:function(xhr){
                                          $('td[data-type="cloudtolocal"][data-tablename="'+tabledata.tablename+'"][data-process="updated"]')[0].innerHTML = "Error!"
                                          get_deleted(tabledata)
                                    }
                              })
                        }else{
                              get_deleted(tabledata)
                              return false
                        }
                       
                  }

                  function process_update(tabledata){
                       
                        if (updated_data_cloud.length == 0){
                              get_deleted(tabledata)
                              return false
                        }
                        var b = updated_data_cloud[0]
                        $.ajax({
                              type:'GET',
                              url: syncsetup_all[0].localurl+'/synchornization/update',
                              data:{
                                    tablename: tabledata.tablename,
                                    data:b
                              },
                              success:function(data) {
                                    var temp_number = $('span[data-type="cloudtolocal"][data-tablename="'+tabledata.tablename+'"][data-process="updated"]').text()
                                    $('span[data-type="cloudtolocal"][data-tablename="'+tabledata.tablename+'"][data-process="updated"]').text( parseInt(temp_number) + 1)
                                    updated_data_cloud = updated_data_cloud.filter(x=>x.id != b.id)
                                    process_update(tabledata)
                              },
                              error:function(xhr){
                                    updated_data_cloud = updated_data_cloud.filter(x=>x.id != b.id)
                                    process_update(tabledata)
                                    with_error_update = true
                              }
                        })
                  }
                  //updated end

                  //deleted start
                  function get_deleted(tabledata){
                        if(tabledata.delete == 1){
                              $.ajax({
                                    type:'GET',
                                    url: syncsetup_all[0].cloudurl+'/monitoring/table/data/deleted',
                                    data:{
                                          tablename: tabledata.tablename,
                                          date:time_sync
                                    },
                                    success:function(data) {
                                          deleted_data_cloud = data
                                          $('td[data-type="cloudtolocal"][data-tablename="'+tabledata.tablename+'"][data-process="deleted"]')[0].innerHTML = '<span data-tablename="'+tabledata.tablename+'" data-process="deleted" data-type="cloudtolocal">0</span> / ' +data.length
                                          process_deleted(tabledata)
                                    },
                                    error:function(xhr){
                                          $('td[data-type="cloudtolocal"][data-tablename="'+tabledata.tablename+'"][data-process="deleted"]')[0].innerHTML = "Error!"
                                          local_tables_forsync = local_tables_forsync.filter(x=>x.tablename != tabledata.tablename)
                                          proccess_cloud_sync()
                                    }
                              })
                        }else{
                              local_tables_forsync = local_tables_forsync.filter(x=>x.tablename != tabledata.tablename)
                              proccess_cloud_sync()
                              return false
                        }
                  }

                  function process_deleted(tabledata){
                        if(deleted_data_cloud.length == 0){
                              local_tables_forsync = local_tables_forsync.filter(x=>x.tablename != tabledata.tablename)
                              proccess_cloud_sync()
                              return false;
                        }
                        var b = deleted_data_cloud[0]
                        $.ajax({
                              type:'GET',
                              url: syncsetup_all[0].localurl+'/synchornization/delete',
                              data:{
                                    tablename: tabledata.tablename,
                                    data:b
                              },
                              success:function(data) {
                                    var temp_number = $('span[data-type="cloudtolocal"][data-tablename="'+tabledata.tablename+'"][data-process="deleted"]').text()
                                    $('span[data-type="cloudtolocal"][data-tablename="'+tabledata.tablename+'"][data-process="deleted"]').text( parseInt(temp_number) + 1)
                                    deleted_data_cloud = deleted_data_cloud.filter(x=>x.id != b.id)
                                    process_deleted(tabledata)
                              },
                              error:function(xhr){
                                    with_error_update = true
                                    deleted_data_cloud = deleted_data_cloud.filter(x=>x.id != b.id)
                                    process_deleted(tabledata)
                              }
                        })          
                  }
                  //deleted end

                  function syncomplete(){
                     
                        // $('#process_status').text('Complete')
                        // $('#process_status').removeClass('badge-warning')
                        // $('#process_status').addClass('badge-success')
                        // process_complete = true;
                        // var date
                        // if(!with_error_update){
                        //       $.ajax({
                        //             type:'GET',
                        //             url: '/time',
                        
                        //             success:function(data) {
                        //                   date = data
                        //                   $('#last_updated').text(data)
                        //                   $.ajax({
                        //                         type:'GET',
                        //                         url: syncsetup_all[0].localurl+'/synchornization/insert/synclogs',
                        //                         data:{
                        //                               date:date
                        //                         },
                        //                         success:function(data) {
                        //                               if(syncsetup_all[0].issyncdate == 1){
                        //                                     time_sync = data[0].syncdate
                        //                               }else{
                        //                                     last_date_sync_local()
                        //                               }
                        //                         },
                        //                         error:function(){}
                        //                   })
                        //             }
                        //       })
                        // }else{
                        //       $('#last_updated').text(time_sync)
                        //       last_date_sync_local()
                        // }
                        // return false
                  }
                  
                  function loaddatatable(){

                        $("#cloud_tables").DataTable({
                                    destroy: true,
                                    data:local_table_all,
                                    order: [[ 1, "asc" ]],
                                    pageLength: 50,
                                    columns: [
                                          { "data": "tablename" },
                                          { "data": null },
                                          { "data": null },
                                          { "data": null }
                                    ],
                                    columnDefs: [
                                                      {
                                                            'targets': 0,
                                                            'orderable': true, 
                                                            'createdCell':  function (td, cellData, rowData, row, col) {
                                                                  if(rowData.active == 0){
                                                                        $(td).addClass('bg-danger')
                                                                  }
                                                            }
                                                      },
                                                      {
                                                            'targets': 1,
                                                            'orderable': true, 
                                                            'createdCell':  function (td, cellData, rowData, row, col) {
                                                                  $(td).text('')
                                                                  if(rowData.create == 0){
                                                                        $(td).addClass('bg-danger')
                                                                  }
                                                                  else{
                                                                        
                                                                        $(td).attr('data-tablename',rowData.tablename)
                                                                        $(td).attr('data-process','created')
                                                                        $(td).text('Waiting...') 
                                                                        $(td).addClass('text-center')
                                                                        $(td).attr('data-type','cloudtolocal')
                                                                  }
                                                            }
                                                      },
                                                      {
                                                            'targets': 2,
                                                            'orderable': true, 
                                                            'createdCell':  function (td, cellData, rowData, row, col) {
                                                                  $(td).text('')
                                                                  if(rowData.update == 0){
                                                                        $(td).addClass('bg-danger')
                                                                  }
                                                                  else{
                                                                  
                                                                        $(td).attr('data-tablename',rowData.tablename)
                                                                        $(td).attr('data-process','updated')
                                                                        $(td).text('Waiting...') 
                                                                        $(td).addClass('text-center')
                                                                        $(td).attr('data-type','cloudtolocal')
                                                                  }
                                                            }
                                                      },
                                                      {
                                                            'targets': 3,
                                                            'orderable': true, 
                                                            'createdCell':  function (td, cellData, rowData, row, col) {
                                                                  $(td).text('')
                                                                  if(rowData.delete == 0){
                                                                        $(td).addClass('bg-danger')
                                                                  }
                                                                  else{
                                                                        $(td).attr('data-type','cloudtolocal')
                                                                        $(td).attr('data-tablename',rowData.tablename)
                                                                        $(td).text('Waiting...') 
                                                                        $(td).addClass('text-center')
                                                                        $(td).attr('data-process','deleted')
                                                                  
                                                                  }
                                                            }
                                                      },
                                                ]
                              })
                  }
            
            })
      </script>

@endsection
