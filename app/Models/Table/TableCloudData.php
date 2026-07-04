<?php

namespace App\Models\Table;
use DB;

use Illuminate\Database\Eloquent\Model;

class TableCloudData extends Model
{

      public static function table_list(){

            $syncsetuplist = DB::table('table_cloud')->where('deleted',0)->orderBy('tablename','asc')->get();
            foreach($syncsetuplist as $item){
                  $item->syncdate_format1 = \Carbon\Carbon::create($item->syncdate)->isoFormat('MMM DD, YYYY');
                  $item->syncdate_format2 = \Carbon\Carbon::create($item->syncdate)->isoFormat('YYYY-MM-DD');
                  $item->lastdatesync_format2 = \Carbon\Carbon::create($item->lastdatesync)->isoFormat('MMM DD, YYYY hh:MM A');
                  $item->nextsync = null;
            }
            
            return $syncsetuplist;

      }


      
}
