<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Myerscode\Laravel\SubRequest\SubRequest;

class HomeController extends Controller
{
    public function index()
    {
        $services = $this->subGet('/api/services');
        $portfolios = $this->subGet('/api/portfolios');
        $testimonials = $this->subGet('/api/testimonials');
        $blogs = $this->subGet('/api/blogs');
        $siteSettings = $this->subGet('/api/site-settings');

        $statsBanner = $this->subGet('/api/stats', ['group' => 'banner']);
        $statsBottom = $this->subGet('/api/stats', ['group' => 'bottom']);

        return view('client.home', compact(
            'services',
            'portfolios',
            'testimonials',
            'blogs',
            'statsBanner',
            'statsBottom',
            'siteSettings'
        ));
    }

    private function subGet(string $uri, array $input = []): array
    {
        $response = SubRequest::get($uri, $input);

        return json_decode($response->getContent(), true) ?? [];
    }
}
