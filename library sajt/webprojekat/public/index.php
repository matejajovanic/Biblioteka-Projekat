<?php

require_once __DIR__ . '/../config/config.php';

use App\Core\Router;

$router = new Router();

// Public routes
$router->get('', 'HomeController@index');
$router->get('about', 'HomeController@about');
$router->get('contact', 'HomeController@contact');
$router->get('books', 'BookController@index');
$router->get('books/search', 'BookController@search');
$router->get('books/show', 'BookController@show');
$router->get('books/popular', 'BookController@popular');
$router->get('books/newest', 'BookController@newest');

// Auth routes
$router->get('login', 'AuthController@loginForm');
$router->post('login', 'AuthController@login');
$router->get('register', 'AuthController@registerForm');
$router->post('register', 'AuthController@register');
$router->get('activate', 'AuthController@activate');
$router->get('logout', 'AuthController@logout');
$router->get('forgot-password', 'AuthController@forgotForm');
$router->post('forgot-password', 'AuthController@forgotPassword');
$router->get('reset-password', 'AuthController@resetForm');
$router->post('reset-password', 'AuthController@resetPassword');

// User routes (require login)
$router->get('profile', 'UserController@profile');
$router->post('profile/update', 'UserController@updateProfile');
$router->post('profile/send-password-code', 'UserController@sendPasswordCode');
$router->post('profile/verify-password-code', 'UserController@verifyPasswordCode');
$router->get('my-books', 'UserController@myBooks');
$router->post('user/return-book', 'UserController@returnBook');
$router->get('my-reservations', 'UserController@myReservations');
$router->post('books/reserve', 'UserController@reserve');
$router->post('books/cancel-reservation', 'UserController@cancelReservation');
$router->get('my-history', 'UserController@history');
$router->post('reviews/add', 'ReviewController@add');
$router->post('reviews/delete', 'ReviewController@delete');
$router->get('notifications', 'UserController@notifications');
$router->post('notifications/read', 'UserController@markNotificationRead');
$router->get('recommendations', 'UserController@recommendations');
$router->get('reading-progress', 'UserController@readingProgress');
$router->post('reading-progress/update', 'UserController@updateReadingProgress');
$router->post('reading-progress/delete', 'UserController@deleteReadingProgress');
$router->get('my-card', 'UserController@memberCard');

// Chat routes (user)
$router->get('chat', 'ChatController@index');
$router->post('chat/send', 'ChatController@send');
$router->get('chat/thread', 'ChatController@thread');
$router->post('chat/reply', 'ChatController@reply');

// Map route
$router->get('map', 'MapController@index');
$router->get('map/book', 'MapController@findBook');

// Book scan (QR)
$router->get('books/scan', 'BookController@scan');

// Librarian routes
$router->get('librarian', 'LibrarianController@dashboard');
$router->get('librarian/books', 'LibrarianController@books');
$router->get('librarian/books/add', 'LibrarianController@addBookForm');
$router->post('librarian/books/add', 'LibrarianController@addBook');
$router->get('librarian/books/edit', 'LibrarianController@editBookForm');
$router->post('librarian/books/edit', 'LibrarianController@editBook');
$router->post('librarian/books/delete', 'LibrarianController@deleteBook');
$router->get('librarian/books/import', 'LibrarianController@importBookForm');
$router->post('librarian/books/import', 'LibrarianController@importBook');
$router->get('librarian/loans', 'LibrarianController@loans');
$router->post('librarian/loans/issue', 'LibrarianController@issueLoan');
$router->post('librarian/loans/return', 'LibrarianController@returnBook');
$router->get('librarian/reservations', 'LibrarianController@reservations');
$router->post('librarian/reservations/confirm', 'LibrarianController@confirmReservation');
$router->post('librarian/reservations/cancel', 'LibrarianController@cancelReservation');
$router->get('librarian/members', 'LibrarianController@members');
$router->get('librarian/members/view', 'LibrarianController@viewMember');
$router->post('librarian/members/block', 'LibrarianController@blockMember');
$router->post('librarian/members/unblock', 'LibrarianController@unblockMember');
$router->get('librarian/chat', 'ChatController@librarianIndex');
$router->get('librarian/chat/thread', 'ChatController@librarianThread');
$router->post('librarian/chat/reply', 'ChatController@librarianReply');

// Admin routes
$router->get('admin', 'AdminController@dashboard');
$router->get('admin/librarians', 'AdminController@librarians');
$router->get('admin/librarians/add', 'AdminController@addLibrarianForm');
$router->post('admin/librarians/add', 'AdminController@addLibrarian');
$router->post('admin/librarians/deactivate', 'AdminController@deactivateLibrarian');
$router->post('admin/librarians/activate', 'AdminController@activateLibrarian');
$router->get('admin/statistics', 'AdminController@statistics');
$router->get('admin/settings', 'AdminController@settings');
$router->post('admin/settings', 'AdminController@updateSettings');

// API routes (for AJAX)
$router->get('api/books/search', 'ApiController@searchBooks');
$router->get('api/google-books', 'ApiController@googleBooks');
$router->get('api/notifications/count', 'ApiController@notificationCount');

$router->dispatch();
