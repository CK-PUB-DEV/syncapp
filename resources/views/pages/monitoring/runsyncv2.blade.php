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
                  <div class="col-md-12">
                        <div class="card">
                              <div class="card-body pt-1 pb-1">
                                    <div class="row">
                                          <div class="col-md-12">
                                                <h4 class="card-title float-right" style="font-size:.7rem !important">Version: 09.22.2022 09.22</h4>
                                          </div>
                                    </div>
                              </div>
                        </div>
                  </div>
            </div>
            <div class="row">
                  <div class="col-md-12">
                        <div class="row">
                              <div class="col-md-12">
                                    <div class="card">
                                          <div class="card-header">
                                                <div class="row">
                                                      <div class="col-md-9">
                                                            <h3 class="card-title"><b>Synching Local <span style="font-size:.7rem !important">({{$syncsetuplist[0]->localurl}})</span> To Cloud <span style="font-size:.7rem !important">({{$syncsetuplist[0]->cloudurl}})</span></b></h3>
                                                      </div>
                                                      <div class="col-md-3">
                                                            <span id="time" class="float-right"></span>
                                                      </div>
                                                     
                                                </div>
                                          </div>
                                          <div class="card-body">
                                                <div class="row">
                                                      <div class="col-md-12">
                                                            <table class="table table-striped table-bordered table-head-fixed nowrap display table-sm p-0" id="local_tables" width="100%">
                                                                  <thead>
                                                                        <tr>
                                                                              <th width="28%">Table Name</th>
                                                                              <th width="5%" class="text-center align-middle p-0">Int.</th>
                                                                              <th width="10%" class="text-center align-middle p-0">Sync Date</th>
                                                                              <th width="18%" class="text-center align-middle p-0">Last Date Sync</th>
                                                                              <th width="7%" class="text-center align-middle p-0">Created</th>
                                                                              <th width="7%" class="text-center align-middle p-0">Updated</th>
                                                                              <th width="7%" class="text-center align-middle p-0">Deleted</th>
                                                                              <th width="18%" class="text-center align-middle p-0">Next Sync</th>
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
                                                                              <th width="28%">Table Name</th>
                                                                              <th width="5%" class="text-center align-middle p-0">Int.</th>
                                                                              <th width="10%" class="text-center align-middle p-0">Sync Date</th>
                                                                              <th width="18%" class="text-center align-middle p-0">Last Date Sync</th>
                                                                              <th width="7%" class="text-center align-middle p-0">Created</th>
                                                                              <th width="7%" class="text-center align-middle p-0">Updated</th>
                                                                              <th width="7%" class="text-center align-middle p-0">Deleted</th>
                                                                              <th width="18%" class="text-center align-middle p-0">Next Sync</th>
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
            </div>
      </div>
@endsection


