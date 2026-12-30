<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It is a breeze. Simply tell Lumen the URIs it should respond to
| and give it the Closure to call when that URI is requested.
|
*/

$router->get('/', function () {
    return redirect('/login');
});

$router->get('/login', 'AuthController@showLogin');
$router->post('/login', 'AuthController@login');
$router->post('/logout', 'AuthController@logout');

$router->group(['middleware' => 'auth.simple'], function () use ($router) {
    $router->get('/employees', 'EmployeeController@index');
    $router->get('/employees/create', 'EmployeeController@create');
    $router->post('/employees', 'EmployeeController@store');
    $router->get('/employees/{id}', 'EmployeeController@show');
    $router->get('/employees/{id}/edit', 'EmployeeController@edit');
    $router->put('/employees/{id}', 'EmployeeController@update');
    $router->delete('/employees/{id}', 'EmployeeController@destroy');
});
