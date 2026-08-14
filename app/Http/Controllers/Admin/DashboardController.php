<?php

namespace App\Http\Controllers\Admin;

use Myerscode\Laravel\SubRequest\SubRequest;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $servicesResp = SubRequest::get('/api/services');
        $portfoliosResp = SubRequest::get('/api/portfolios');
        $testimonialsResp = SubRequest::get('/api/testimonials');
        $blogsResp = SubRequest::get('/api/blogs');
        $statsResp = SubRequest::get('/api/stats');
        $contactsResp = SubRequest::get('/api/contacts');
        $usersResp = SubRequest::get('/api/users');

        $counts = [
            'services'     => count(json_decode($servicesResp->getContent(), true) ?: []),
            'portfolios'   => count(json_decode($portfoliosResp->getContent(), true) ?: []),
            'testimonials' => count(json_decode($testimonialsResp->getContent(), true) ?: []),
            'blogs'        => count(json_decode($blogsResp->getContent(), true) ?: []),
            'stats'        => count(json_decode($statsResp->getContent(), true) ?: []),
            'contacts'     => count(json_decode($contactsResp->getContent(), true) ?: []),
            'users'        => count(json_decode($usersResp->getContent(), true) ?: []),
        ];

        return view('admin.dashboard', compact('counts'));
    }
}