@section('footerjavascript')
      <script src="{{asset('plugins/moment/moment.min.js') }}"></script>
      <script src="{{asset('plugins/select2/js/select2.full.min.js') }}"></script>
	<script src="{{asset('plugins/datatables/jquery.dataTables.js') }}"></script>
	<script src="{{asset('plugins/datatables-bs4/js/dataTables.bootstrap4.js') }}"></script>
	<script src="{{asset('plugins/datatables-fixedcolumns/js/dataTables.fixedColumns.js') }}"></script>
 
      <script>
            $(document).ready(function(){

                  var local_tables_list = []
                  var syncsetup_all = @json($syncsetuplist);
                  var time = null
                  local_tables()
                  
                  $(document).on('click','.reload_info[data-type="localtocloud"]',function(){
                        var temp_tablename = $(this).attr('data-tablename')
                        var table_index = local_tables_list.findIndex(x=>x.tablename == temp_tablename)
                        local_tables_list[table_index].nextsync = null
                        $('td[data-tablename="'+temp_tablename+'"][data-type="localtocloud"]').text('Waiting...')
                        get_last_index(temp_tablename)
                  })
                 
                  // setInterval(function(){
                  //       time = moment().format("MMM DD, YYYY hh:mm:ss A");
                  //       check_table_list(time)
                  //       $('#time').text(time)
                  // }, 1000); 
				  
				  
			function check_table_list(temp_time){
				var temp_table = local_tables_list
                        $.each(local_tables_list,function(a,b){
                              if(b.nextsync <= temp_time){
                                    $('td[data-tablename="'+b.tablename+'"][data-type="localtocloud"]').text('Waiting...')
                                    get_last_index(b.tablename)
                              }
                        })
			}

                  setInterval(function(){
                        time = moment().format("MMM DD, YYYY hh:mm:ss A");
                        var temp_table = local_tables_list
                        $.each(local_tables_list,function(a,b){
                              if(b.nextsync <= time){
                                    $('td[data-tablename="'+b.tablename+'"][data-type="localtocloud"]').text('Waiting...')
                                    get_last_index(b.tablename)
                              }
                        })
                        // $('#time').text(time)
                  }, 10000); 

                  setInterval(function(){
                        time = moment().format("MMM DD, YYYY hh:mm:ss A");
                        $('#time').text(time)
                  },1000)
             
                  function local_tables(){
                        $.ajax({
                              type:'GET',
                              url: '/sync/tablelocal/list',
                              success:function(data) {
                                    local_tables_list = data
                                    loaddatatable()
                                    proccess_list()
                              }
                        })
                  }

                  function update_local_table_info(tableid,interval,date,last_sync_format_1){
                        $.ajax({
                              type:'GET',
                              url: '/sync/setup/info/local/update',
                              data:{
                                    id:tableid,
                                    timeinterval:interval,
                                    syncdate:date,
                                    lastsync:last_sync_format_1
                              },
                              success:function(data) {
                                   
                              }
                        })
                  }

                  function proccess_list(){
                        $.each(local_tables_list,function(a,b){
                              if(b.active == 1){
                                    get_last_index(b.tablename)
                              }
                        })
                  }

                  function get_last_index(tablename){
                        var check = local_tables_list.filter(x=>x.tablename == tablename)
                        if(check[0].create == 1){
                              $.ajax({
                                    type:'GET',
                                    url: syncsetup_all[0].cloudurl+'/monitoring/tablecount',
                                    data:{
                                          tablename: tablename
                                    },
                                    success:function(data) {
                                          lastindex = data[0].lastindex
                                          update_local_table_display(tablename,lastindex)
                                    },
                                    error:function() {
                                          get_updated(tablename)
                                    }
                              })
                        }else{
                              get_updated(tablename)
                        }
                  }

                  function update_local_table_display(tablename,lastindex){
                        $.ajax({
                              type:'GET',
                              url: syncsetup_all[0].localurl+'/monitoring/table/data',
                              data:{
                                    tablename:tablename,
                                    tableindex:lastindex
                              },
                              success:function(data) {
                                    if(data.length > 0){
                                          $('td[data-tablename="'+tablename+'"][data-type="localtocloud"]')[0].innerHTML = '<span class="create_process" data-tablename="'+tablename+'" data-type="localtocloud">0</span> / '+ data.length
                                          process_create(tablename,0,data)
                                    }else{
                                          $('td[data-tablename="'+tablename+'"][data-type="localtocloud"]')[0].innerHTML = '<span class="create_process" data-tablename="'+tablename+'" data-type="localtocloud">0</span> / '+ data.length
                                          get_updated(tablename)
                                    }
                              },
                              error:function(){
                                    $('td[data-tablename="'+tablename+'"]')[0].innerHTML = 'Error!'
                                    sync_finish_display(tablename)
                              }
                        })
                  }

                  function process_create(tablename,process_count,createdata){
                        if(createdata.length == 0){
                              get_updated(tablename)
                              return false;
                        }
                        var b = createdata[0]
                        $.ajax({
                              type:'GET',
                              url: syncsetup_all[0].cloudurl+'/synchornization/insert',
                              data:{
                                    tablename: tablename,
                                    data:b
                              },
                              success:function(data) {
                                    if(data[0].status == 1){
                                          process_count += 1
                                          $('.create_process[data-type="localtocloud"][data-tablename="'+tablename+'"]').text(process_count)
                                          createdata = createdata.filter(x=>x.id != b.id)
                                          process_create(tablename,process_count,createdata)
                                    }else{
                                          $('td[data-type="localtocloud"][data-tablename="'+tablename+'"][data-process="created"]')[0].innerHTML = "Error!"
                                          $('td[data-type="localtocloud"][data-tablename="'+tablename+'"][data-process="updated"]')[0].innerHTML = "Error!"
                                          $('td[data-type="localtocloud"][data-tablename="'+tablename+'"][data-process="deleted"]')[0].innerHTML = "Error!"
                                          sync_finish_display(tablename)
                                    }
                              },
                              error:function(){
                                    $('td[data-type="localtocloud"][data-tablename="'+tablename+'"][data-process="created"]')[0].innerHTML = "Error!"
                                    $('td[data-type="localtocloud"][data-tablename="'+tablename+'"][data-process="updated"]')[0].innerHTML = "Error!"
                                    $('td[data-type="localtocloud"][data-tablename="'+tablename+'"][data-process="deleted"]')[0].innerHTML = "Error!"
                                    sync_finish_display(tablename)
                                    // process_count += 1
                                    // $('.create_process[data-type="localtocloud"][data-tablename="'+tablename+'"]').text(process_count)
                                    // createdata = createdata.filter(x=>x.id != b.id)
                                    // process_create(tablename,process_count,createdata)
                              }
                        })
                  }


                  function get_updated(tablename){
                        var check = local_tables_list.filter(x=>x.tablename == tablename)
                        if(check[0].update == 1){
                             $.ajax({
                                   type:'GET',
                                   url: syncsetup_all[0].localurl+'/monitoring/table/data/updated',
                                   data:{
                                         tablename: tablename,
                                         date: check[0].syncdate
                                   },
                                   success:function(data) {
                                         $('td[data-type="localtocloud"][data-tablename="'+tablename+'"][data-process="updated"]')[0].innerHTML = '<span data-tablename="'+tablename+'" data-process="updated" data-type="localtocloud">0</span> / ' +data.length
                                         get_update_from_local(tablename,data)
                                   },
                                   error:function(xhr){
                                         $('td[data-type="localtocloud"][data-tablename="'+tablename+'"][data-process="updated"]')[0].innerHTML = "Error!"
                                         sync_finish_display(tablename)
                                    //      get_deleted(tablename)
                                   }
                             })
                       }else{
                             get_deleted(tablename)
                       }
                 }

                 function get_update_from_local(tablename,updated_data){
                        var check = local_tables_list.filter(x=>x.tablename == tablename)
                        $.ajax({
                              type:'GET',
                              url: '/sync/get/updatefromlocal',
                              data:{
                                    tablename: tablename,
                                    date: check[0].syncdate
                              },
                              success:function(data) {
                                   process_update(tablename,updated_data,data)
                              },
                              error:function(xhr){
                                    $('td[data-type="localtocloud"][data-tablename="'+tablename+'"][data-process="updated"]')[0].innerHTML = "Error!"
                                    // get_deleted(tablename)
                                    sync_finish_display(tablename)
                              }
                        })
                 }

                  function process_update(tablename , updated_data, datafromsource){
                        if (updated_data.length == 0){
                             get_deleted(tablename)
                             return false
                        }

                        var b = updated_data[0]

                        var check = datafromsource.filter(x=>x.dataid == b.id && x.dateupdate == b.updateddatetime)

                        if (check.length > 0){
                              var temp_number = $('span[data-type="localtocloud"][data-tablename="'+tablename+'"][data-process="updated"]').text()
                              $('span[data-tablename="'+tablename+'"][data-process="updated"]').text( parseInt(temp_number) + 1)
                              updated_data = updated_data.filter(x=>x.id != b.id)
                              process_update(tablename,updated_data, datafromsource)
                              return false
                        }

                        $.ajax({
                             type:'GET',
                             url: syncsetup_all[0].cloudurl+'/synchornization/update',
                             data:{
                                   tablename: tablename,
                                   data:b
                             },
                             success:function(data) {
                                    if(data[0].status == 1){
                                          var temp_number = $('span[data-type="localtocloud"][data-tablename="'+tablename+'"][data-process="updated"]').text()
                                          $('span[data-tablename="'+tablename+'"][data-process="updated"]').text( parseInt(temp_number) + 1)
                                          updated_data = updated_data.filter(x=>x.id != b.id)
                                          insert_update_from_local(tablename,b.id,b.updateddatetime)
                                          process_update(tablename,updated_data, datafromsource)
                                    }else{
                                          $('td[data-type="localtocloud"][data-tablename="'+tablename+'"][data-process="updated"]')[0].innerHTML = "Error!"
                                          // get_deleted(tablename)
                                          sync_finish_display(tablename)
                                    }
                                 
                             },
                             error:function(xhr){
                                    $('td[data-type="localtocloud"][data-tablename="'+tablename+'"][data-process="updated"]')[0].innerHTML = "Error!"
                                    // get_deleted(tablename)
                                    sync_finish_display(tablename)
                             }
                       })
                 }

                 function insert_update_from_local(tablename,dataid,date){
                        $.ajax({
                             type:'GET',
                             url: 'sync/get/updatefromlocal/insert',
                             data:{
                                   tablename: tablename,
                                   date:date,
                                   dataid:dataid
                             },
                             success:function(data) {
                                  
                             }
                       })
                 }

                 

                 function get_deleted(tablename){
                        var check = local_tables_list.filter(x=>x.tablename == tablename)
                        if(check[0].delete == 1){
                              $.ajax({
                                    type:'GET',
                                    url: syncsetup_all[0].localurl+'/monitoring/table/data/deleted',
                                    data:{
                                          tablename: tablename,
                                          date: check[0].syncdate
                                    },
                                    success:function(data) {
                                          deleted_data = data
                                          $('td[data-type="localtocloud"][data-tablename="'+tablename+'"][data-process="deleted"]')[0].innerHTML = '<span data-tablename="'+tablename+'" data-process="deleted" data-type="localtocloud">0</span> / ' +data.length
                                          get_delete_from_local(tablename,deleted_data)
                                          // process_deleted(tablename,deleted_data)
                                    },
                                    error:function(xhr){
                                          $('td[data-type="localtocloud"][data-tablename="'+tablename+'"][data-process="deleted"]')[0].innerHTML = "Error!"
                                          sync_finish_display(tablename)
                                          // process_deleted(tablename,[],[])
                                    }
                              })
                        }else{
                              process_deleted(tablename,[])
                        }
                  }

                  function get_delete_from_local(tablename,deleted_data){
                        var check = local_tables_list.filter(x=>x.tablename == tablename)
                        $.ajax({
                              type:'GET',
                              url: '/sync/get/deletefromlocal',
                              data:{
                                    tablename: tablename,
                                    date: check[0].syncdate
                              },
                              success:function(data) {
                                    process_deleted(tablename,deleted_data,data)
                              },
                              error:function(xhr){
                                    $('td[data-type="localtocloud"][data-tablename="'+tablename+'"][data-process="deleted"]')[0].innerHTML = "Error!"
                                    sync_finish_display(tablename)
                              }
                        })
                  }

                  function process_deleted(tablename,deleted_data,datafromsource){
                        if(deleted_data.length == 0){
                              var table_index = local_tables_list.findIndex(x=>x.tablename == tablename)
                              var next_sync = moment().add(local_tables_list[table_index].timeinterval,'minutes').format("MMM DD, YYYY hh:mm:ss A")
                              var last_sync = moment().format("MMM DD, YYYY hh:mm A")
                              var last_sync_format_1 = moment().format("YYYY-MM-DD HH:mm:ss")
                             
                              var date = moment().subtract(2, 'days').format('YYYY-MM-DD');
                              var syndate = moment().subtract(2, 'days').format('MMM DD, YYYY');

                              local_tables_list[table_index].lastdatesync_format2 = last_sync
                              local_tables_list[table_index].nextsync = next_sync
                              local_tables_list[table_index].syncdate_format1 = syndate
                              local_tables_list[table_index].syncdate = date
                             
                              $('.next_sync[data-type="localtocloud"][data-tablename="'+tablename+'"]').text(next_sync)
                              $('.last_sync[data-type="localtocloud"][data-tablename="'+tablename+'"]').text(last_sync)
                              $('.syncdate[data-type="localtocloud"][data-tablename="'+tablename+'"]').text(syndate)
                              return false;
                        }
                        var b = deleted_data[0]

                        var check = datafromsource.filter(x=>x.dataid == b.id && x.dateupdate == b.deleteddatetime)

                        if (check.length > 0){
                              var temp_number = $('span[data-type="localtocloud"][data-tablename="'+tablename+'"][data-process="deleted"]').text()
                              $('span[data-tablename="'+tablename+'"][data-process="deleted"]').text( parseInt(temp_number) + 1)
                              deleted_data = deleted_data.filter(x=>x.id != b.id)
                              process_deleted(tablename,deleted_data, datafromsource)
                              return false
                        }

                        $.ajax({
                              type:'GET',
                              url: syncsetup_all[0].cloudurl+'/synchornization/delete',
                              data:{
                                    tablename: tablename,
                                    data:b
                              },
                              success:function(data) {
                                    if(data[0].status == 1){
                                          var temp_number = $('span[data-tablename="'+tablename+'"][data-process="deleted"]').text()
                                          $('span[data-tablename="'+tablename+'"][data-process="deleted"]').text( parseInt(temp_number) + 1)
                                          deleted_data = deleted_data.filter(x=>x.id != b.id)
                                          insert_delete_from_local(tablename,b.id,b.deleteddatetime)
                                          process_deleted(tablename,deleted_data, datafromsource)
                                    }else{
                                          $('td[data-type="localtocloud"][data-tablename="'+tablename+'"][data-process="deleted"]')[0].innerHTML = "Error!"
                                          sync_finish_display(tablename)
                                    }
                              },
                              error:function(xhr){
                                    $('td[data-type="localtocloud"][data-tablename="'+tablename+'"][data-process="deleted"]')[0].innerHTML = "Error!"
                                    sync_finish_display(tablename)
                                    // process_deleted(tablename,[],[])
                              }
                        })          
                  }

                  function sync_finish_display(tablename){
                        var table_index = local_tables_list.findIndex(x=>x.tablename == tablename)
                        var next_sync = moment().add(local_tables_list[table_index].timeinterval,'minutes').format("MMM DD, YYYY hh:mm:ss A")
                        var last_sync = moment().format("MMM DD, YYYY hh:mm A")
                        var last_sync_format_1 = moment().format("YYYY-MM-DD HH:mm:ss")
                        
                        var date = moment().subtract(2, 'days').format('YYYY-MM-DD');
                        var syndate = moment().subtract(2, 'days').format('MMM DD, YYYY');

                        local_tables_list[table_index].lastdatesync_format2 = last_sync
                        local_tables_list[table_index].nextsync = next_sync
                        local_tables_list[table_index].syncdate_format1 = syndate
                        local_tables_list[table_index].syncdate = date

                        update_local_table_info(local_tables_list[table_index].id,local_tables_list[table_index].timeinterval,date,last_sync_format_1)
                        $('.next_sync[data-type="localtocloud"][data-tablename="'+tablename+'"]').text(next_sync)
                        $('.last_sync[data-type="localtocloud"][data-tablename="'+tablename+'"]').text(last_sync)
                        $('.syncdate[data-type="localtocloud"][data-tablename="'+tablename+'"]').text(syndate)
                  }

                  function insert_delete_from_local(tablename,dataid,date){
                        $.ajax({
                             type:'GET',
                             url: 'sync/get/deletefromlocal/insert',
                             data:{
                                   tablename: tablename,
                                   date:date,
                                   dataid:dataid
                             },
                             success:function(data) {
                                  
                             }
                       })
                 }

                  function loaddatatable(){

                        $("#local_tables").DataTable({
                              destroy: true,
                              autoWidth: false,
                              data:local_tables_list,
                              order: [[ 0, "asc" ]],
                              pageLength: 50,
                              columns: [
                                    { "data": "tablename" },
                                    { "data": null },
                                    { "data": null },
                                    { "data": null },
                                    { "data": null },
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
                                                            }else{
                                                                  $(td)[0].innerHTML = rowData.tablename+ ' <a href="javascript:void(0)" class="reload_info float-right" data-tablename="'+rowData.tablename+'" data-type="localtocloud">Reload</a>'
                                                            }
                                                      }
                                                },
                                                {
                                                      'targets': 1,
                                                      'orderable': false, 
                                                      'createdCell':  function (td, cellData, rowData, row, col) {
                                                            if(rowData.active == 0){
                                                                  $(td).addClass('bg-danger')
                                                            }
                                                            $(td).text(rowData.timeinterval)
                                                            $(td).addClass('text-center')
                                                      }
                                                },
                                                {
                                                      'targets': 2,
                                                      'orderable': false, 
                                                      'createdCell':  function (td, cellData, rowData, row, col) {
                                                            if(rowData.active == 0){
                                                                  $(td).addClass('bg-danger')
                                                            }
                                                            var text = '<span data-tablename="'+rowData.tablename+'" data-type="localtocloud" class="syncdate">'+rowData.syncdate_format1+'</span>'
                                                            // $(td).text(rowData.syncdate_format1)
                                                            $(td)[0].innerHTML = text
                                                            $(td).addClass('text-center')
                                                      }
                                                },
                                                {
                                                      'targets': 3,
                                                      'orderable': false, 
                                                      'createdCell':  function (td, cellData, rowData, row, col) {
                                                            if(rowData.active == 0){
                                                                  $(td).addClass('bg-danger')
                                                            }
                                                            var text = '<span data-tablename="'+rowData.tablename+'" data-type="localtocloud" class="last_sync">'+rowData.lastdatesync_format2+'</span>'
                                                            $(td)[0].innerHTML = text
                                                            $(td).addClass('text-center')
                                                            $(td).addClass('text-center')
                                                      }
                                                },
                                                {
                                                      'targets': 4,
                                                      'orderable': false, 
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
                                                      'targets': 5,
                                                      'orderable': false, 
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
                                                      'targets': 6,
                                                      'orderable': false, 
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
                                                {
                                                      'targets': 7,
                                                      'orderable': false, 
                                                      'createdCell':  function (td, cellData, rowData, row, col) {
                                                            if(rowData.active == 0){
                                                                  $(td).addClass('bg-danger')
                                                                        $(td).text(null)
                                                            }else{
                                                                  var text = '<span data-tablename="'+rowData.tablename+'" data-type="localtocloud" class="next_sync">First</span>'
                                                                  $(td)[0].innerHTML = text
                                                                  $(td).addClass('text-center')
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

                  var cloud_tables_list = []
                  var syncsetup_all = @json($syncsetuplist);
                  var time = null
                  local_tables()
          
                 
                  $(document).on('click','.reload_info[data-type="cloudtolocal"]',function(){
                        var temp_tablename = $(this).attr('data-tablename')
                        var table_index = cloud_tables_list.findIndex(x=>x.tablename == temp_tablename)
                        cloud_tables_list[table_index].nextsync = null
                        $('td[data-tablename="'+temp_tablename+'"][data-type="cloudtolocal"]').text('Waiting...')
                        get_last_index(temp_tablename)
                  })

                  setInterval(function(){
                        time = moment().format("MMM DD, YYYY hh:mm:ss A");
                        check_table_list(time)
                  }, 10000); 
				  
			function check_table_list(temp_time){
                        var temp_table = cloud_tables_list
                        $.each(cloud_tables_list,function(a,b){
                              if(b.nextsync == temp_time){
                                    $('td[data-tablename="'+b.tablename+'"][data-type="cloudtolocal"]').text('Waiting...')
                                    get_last_index(b.tablename)
                              }
                        })
			}

             
                  function local_tables(){
                        $.ajax({
                              type:'GET',
                              url: '/sync/tablecloud/list',
                              success:function(data) {
                                    cloud_tables_list = data
                                    loaddatatable()
                                    proccess_list()
                              }
                        })
                  }

                  function update_local_table_info(tableid,interval,date,last_sync_format_1){
                        $.ajax({
                              type:'GET',
                              url: '/sync/setup/info/cloud/update',
                              data:{
                                    id:tableid,
                                    timeinterval:interval,
                                    syncdate:date,
                                    lastsync:last_sync_format_1
                              },
                              success:function(data) {
                                   
                              }
                        })
                  }

                  function proccess_list(){
                        $.each(cloud_tables_list,function(a,b){
                              if(b.active == 1){
                                    get_last_index(b.tablename)
                              }
                        })
                  }

                  function get_last_index(tablename){
                        var check = cloud_tables_list.filter(x=>x.tablename == tablename)
                        if(check[0].create == 1){
                              $.ajax({
                                    type:'GET',
                                    url: syncsetup_all[0].localurl+'/monitoring/tablecount',
                                    data:{
                                          tablename: tablename
                                    },
                                    success:function(data) {
                                          lastindex = data[0].lastindex
                                          update_local_table_display(tablename,lastindex)
                                    },
                                    error:function() {
                                          get_updated(tablename)
                                    }
                              })
                        }else{
                              get_updated(tablename)
                        }
                  }

                  function update_local_table_display(tablename,lastindex){
                        $.ajax({
                              type:'GET',
                              url: syncsetup_all[0].cloudurl+'/monitoring/table/data',
                              data:{
                                    tablename:tablename,
                                    tableindex:lastindex
                              },
                              success:function(data) {
                                    if(data.length > 0){
                                          $('td[data-tablename="'+tablename+'"][data-type="cloudtolocal"]')[0].innerHTML = '<span class="create_process" data-tablename="'+tablename+'" data-type="cloudtolocal">0</span> / '+ data.length
                                          process_create(tablename,0,data)
                                    }else{
                                          $('td[data-tablename="'+tablename+'"][data-type="cloudtolocal"]')[0].innerHTML = '<span class="create_process" data-tablename="'+tablename+'" data-type="cloudtolocal">0</span> / '+ data.length
                                          get_updated(tablename)
                                    }
                              },
                              error:function(){
                                    $('td[data-tablename="'+tablename+'"]')[0].innerHTML = 'Error!'
                                    get_updated(tablename)
                              }
                        })
                  }

                  function process_create(tablename,process_count,createdata){
                        if(createdata.length == 0){
                              get_updated(tablename)
                              return false;
                        }
                        var b = createdata[0]
                        $.ajax({
                              type:'GET',
                              url: syncsetup_all[0].localurl+'/synchornization/insert',
                              data:{
                                    tablename: tablename,
                                    data:b
                              },
                              success:function(data) {
                                    process_count += 1
                                    $('.create_process[data-type="cloudtolocal"][data-tablename="'+tablename+'"]').text(process_count)
                                    createdata = createdata.filter(x=>x.id != b.id)
                                    process_create(tablename,process_count,createdata)
                              },
                              error:function(){
                                    process_count += 1
                                    $('.create_process[data-type="cloudtolocal"][data-tablename="'+tablename+'"]').text(process_count)
                                    createdata = createdata.filter(x=>x.id != b.id)
                                    process_create(tablename,process_count,createdata)
                              }
                        })
                  }


                  function get_updated(tablename){
                        var check = cloud_tables_list.filter(x=>x.tablename == tablename)
                        if(check[0].update == 1){
                             $.ajax({
                                   type:'GET',
                                   url: syncsetup_all[0].cloudurl+'/monitoring/table/data/updated',
                                   data:{
                                         tablename: tablename,
                                         date: check[0].syncdate
                                   },
                                   success:function(data) {
                                         updated_data = data
                                         $('td[data-type="cloudtolocal"][data-tablename="'+tablename+'"][data-process="updated"]')[0].innerHTML = '<span data-tablename="'+tablename+'" data-process="updated" data-type="cloudtolocal">0</span> / ' +data.length
                                         get_update_from_cloud(tablename,data)
                                   },
                                   error:function(xhr){
                                         $('td[data-type="cloudtolocal"][data-tablename="'+tablename+'"][data-process="updated"]')[0].innerHTML = "Error!"
                                         get_deleted(tablename)
                                   }
                             })
                       }else{
                             get_deleted(tablename)
                       }
                 }

                 function get_update_from_cloud(tablename,updated_data){
                        var check = cloud_tables_list.filter(x=>x.tablename == tablename)
                        $.ajax({
                              type:'GET',
                              url: '/sync/get/updatefromcloud',
                              data:{
                                    tablename: tablename,
                                    date: check[0].syncdate
                              },
                              success:function(data) {
                                   process_update(tablename,updated_data,data)
                              },
                              error:function(xhr){
                                    $('td[data-type="cloudtolocal"][data-tablename="'+tablename+'"][data-process="updated"]')[0].innerHTML = "Error!"
                                    get_deleted(tablename)
                              }
                        })
                 }

                 function process_update(tablename , updated_data, datafromsource){

                       if (updated_data.length == 0){
                             get_deleted(tablename)
                             return false
                       }

                       var b = updated_data[0]

                       var check = datafromsource.filter(x=>x.dataid == b.id && x.dateupdate == b.updateddatetime)

                        if (check.length > 0){
                              var temp_number = $('span[data-type="cloudtolocal"][data-tablename="'+tablename+'"][data-process="updated"]').text()
                              $('span[data-tablename="'+tablename+'"][data-process="updated"]').text( parseInt(temp_number) + 1)
                              updated_data = updated_data.filter(x=>x.id != b.id)
                              process_update(tablename,updated_data, datafromsource)
                              return false
                        }

                       $.ajax({
                             type:'GET',
                             url: syncsetup_all[0].localurl+'/synchornization/update',
                             data:{
                                   tablename: tablename,
                                   data:b
                             },
                             success:function(data) {
                                   var temp_number = $('span[data-type="cloudtolocal"][data-tablename="'+tablename+'"][data-process="updated"]').text()
                                   $('span[data-tablename="'+tablename+'"][data-process="updated"]').text( parseInt(temp_number) + 1)
                                   updated_data = updated_data.filter(x=>x.id != b.id)
                                   insert_update_from_cloud(tablename,b.id,b.updateddatetime)
                                   process_update(tablename,updated_data,datafromsource)
                             },
                             error:function(xhr){
                                    $('td[data-type="cloudtolocal"][data-tablename="'+tablename+'"][data-process="updated"]')[0].innerHTML = "Error!"
                             }
                       })
                 }

                 function insert_update_from_cloud(tablename,dataid,date){
                        $.ajax({
                             type:'GET',
                             url: 'sync/get/updatefromcloud/insert',
                             data:{
                                   tablename: tablename,
                                   date:date,
                                   dataid:dataid
                             },
                             success:function(data) {
                                  
                             }
                       })
                 }


                 function get_deleted(tablename){
                        var check = cloud_tables_list.filter(x=>x.tablename == tablename)
                        if(check[0].delete == 1){
                              $.ajax({
                                    type:'GET',
                                    url: syncsetup_all[0].cloudurl+'/monitoring/table/data/deleted',
                                    data:{
                                          tablename: tablename,
                                          date: check[0].syncdate
                                    },
                                    success:function(data) {
                                          deleted_data = data
                                          $('td[data-type="cloudtolocal"][data-tablename="'+tablename+'"][data-process="deleted"]')[0].innerHTML = '<span data-tablename="'+tablename+'" data-process="deleted" data-type="cloudtolocal">0</span> / ' +data.length
                                          get_delete_from_cloud(tablename,deleted_data)
                                    },
                                    error:function(xhr){
                                          $('td[data-type="cloudtolocal"][data-tablename="'+tablename+'"][data-process="deleted"]')[0].innerHTML = "Error!"
                                    }
                              })
                        }else{
                              process_deleted(tablename,[])
                        }
                  }

                  function get_delete_from_cloud(tablename,deleted_data){
                        var check = cloud_tables_list.filter(x=>x.tablename == tablename)
                        $.ajax({
                              type:'GET',
                              url: '/sync/get/deletefromcloud',
                              data:{
                                    tablename: tablename,
                                    date: check[0].syncdate
                              },
                              success:function(data) {
                                    process_deleted(tablename,deleted_data,data)
                              },
                              error:function(xhr){
                                    $('td[data-type="cloudtolocal"][data-tablename="'+tablename+'"][data-process="delete"]')[0].innerHTML = "Error!"
                                    get_deleted(tablename)
                              }
                        })
                  }

                  function process_deleted(tablename,deleted_data,datafromsource){
                        
                        if(deleted_data.length == 0){
                              var table_index = cloud_tables_list.findIndex(x=>x.tablename == tablename)
                              var next_sync = moment().add(cloud_tables_list[table_index].timeinterval,'minutes').format("MMM DD, YYYY hh:mm:ss A")
                              var last_sync = moment().format("MMM DD, YYYY hh:mm A")
                              var last_sync_format_1 = moment().format("YYYY-MM-DD HH:mm:ss")
                             
                              var date = moment().subtract(2, 'days').format('YYYY-MM-DD');
                              var syndate = moment().subtract(2, 'days').format('MMM DD, YYYY');

                              cloud_tables_list[table_index].lastdatesync_format2 = last_sync
                              cloud_tables_list[table_index].nextsync = next_sync
                              cloud_tables_list[table_index].syncdate_format1 = syndate
                              cloud_tables_list[table_index].syncdate = date

                              update_local_table_info(cloud_tables_list[table_index].id,cloud_tables_list[table_index].timeinterval,date,last_sync_format_1)
                              $('.next_sync[data-type="cloudtolocal"][data-tablename="'+tablename+'"]').text(next_sync)
                              $('.last_sync[data-type="cloudtolocal"][data-tablename="'+tablename+'"]').text(last_sync)
                              $('.syncdate[data-type="cloudtolocal"][data-tablename="'+tablename+'"]').text(syndate)
                              return false;
                        }
                        var b = deleted_data[0]

                        var check = datafromsource.filter(x=>x.dataid == b.id && x.dateupdate == b.deleteddatetime)

                        if (check.length > 0){
                              var temp_number = $('span[data-type="cloudtolocal"][data-tablename="'+tablename+'"][data-process="deleted"]').text()
                              $('span[data-tablename="'+tablename+'"][data-process="deleted"]').text( parseInt(temp_number) + 1)
                              deleted_data = deleted_data.filter(x=>x.id != b.id)
                              process_deleted(tablename,deleted_data, datafromsource)
                              return false
                        }

                        $.ajax({
                              type:'GET',
                              url: syncsetup_all[0].localurl+'/synchornization/delete',
                              data:{
                                    tablename: tablename,
                                    data:b
                              },
                              success:function(data) {
                                    var temp_number = $('span[data-tablename="'+tablename+'"][data-process="deleted"]').text()
                                    $('span[data-tablename="'+tablename+'"][data-process="deleted"]').text( parseInt(temp_number) + 1)
                                    deleted_data = deleted_data.filter(x=>x.id != b.id)
                                    insert_delete_from_cloud(tablename,b.id,b.deleteddatetime)
                                    process_deleted(tablename,deleted_data,datafromsource)
                              },
                              error:function(xhr){
                                    $('td[data-type="cloudtolocal"][data-tablename="'+tablename+'"][data-process="deleted"]')[0].innerHTML = "Error!"
                              }
                        })          
                  }

                  function insert_delete_from_cloud(tablename,dataid,date){
                        $.ajax({
                             type:'GET',
                             url: 'sync/get/deletefromcloud/insert',
                             data:{
                                   tablename: tablename,
                                   date:date,
                                   dataid:dataid
                             },
                             success:function(data) {
                                  
                             }
                       })
                  }

                  function loaddatatable(){

                        $("#cloud_tables").DataTable({
                              destroy: true,
                              autoWidth: false,
                              data:cloud_tables_list,
                              order: [[ 0, "asc" ]],
                              pageLength: 50,
                              columns: [
                                    { "data": "tablename" },
                                    { "data": null },
                                    { "data": null },
                                    { "data": null },
                                    { "data": null },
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
                                                            }else{
                                                                  $(td)[0].innerHTML = rowData.tablename+ ' <a href="javascript:void(0)" class="reload_info float-right" data-tablename="'+rowData.tablename+'" data-type="cloudtolocal">Reload</a>'
                                                            }
                                                      }
                                                },
                                                {
                                                      'targets': 1,
                                                      'orderable': false, 
                                                      'createdCell':  function (td, cellData, rowData, row, col) {
                                                            if(rowData.active == 0){
                                                                  $(td).addClass('bg-danger')
                                                            }
                                                            $(td).text(rowData.timeinterval)
                                                            $(td).addClass('text-center')
                                                      }
                                                },
                                                {
                                                      'targets': 2,
                                                      'orderable': false, 
                                                      'createdCell':  function (td, cellData, rowData, row, col) {
                                                            if(rowData.active == 0){
                                                                  $(td).addClass('bg-danger')
                                                            }
                                                            var text = '<span data-tablename="'+rowData.tablename+'" data-type="cloudtolocal" class="syncdate">'+rowData.syncdate_format1+'</span>'
                                                            // $(td).text(rowData.syncdate_format1)
                                                            $(td)[0].innerHTML = text
                                                            $(td).addClass('text-center')
                                                      }
                                                },
                                                {
                                                      'targets': 3,
                                                      'orderable': false, 
                                                      'createdCell':  function (td, cellData, rowData, row, col) {
                                                            if(rowData.active == 0){
                                                                  $(td).addClass('bg-danger')
                                                            }
                                                            var text = '<span data-tablename="'+rowData.tablename+'" data-type="cloudtolocal" class="last_sync">'+rowData.lastdatesync_format2+'</span>'
                                                            $(td)[0].innerHTML = text
                                                            $(td).addClass('text-center')
                                                            $(td).addClass('text-center')
                                                      }
                                                },
                                                {
                                                      'targets': 4,
                                                      'orderable': false, 
                                                      'createdCell':  function (td, cellData, rowData, row, col) {
                                                            $(td).text('')
                                                            if(rowData.create == 0){
                                                                  $(td).addClass('bg-danger')
                                                            }
                                                            else{
                                                                  
                                                                  $(td).attr('data-tablename',rowData.tablename)
                                                                  $(td).attr('data-process','created')
                                                                  $(td).text('Waiting...') 
                                                                  $(td).attr('data-type','cloudtolocal')
                                                                  $(td).addClass('text-center')
                                                            
                                                            }
                                                      }
                                                },
                                                {
                                                      'targets': 5,
                                                      'orderable': false, 
                                                      'createdCell':  function (td, cellData, rowData, row, col) {
                                                            $(td).text('')
                                                            if(rowData.update == 0){
                                                                  $(td).addClass('bg-danger')
                                                            }
                                                            else{
                                                            
                                                                  $(td).attr('data-tablename',rowData.tablename)
                                                                  $(td).attr('data-process','updated')
                                                                  $(td).attr('data-type','cloudtolocal')
                                                                  $(td).text('Waiting...') 
                                                                  $(td).addClass('text-center')
                                                            
                                                            }
                                                      }
                                                },
                                                {
                                                      'targets': 6,
                                                      'orderable': false, 
                                                      'createdCell':  function (td, cellData, rowData, row, col) {
                                                            $(td).text('')
                                                            if(rowData.delete == 0){
                                                                  $(td).addClass('bg-danger')
                                                            }
                                                            else{
                                                            
                                                                  $(td).attr('data-tablename',rowData.tablename)
                                                                  $(td).text('Waiting...') 
                                                                  $(td).addClass('text-center')
                                                                  $(td).attr('data-type','cloudtolocal')
                                                                  $(td).attr('data-process','deleted')
                                                            
                                                            }
                                                      }
                                                },
                                                {
                                                      'targets': 7,
                                                      'orderable': false, 
                                                      'createdCell':  function (td, cellData, rowData, row, col) {
                                                            if(rowData.active == 0){
                                                                  $(td).addClass('bg-danger')
                                                                        $(td).text(null)
                                                            }else{
                                                                  var text = '<span data-tablename="'+rowData.tablename+'" data-type="cloudtolocal" class="next_sync">First</span>'
                                                                  $(td)[0].innerHTML = text
                                                                  $(td).addClass('text-center')
                                                            }
                                                            
                                                      }
                                                },
                                          ]
                        })
                  }
            })
      </script>

@endsection
