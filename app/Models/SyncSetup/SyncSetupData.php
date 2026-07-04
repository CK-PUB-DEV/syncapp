<?php

namespace App\Models\SyncSetup;
use DB;

use Illuminate\Database\Eloquent\Model;

class SyncSetupData extends Model
{

      public static function syncsetup_list(){

            $syncsetuplist = DB::table('setup')->where('deleted',0)->take(1)->get();

            if($syncsetuplist[0]->syncdate != null){
                  $syncsetuplist[0]->date = \Carbon\Carbon::create($syncsetuplist[0]->syncdate)->isoFormat('YYYY-MM-DD');
                  $syncsetuplist[0]->time = \Carbon\Carbon::create($syncsetuplist[0]->syncdate)->isoFormat('HH:mm:ss');
            }
           

            return $syncsetuplist;

      }


      
}
