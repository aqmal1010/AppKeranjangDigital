<?php
/**
 * API Routes Configuration
 * 
 * Format: method:path => Controller@method
 * Method: GET, POST, PUT, DELETE
 * Path: route path dengan parameter menggunakan {param}
 */

$routes = [
    // AUTH ROUTES
    'POST:auth/register' => 'AuthController@register',
    'POST:auth/login' => 'AuthController@login',
    'GET:auth/logout' => 'AuthController@logout',
    'GET:auth/me' => 'AuthController@getCurrentUser',
    'POST:auth/update-profile' => 'AuthController@updateProfile',
    'POST:auth/change-password' => 'AuthController@changePassword',

    // KATEGORI ROUTES
    'GET:kategori' => 'KategoriController@getAll',
    'GET:kategori/{id}' => 'KategoriController@getById',
    'POST:kategori' => 'KategoriController@create',
    'PUT:kategori/{id}' => 'KategoriController@update',
    'DELETE:kategori/{id}' => 'KategoriController@delete',

    // PRODUK ROUTES
    'GET:produk' => 'ProdukController@getAll',
    'GET:produk/{id}' => 'ProdukController@getById',
    'GET:produk/kategori/{id_kategori}' => 'ProdukController@getByKategori',
    'GET:produk/search/{keyword}' => 'ProdukController@search',
    'POST:produk' => 'ProdukController@create',
    'PUT:produk/{id}' => 'ProdukController@update',
    'DELETE:produk/{id}' => 'ProdukController@delete',

    // KERANJANG ROUTES
    'GET:keranjang' => 'KeranjangController@get',
    'POST:keranjang/add' => 'KeranjangController@addItem',
    'PUT:keranjang/item/{id_item}' => 'KeranjangController@updateItem',
    'DELETE:keranjang/item/{id_item}' => 'KeranjangController@removeItem',
    'DELETE:keranjang/clear' => 'KeranjangController@clear',

    // PESANAN ROUTES
    'GET:pesanan' => 'PesananController@getAll',
    'GET:pesanan/my-orders' => 'PesananController@getMyOrders',
    'GET:pesanan/{id}' => 'PesananController@getById',
    'GET:pesanan/status/{status}' => 'PesananController@getByStatus',
    'POST:pesanan/checkout' => 'PesananController@checkout',
    'POST:pesanan/{id}/confirm-payment' => 'PesananController@confirmPayment',
    'POST:pesanan/{id}/complete' => 'PesananController@complete',
    'POST:pesanan/{id}/cancel' => 'PesananController@cancel',
    'PUT:pesanan/{id}/status' => 'PesananController@updateStatus',

    // PENGGUNA ROUTES
    'GET:pengguna' => 'PenggunaController@getAll',
    'GET:pengguna/{id}' => 'PenggunaController@getById',
    'GET:pengguna/role/{role}' => 'PenggunaController@getByRole',
    'POST:pengguna' => 'PenggunaController@create',
    'PUT:pengguna/{id}' => 'PenggunaController@update',
    'DELETE:pengguna/{id}' => 'PenggunaController@delete',

    // PAYMENT ROUTES
    'GET:payment/pending' => 'PaymentController@getPending',
    'GET:payment/processing' => 'PaymentController@getProcessing',
    'POST:payment/{id_pesanan}/process' => 'PaymentController@processPayment',
    'POST:payment/{id_pesanan}/complete' => 'PaymentController@completePesanan',
    'GET:payment/history' => 'PaymentController@getHistory',
];

return $routes;
?>
