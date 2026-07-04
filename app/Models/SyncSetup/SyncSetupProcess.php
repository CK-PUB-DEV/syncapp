<?php

namespace App\Models\SyncSetup;
use DB;

use Illuminate\Database\Eloquent\Model;

class SyncSetupProcess extends Model
{

      public static function syncsetup_create($localurl = null,$cloudurl = null, $timeinterval = null, $syncdate = null, $issyncdate = 0){
            
            try{

                  $teacherid = DB::table('setup')
                        ->insertGetId([
                              'localurl'=>$localurl,
                              'cloudurl'=>$cloudurl,
                              'timeinterval'=>$timeinterval,
                              'syncdate'=>$syncdate,
                              'issyncdate'=>$issyncdate
                        ]);  
                 
                        
                  return array((object)[
                        'status'=>1,
                        'message'=>'Created Successfully!',
                        'id'=>$teacherid
                  ]);

            }
            catch(\Exception $e){

             

                  return array((object)[
                        'status'=>0,
                        'message'=>'Something went wrong!'
                  ]);

            }
           

      }

      public static function syncsetup_update($syncsetupid = null,$localurl = null,$cloudurl = null, $timeinterval = null, $syncdate = null, $issyncdate = 0){

            try{

                  DB::table('setup')  
                        ->where('id',$syncsetupid)
                        ->take(1)
                        ->update([
                              'localurl'=>$localurl,
                              'cloudurl'=>$cloudurl,
                              'timeinterval'=>$timeinterval,
                              'syncdate'=>$syncdate,
                              'issyncdate'=>$issyncdate
                        ]);  

                  return array((object)[
                        'status'=>1,
                        'message'=>'Updated Successfully!'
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

      public static function syncsetup_delete($syncsetupid = null){

            try{
                  DB::table('setup')  
                        ->where('id',$syncsetupid)
                        ->take(1)
                        ->where('deleted',0)
                        ->update([
                              'deleted'=>1,
                              'updatedby'=>auth()->user()->id,
                              'updateddatetime'=>\Carbon\Carbon::now('Asia/Manila')
                        ]);

                  return array((object)[
                        'status'=>1,
                        'message'=>'Deleted Successfully!'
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
