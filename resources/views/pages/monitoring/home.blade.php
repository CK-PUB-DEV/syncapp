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
<div class="container-fluid">
      <div class="row">
            <div class="col-md-6">
                  <div class="card">
                        <div class="card-header">
                          <h3 class="card-title"><b>Setup</b></h3>
                        </div>
                        <div class="card-body p-0">
                          <ul class="products-list product-list-in-card pl-2 pr-2">
                            <li class="item">
                              <div class="product-img" id="cloud_picurl">
                              </div>
                              <div class="product-info">
                                <a href="javascript:void(0)" class="product-title">Cloud Url
                                  <span class="badge badge-primary float-right" id="last_date_sync_cloud"></span></a>
                                <span class="product-description" id="label_cloudurl">
                                </span>
                              </div>
                            </li>
                            <li class="item">
                              <div class="product-img" id="local_picurl">
                                
                              </div>
                              <div class="product-info">
                                <a href="javascript:void(0)" class="product-title">Local Url
                                  <span class="badge badge-primary float-right" id="last_date_sync_local"></span></a>
                                <span class="product-description" id="label_localurl">
                                </span>
                              </div>
                            </li>
                            <li class="item">
                              <div class="product-info">
                                <a href="javascript:void(0)" class="product-title">Time Interval (Minute)
                                  <span class="badge badge-warning float-right" ></span></a>
                                <span class="product-description" id="label_timeinterval">
                                </span>
                              </div>
                            </li>
                          </ul>
                        </div>
                  </div>
            </div>
         
            <div class="col-md-6">
              <div class="card">
                <div class="card-header">
                      <div class="row">
                            <div class="col-md-6">
                                  <h3 class="card-title"><b>Table Different</b></h3>
                            </div>
                            <div class="col-md-6 text-right">
                              <span class="badge badge-warning" id="table_diff_process">Processing...</span>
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
                var table_diff = []
                var syncsetup_all = []
                datatable_tablediff()

                function get_setup(){
                    $.ajax({
                          type:'GET',
                          url: '/sync/setup/list',
                          success:function(data) {
                                syncsetup_all = data
                                if(data.length == 0){
                                    
                                }
                                else{
                                  get_local_image()
                                  get_cloud_image()
                                  last_date_sync_local()
                                  last_date_sync_cloud()
                                      get_table()
                                      $('#label_cloudurl').text(data[0].cloudurl)
                                      $('#label_localurl').text(data[0].localurl)
                                      $('#label_timeinterval').text(data[0].timeinterval + ' minute')
                                  
                                }
                          }
                    })
                }
                
                function get_local_image(){
                    $.ajax({
                            type:'GET',
                            url: syncsetup_all[0].localurl+'/monitoring/get/picurl',
                            success:function(data) {
                              $('#local_picurl').append('<img  alt="picurl" class="img-size-50" src="'+syncsetup_all[0].localurl+'/'+data+'?random="'+new Date().getTime()+'">')
                            }
                      })
                }

                function get_cloud_image(){
                    $.ajax({
                            type:'GET',
                            url: syncsetup_all[0].cloudurl+'/monitoring/get/picurl',
                            success:function(data) {
                              $('#cloud_picurl').append('<img  alt="picurl" class="img-size-50" src="'+syncsetup_all[0].cloudurl+'/'+data+'?random="'+new Date().getTime()+'">')
                            }
                      })
                }

                function last_date_sync_local(){
                    $.ajax({
                            type:'GET',
                            url: syncsetup_all[0].localurl+'/monitoring/get/lastdatesync',
                            success:function(data) {
                              $('#last_date_sync_local').text(data[0].lastsyncformat2)
                            }
                      })
                }

                function last_date_sync_cloud(){
                    $.ajax({
                            type:'GET',
                            url: syncsetup_all[0].cloudurl+'/monitoring/get/lastdatesync',
                            success:function(data) {
                              $('#last_date_sync_cloud').text(data[0].lastsyncformat2)
                            }
                      })
                }




                function get_table(){
                  
                        $.ajax({
                              type:'GET',
                              url: '/sync/tablelocal/list',
                              success:function(data) {
                                    table_diff = data
                                    $.each(table_diff,function(a,b){b.status = true})
                                    get_tablediff()
                              }
                        })
                  }


                function get_tablediff(){
                       

                       if(table_diff.filter(x=>x.status == true).length == 0){
                             datatable_tablediff()
                             $('#table_diff_process').text('Complete')
                             $('#table_diff_process').removeClass('badge-warning')
                             $('#table_diff_process').addClass('badge-success')
                             return false
                       }else{
                             $('#table_diff_process').text('Processing...')
                             $('#table_diff_process').addClass('badge-warning')
                             $('#table_diff_process').removeClass('badge-success')
                       }

                       localstatus = false;
                       cloudstatus = false
                       var can_process = true;
                       $.each(table_diff, function(a,b){
                             if(can_process && b.status){
                                   $.ajax({
                                         type:'GET',
                                         url: syncsetup_all[0].localurl+'/monitoring/tablecount',
                                         data:{
                                               tablename: b.tablename
                                         },
                                         success:function(data) {
                                               b.localdata = data[0];
                                               localstatus = true
                                               checkstatus(b.tablename)
                                         },
                                         error:function() {
                                               b.localdata = {tablecount:'Error!'};
                                               localstatus = true
                                               checkstatus(b.tablename)
                                         }
                                   })

                                   $.ajax({
                                         type:'GET',
                                         url: syncsetup_all[0].cloudurl+'/monitoring/tablecount',
                                         data:{
                                               tablename: b.tablename
                                         },
                                         success:function(data) {
                                               b.clouddata = data[0];
                                               cloudstatus = true
                                               checkstatus(b.tablename)
                                         },
                                         error:function(xhr, status, error) {
                                               alertify.error(JSON.parse(xhr.responseText).error);
                                               b.clouddata = {tablecount:'Error!'};
                                               cloudstatus = true
                                               checkstatus(b.tablename)
                                         }
                                   })
                                   can_process = false
                             }
                       })
                 }

                 function checkstatus(tablename = null){
                        if(localstatus && cloudstatus){
                              var table_diff_index= table_diff.findIndex(x => x.tablename == tablename)
                              table_diff[table_diff_index].status = false
                              get_tablediff()
                        }
                  }


                function datatable_tablediff(){

                  $("#local_tables_diff").DataTable({
                        destroy: true,
                        data:table_diff,
                        order: [[ 1, "asc" ]],
                        pageLength: 50,
                        lengthChange: false,
                        columns: [
                              { "data": "tablename" },
                              { "data": null },
                              { "data": null },
                        ],
                        columnDefs: [
                                      {
                                            'targets': 0,
                                            'orderable': true, 
                                            'createdCell':  function (td, cellData, rowData, row, col) {
                                              $(td).attr('data-tablename',rowData.tablename)
                                            }
                                      },
                                      {
                                            'targets': 1,
                                            'orderable': true, 
                                            'createdCell':  function (td, cellData, rowData, row, col) {
                                                  try {
                                                        $(td).attr('data-tablename',rowData.tablename)
                                                        $(td).text(rowData.localdata.tablecount)
                                                  } catch (error) {
                                                        $(td).text('')
                                                  }
                                            }
                                      },
                                      {
                                            'targets': 2,
                                            'orderable': true, 
                                            'createdCell':  function (td, cellData, rowData, row, col) {
                                                  try {
                                                        $(td).attr('data-tablename',rowData.tablename)
                                                        $(td).text(rowData.clouddata.tablecount)
                                                  } catch (error) {
                                                        $(td).text('')
                                                  }
                                            }
                                      },
                                          
                                    ]
                  })

                  $.each(table_diff,function(a,b){
                    console.log(b.localdata.tablecount +'-'+ b.clouddata.tablecount)
                    if(b.localdata.tablecount != b.clouddata.tablecount){
                      $('td[data-tablename="'+b.tablename+'"]').addClass('bg-danger')
                    }
                  })

                }

            })
      </script>

@endsection
