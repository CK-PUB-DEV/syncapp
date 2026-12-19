<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('pages.monitoring.home');
});

Route::get('/runsync', function () {
    return view('pages.monitoring.runsync');
});

Route::view('/runsyncv2', 'pages.monitoring.runsyncv2');


Route::get('/school/list', 'SuperAdminController\SuperAdminController@schooollist')->name('schooollist');

Route::get('/sync/get/updatefromlocal', 'SuperAdminController\SuperAdminController@get_update_from_local')->name('get_update_from_local');
Route::get('/sync/get/updatefromlocal/insert', 'SuperAdminController\SuperAdminController@insert_update_from_local')->name('insert_update_from_local');


Route::get('/sync/get/deletefromlocal', 'SuperAdminController\SuperAdminController@get_delete_from_local')->name('get_delete_from_local');
Route::get('/sync/get/deletefromlocal/insert', 'SuperAdminController\SuperAdminController@insert_delete_from_local')->name('insert_delete_from_local');



Route::get('/sync/get/updatefromcloud', 'SuperAdminController\SuperAdminController@get_update_from_cloud')->name('get_update_from_cloud');
Route::get('/sync/get/updatefromcloud/insert', 'SuperAdminController\SuperAdminController@insert_update_from_cloud')->name('insert_update_from_cloud');


Route::get('/sync/get/deletefromcloud', 'SuperAdminController\SuperAdminController@get_delete_from_cloud')->name('get_delete_from_cloud');
Route::get('/sync/get/deletefromcloud/insert', 'SuperAdminController\SuperAdminController@insert_delete_from_cloud')->name('insert_delete_from_cloud');


Route::get('/sync/setup', 'SuperAdminController\SuperAdminController@syncsetup')->name('syncsetup');
Route::get('/sync/setup/info/local/update', 'SuperAdminController\SuperAdminController@update_info_local')->name('update_info_local');
Route::get('/sync/setup/info/cloud/update', 'SuperAdminController\SuperAdminController@update_info_cloud')->name('update_info_cloud');
Route::get('/sync/setup/list', 'SuperAdminController\SuperAdminController@syncsetup_list')->name('syncsetup');
Route::get('/sync/setup/create', 'SuperAdminController\SuperAdminController@syncsetup_create')->name('syncsetup');
Route::get('/sync/setup/update', 'SuperAdminController\SuperAdminController@syncsetup_update')->name('syncsetup');
Route::get('/sync/setup/delete', 'SuperAdminController\SuperAdminController@syncsetup_delete')->name('syncsetup');

//local tables
Route::get('/sync/tablelocal', 'SuperAdminController\SuperAdminController@tablelocal')->name('tablelocal');

Route::get('/sync/tablelocal/list', 'SuperAdminController\SuperAdminController@tablelocal_list')->name('tablelocal_list');
Route::get('/sync/tablelocal/create', 'SuperAdminController\SuperAdminController@tablelocal_create')->name('tablelocal_create');
Route::get('/sync/tablelocal/remove', 'SuperAdminController\SuperAdminController@tablelocal_remove')->name('tablelocal_remove');
Route::get('/sync/tablelocal/update/active', 'SuperAdminController\SuperAdminController@tablelocal_update_active')->name('tablelocal_update_active');
Route::get('/sync/tablelocal/update/create', 'SuperAdminController\SuperAdminController@tablelocal_update_create')->name('tablelocal_update_create');
Route::get('/sync/tablelocal/update/update', 'SuperAdminController\SuperAdminController@tablelocal_update_update')->name('tablelocal_update_update');
Route::get('/sync/tablelocal/update/delete', 'SuperAdminController\SuperAdminController@tablelocal_update_delete')->name('tablelocal_update_delete');

//cloud tables
Route::get('/sync/tablecloud', 'SuperAdminController\SuperAdminController@tablecloud')->name('tablecloud');
Route::get('/sync/tablecloud/list', 'SuperAdminController\SuperAdminController@tablecloud_list')->name('tablecloud_list');
Route::get('/sync/tablecloud/create', 'SuperAdminController\SuperAdminController@tablecloud_create')->name('tablecloud_create');
Route::get('/sync/tablecloud/remove', 'SuperAdminController\SuperAdminController@tablecloud_remove')->name('tablecloud_remove');
Route::get('/sync/tablecloud/update/active', 'SuperAdminController\SuperAdminController@tablecloud_update_active')->name('tablecloud_update_active');
Route::get('/sync/tablecloud/update/create', 'SuperAdminController\SuperAdminController@tablecloud_update_create')->name('tablecloud_update_create');
Route::get('/sync/tablecloud/update/update', 'SuperAdminController\SuperAdminController@tablecloud_update_update')->name('tablecloud_update_update');
Route::get('/sync/tablecloud/update/delete', 'SuperAdminController\SuperAdminController@tablecloud_update_delete')->name('tablecloud_update_delete');



Route::get('/time', 'SuperAdminController\SuperAdminController@time')->name('time');

// Cloud sync calls with the shared key added on the server (only when FNS_SYNC_KEY is set in .env; see config/synckey.php).
Route::match(['get', 'post'], '/cloud-proxy/{path}', 'CloudSyncProxyController@forward')
    ->where('path', '(synchornization|monitoring|financesync)(/.*)?')
    ->name('cloud_sync_proxy');
Auth::routes();







