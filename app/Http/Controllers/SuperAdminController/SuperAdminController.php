<?php

namespace App\Http\Controllers\SuperAdminController;

use Illuminate\Http\Request;
use DB;

class SuperAdminController extends \App\Http\Controllers\Controller
{

    public function syncsetup(){
      return view('pages.monitoring.pages.setup');
    }

    public static function update_info_local(Request $request){

      try{
        $id = $request->get('id');
        $timeinterval = $request->get('timeinterval');
        $date = $request->get('syncdate');
        $lastsync = $request->get('lastsync');
  
        DB::table('table_local')
          ->where('id',$id)
          ->update([
                'timeinterval'=>$timeinterval,
                'syncdate'=>$date,
                'lastdatesync'=>$lastsync,
          ]);  

        return array((object)[
          'status'=>1,
          'message'=>'Table Updated!'
        ]);

      }catch(\Exception $e){
        return array((object)[
          'status'=>0,
          'message'=>'Something went wrong!'
        ]);
      }
     
    }

    public static function update_info_cloud(Request $request){

      try{
        $id = $request->get('id');
        $timeinterval = $request->get('timeinterval');
        $date = $request->get('syncdate');
        $lastsync = $request->get('lastsync');
  
        DB::table('table_cloud')
          ->where('id',$id)
          ->update([
                'timeinterval'=>$timeinterval,
                'syncdate'=>$date,
                'lastdatesync'=>$lastsync,
          ]);  

        return array((object)[
          'status'=>1,
          'message'=>'Table Updated!'
        ]);

      }catch(\Exception $e){
        return array((object)[
          'status'=>0,
          'message'=>'Something went wrong!'
        ]);
      }
     
    }

    public static function get_update_from_local(Request $request){
      $tablename = $request->get('tablename');
      $date = $request->get('date');

      $dateto =  \Carbon\Carbon::now('Asia/Manila')->isoFormat('YYYY-MM-DD HH:mm:ss');
      $datefrom = \Carbon\Carbon::create($date)->isoFormat('YYYY-MM-DD HH:mm:ss');

      $table_data = DB::table('update_from_local')
                  ->where('table',$tablename)
                  ->whereBetween('dateupdate', [$datefrom, $dateto])
                  ->get();

      return  $table_data;
    }

    public static function insert_update_from_local(Request $request){

      $tablename = $request->get('tablename');
      $date = $request->get('date');
      $dataid = $request->get('dataid');
      
      $check_if_exist = DB::table('update_from_local')
                          ->where('table',$tablename)
                          ->where('dataid',$dataid)
                          ->first();

      if(isset($check_if_exist->id)){

        $table_data = DB::table('update_from_local')
                            ->where('id',$check_if_exist->id)
                            ->update([
                              'dateupdate'=>$date,
                            ]);

      }else{

        $table_data = DB::table('update_from_local')
                            ->insert([
                              'table'=>$tablename,
                              'dateupdate'=>$date,
                              'dataid'=>$dataid
                            ]);
      }

    }

    public static function get_update_from_cloud(Request $request){
      $tablename = $request->get('tablename');
      $date = $request->get('date');

      $dateto =  \Carbon\Carbon::now('Asia/Manila')->isoFormat('YYYY-MM-DD HH:mm:ss');
      $datefrom = \Carbon\Carbon::create($date)->isoFormat('YYYY-MM-DD HH:mm:ss');

      $table_data = DB::table('update_from_cloud')
                  ->where('table',$tablename)
                  ->whereBetween('dateupdate', [$datefrom, $dateto])
                  ->get();

      return  $table_data;
    }

    public static function insert_update_from_cloud(Request $request){

      $tablename = $request->get('tablename');
      $date = $request->get('date');
      $dataid = $request->get('dataid');
      
      $check_if_exist = DB::table('update_from_cloud')
                          ->where('table',$tablename)
                          ->where('dataid',$dataid)
                          ->first();

      if(isset($check_if_exist->id)){

        $table_data = DB::table('update_from_cloud')
                            ->where('id',$check_if_exist->id)
                            ->update([
                              'dateupdate'=>$date,
                            ]);

      }else{

        $table_data = DB::table('update_from_cloud')
                            ->insert([
                              'table'=>$tablename,
                              'dateupdate'=>$date,
                              'dataid'=>$dataid
                            ]);
      }

    }

    public static function get_delete_from_local(Request $request){
      $tablename = $request->get('tablename');
      $date = $request->get('date');

      $dateto =  \Carbon\Carbon::now('Asia/Manila')->isoFormat('YYYY-MM-DD HH:mm:ss');
      $datefrom = \Carbon\Carbon::create($date)->isoFormat('YYYY-MM-DD HH:mm:ss');

      $table_data = DB::table('delete_from_local')
                  ->where('table',$tablename)
                  ->whereBetween('dateupdate', [$datefrom, $dateto])
                  ->get();

      return  $table_data;
    }

    public static function insert_delete_from_local(Request $request){

      $tablename = $request->get('tablename');
      $date = $request->get('date');
      $dataid = $request->get('dataid');
      
      $check_if_exist = DB::table('delete_from_local')
                          ->where('table',$tablename)
                          ->where('dataid',$dataid)
                          ->first();

      if(isset($check_if_exist->id)){

        $table_data = DB::table('delete_from_local')
                            ->where('id',$check_if_exist->id)
                            ->update([
                              'dateupdate'=>$date,
                            ]);

      }else{

        $table_data = DB::table('delete_from_local')
                            ->insert([
                              'table'=>$tablename,
                              'dateupdate'=>$date,
                              'dataid'=>$dataid
                            ]);
      }

    }

