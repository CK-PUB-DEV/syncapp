<?php

namespace App\Models\Table;
use DB;

use Illuminate\Database\Eloquent\Model;

class TableCloudProcess extends Model
{

      public static function table_create($tablename = null){
            
            try{

                  $date = \Carbon\Carbon::now('Asia/Manila')->isoFormat('MMM DD, YYYY');

                  $check = Db::table('table_cloud')
                              ->where('tablename',$tablename)
                              ->where('deleted',0)
                              ->count();

                  if($check > 0 ){
                        return array((object)[
                              'status'=>1,
                              'message'=>'Already Exist!'
                        ]);
                  }

                  $tablename = DB::table('table_cloud')
                        ->insertGetId([
                              'active'=>1,
                              'tablename'=>$tablename,
                              'timeinterval'=>5,
                              'syncdate'=> \Carbon\Carbon::now('Asia/Manila')->isoFormat('YYYY-MM-DD')
                        ]);  

                        
                  return array((object)[
                        'status'=>1,
                        'message'=>'Created Successfully!',
                        'id'=>$tablename,
                        'timeinterval'=> 5,
                        'date'=> $date,
                        'syncdate_format1' => $date,
                        'syncdate_format2' =>\Carbon\Carbon::now('Asia/Manila')->isoFormat('YYYY-MM-DD')
                  ]);

            }
            catch(\Exception $e){

             

                  return array((object)[
                        'status'=>0,
                        'message'=>'Something went wrong!'
                  ]);

            }
           

      }

      public static function table_remove($tableid = null){
            
            try{

                  $tablename = DB::table('table_cloud')
                        ->where('deleted',0)
                        ->where('id',$tableid)
                        ->take(1)
                        ->update([
                              'deleted'=>1
                        ]);  
                 
                        
                  return array((object)[
                        'status'=>1,
                        'message'=>'Deleted Successfully!',
                        'id'=>$tablename
                  ]);

            }
            catch(\Exception $e){

             

                  return array((object)[
                        'status'=>0,
                        'message'=>'Something went wrong!'
                  ]);

            }
           

      }

      public static function table_update_active($tableid = null, $status = 0){
            
            try{

                  $tablename = DB::table('table_cloud')
                        ->where('deleted',0)
                        ->where('id',$tableid)
                        ->take(1)
                        ->update([
                              'active'=>$status
                        ]);  
                 
                        
                  return array((object)[
                        'status'=>1,
                        'message'=>'Updated Successfully!',
                        'id'=>$tablename
                  ]);

            }
            catch(\Exception $e){

                  return $e;

                  return array((object)[
                        'status'=>0,
                        'message'=>'Something went wrong!'
                  ]);

            }
           

      }


      public static function  table_update_create($tableid = null , $status = 0){
            try{

                  $tablename = DB::table('table_cloud')
                        ->where('deleted',0)
                        ->where('id',$tableid)
                        ->take(1)
                        ->update([
                              'create'=>$status
                        ]);  
                  return array((object)[
                        'status'=>1,
                        'message'=>'Updated Successfully!',
                        'id'=>$tablename
                  ]);

            }
            catch(\Exception $e){
                  return array((object)[
                        'status'=>0,
                        'message'=>'Something went wrong!'
                  ]);
            }
      }

      public static function  table_update_update($tableid = null , $status = 0){
            try{

                  $tablename = DB::table('table_cloud')
                        ->where('deleted',0)
                        ->where('id',$tableid)
                        ->take(1)
                        ->update([
                              'update'=>$status
                        ]);  
                  return array((object)[
                        'status'=>1,
                        'message'=>'Updated Successfully!',
                        'id'=>$tablename
                  ]);

            }
            catch(\Exception $e){
                  return array((object)[
                        'status'=>0,
                        'message'=>'Something went wrong!'
                  ]);
            }
      }

      public static function  table_update_delete($tableid = null , $status = 0){
            try{

                  $tablename = DB::table('table_cloud')
                        ->where('deleted',0)
                        ->where('id',$tableid)
                        ->take(1)
                        ->update([
                              'delete'=>$status
                        ]);  
                  return array((object)[
                        'status'=>1,
                        'message'=>'Updated Successfully!',
                        'id'=>$tablename
                  ]);

            }
            catch(\Exception $e){
                  return array((object)[
                        'status'=>0,
                        'message'=>'Something went wrong!'
                  ]);
            }
      }



      
}
