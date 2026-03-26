<?php

use Illuminate\Http\Request;

Route::get('employees', 'EmployeeController@index');
Route::get('employees/{id}', 'EmployeeController@show');

Route::get('positions', 'PositionController@index');
Route::get('positions/{id}', 'PositionController@show');

Route::get('departments', 'DepartmentController@index');
Route::get('departments/{id}', 'DepartmentController@show');