    public static function get_delete_from_cloud(Request $request){
      $tablename = $request->get('tablename');
      $date = $request->get('date');

      $dateto =  \Carbon\Carbon::now('Asia/Manila')->isoFormat('YYYY-MM-DD HH:mm:ss');
      $datefrom = \Carbon\Carbon::create($date)->isoFormat('YYYY-MM-DD HH:mm:ss');

      $table_data = DB::table('delete_from_cloud')
                  ->where('table',$tablename)
                  ->whereBetween('dateupdate', [$datefrom, $dateto])
                  ->get();

      return  $table_data;
    }

    public static function insert_delete_from_cloud(Request $request){

      $tablename = $request->get('tablename');
      $date = $request->get('date');
      $dataid = $request->get('dataid');
      
      $check_if_exist = DB::table('delete_from_cloud')
                          ->where('table',$tablename)
                          ->where('dataid',$dataid)
                          ->first();

      if(isset($check_if_exist->id)){

        $table_data = DB::table('delete_from_cloud')
                            ->where('id',$check_if_exist->id)
                            ->update([
                              'dateupdate'=>$date,
                            ]);

      }else{

        $table_data = DB::table('delete_from_cloud')
                            ->insert([
                              'table'=>$tablename,
                              'dateupdate'=>$date,
                              'dataid'=>$dataid
                            ]);
      }

    }

    public function syncsetup_list (Request $request){
      return \App\Models\SyncSetup\SyncSetupData::syncsetup_list();
    }
    public function syncsetup_create (Request $request){
      $localurl = $request->get('localurl');
      $cloudurl = $request->get('cloudurl');
      $timeinterval = $request->get('timeinterval');
      $syncdate = $request->get('syncdate');
      $issyncdate = $request->get('issyncdate');
      return \App\Models\SyncSetup\SyncSetupProcess::syncsetup_create($localurl,$cloudurl,$timeinterval,$syncdate,$issyncdate);
    }
    public function syncsetup_update (Request $request){
      $localurl = $request->get('localurl');
      $cloudurl = $request->get('cloudurl');
      $syncsetupid = $request->get('syncsetupid');
      $timeinterval = $request->get('timeinterval');
      $syncdate = $request->get('syncdate');
      $issyncdate = $request->get('issyncdate');
      return \App\Models\SyncSetup\SyncSetupProcess::syncsetup_update($syncsetupid,$localurl,$cloudurl,$timeinterval,$syncdate,$issyncdate);
    }
    public function syncsetup_delete (Request $request){
      $syncsetupid = $request->get('syncsetupid');
      return \App\Models\SyncSetup\SyncSetupProcess::syncsetup_delete($syncsetupid);
    }
      
    //table local
    public function tablelocal(){
      return view('pages.monitoring.pages.tablelocal');
    }
    public function tablelocal_list (Request $request){
      return \App\Models\Table\TableLocalData::table_list();
    }
    public function tablelocal_create (Request $request){
      $tablename = $request->get('tablename');
      return \App\Models\Table\TableLocalProcess::table_create($tablename);
    }
    public function tablelocal_remove (Request $request){
      $tableid = $request->get('tableid');
      return \App\Models\Table\TableLocalProcess::table_remove($tableid);
    }
    public function tablelocal_update_active (Request $request){
      $tableid = $request->get('tableid');
      $status = $request->get('status');
      return \App\Models\Table\TableLocalProcess::table_update_active($tableid,$status);
    }
    public function tablelocal_update_create (Request $request){
      $tableid = $request->get('tableid');
      $status = $request->get('status');
      return \App\Models\Table\TableLocalProcess::table_update_create($tableid,$status);
    }
    public function tablelocal_update_update (Request $request){
      $tableid = $request->get('tableid');
      $status = $request->get('status');
      return \App\Models\Table\TableLocalProcess::table_update_update($tableid,$status);
    }
    public function tablelocal_update_delete (Request $request){
      $tableid = $request->get('tableid');
      $status = $request->get('status');
      return \App\Models\Table\TableLocalProcess::table_update_delete($tableid,$status);
    }


    //table cloud
    public function tablecloud(){
      return view('pages.monitoring.pages.tablecloud');
    }
    public function tablecloud_list (Request $request){
      return \App\Models\Table\TableCloudData::table_list();
    }
    public function tablecloud_create (Request $request){
      $tablename = $request->get('tablename');
      return \App\Models\Table\TableCloudProcess::table_create($tablename);
    }
    public function tablecloud_remove (Request $request){
      $tableid = $request->get('tableid');
      return \App\Models\Table\TableCloudProcess::table_remove($tableid);
    }
    public function tablecloud_update_active (Request $request){
      $tableid = $request->get('tableid');
      $status = $request->get('status');
      return \App\Models\Table\TableCloudProcess::table_update_active($tableid,$status);
    }
    public function tablecloud_update_create (Request $request){
      $tableid = $request->get('tableid');
      $status = $request->get('status');
      return \App\Models\Table\TableCloudProcess::table_update_create($tableid,$status);
    }
    public function tablecloud_update_update (Request $request){
      $tableid = $request->get('tableid');
      $status = $request->get('status');
      return \App\Models\Table\TableCloudProcess::table_update_update($tableid,$status);
    }
    public function tablecloud_update_delete (Request $request){
      $tableid = $request->get('tableid');
      $status = $request->get('status');
      return \App\Models\Table\TableCloudProcess::table_update_delete($tableid,$status);
    }

    public function time(){

      return \Carbon\Carbon::now('Asia/Manila')->isoFormat('MMM DD, YYYY hh:mm:ss');

    }
    
}
