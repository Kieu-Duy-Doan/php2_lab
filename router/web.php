<?php

use App\Controllers\CategoryController;
use App\Controllers\CustomerController;
use Bramus\Router\Router;

$router = new Router();

// Customers
$router->get('customers', CustomerController::class . '@getAllCustomers');
$router->get('customer/show/{id}', CustomerController::class . '@getCustomerById');
$router->get('customer/create', CustomerController::class . '@showCreateView');
$router->get('customer/edit/{id}', CustomerController::class . '@showEditView');

$router->post('customer/store', CustomerController::class . '@storeCustomer');
$router->post('customer/update', CustomerController::class . '@updateCustomer');

$router->get('customer/delete/{id}', CustomerController::class . '@deleteCustomer');

// Customers
$router->get('categories', CategoryController::class . '@getAllCategories');
$router->get('category/show/{id}', CategoryController::class . '@showDetailCategory');
$router->get('category/create', CategoryController::class . '@showCreateView');
$router->get('category/edit/{id}', CategoryController::class . '@showEditView');

$router->post('category/store', CategoryController::class . '@storeCategory');
$router->post('category/update', CategoryController::class . '@updateCategory');

$router->get('category/delete/{id}', CategoryController::class . '@deleteCategory');


$router->run();
