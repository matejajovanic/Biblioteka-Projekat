<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Book;
use App\Models\Setting;

class HomeController extends Controller
{
    public function index(): void
    {
        $popularBooks = Book::getPopular(8);
        $newestBooks = Book::getNewest(8);
        $settings = [
            'library_name' => Setting::get('library_name', 'Gradska biblioteka'),
            'working_hours' => Setting::get('working_hours'),
            'address' => Setting::get('address'),
        ];

        $this->view('home.index', [
            'pageTitle' => Setting::get('library_name', 'Gradska biblioteka') . ' - Početna',
            'popularBooks' => $popularBooks,
            'newestBooks' => $newestBooks,
            'settings' => $settings,
        ]);
    }

    public function about(): void
    {
        $this->view('home.about', [
            'pageTitle' => 'O biblioteci',
            'settings' => [
                'library_name' => Setting::get('library_name'),
                'working_hours' => Setting::get('working_hours'),
                'address' => Setting::get('address'),
                'phone' => Setting::get('phone'),
                'email' => Setting::get('email'),
                'membership_rules' => Setting::get('membership_rules'),
            ],
        ]);
    }

    public function contact(): void
    {
        $this->view('home.contact', [
            'pageTitle' => 'Kontakt',
            'settings' => [
                'library_name' => Setting::get('library_name'),
                'address' => Setting::get('address'),
                'phone' => Setting::get('phone'),
                'email' => Setting::get('email'),
                'working_hours' => Setting::get('working_hours'),
            ],
        ]);
    }
}
