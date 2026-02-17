<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $upcomingEvents = [
            ['id'=>1,'title'=>'Marcus Miller Quartet','date'=>'Fri, Feb 21','time'=>'9 PM','genre'=>'Funk Jazz','price'=>45,'image'=>'saxophone','sold_pct'=>72],
            ['id'=>2,'title'=>'Nina Simone Tribute Night','date'=>'Sat, Feb 22','time'=>'8:30 PM','genre'=>'Vocal Jazz','price'=>55,'image'=>'microphone','sold_pct'=>89],
            ['id'=>3,'title'=>'The Swiss Jazz Collective','date'=>'Thu, Feb 27','time'=>'9 PM','genre'=>'Contemporary','price'=>35,'image'=>'trumpet','sold_pct'=>45],
            ['id'=>4,'title'=>'Late Night Jam Session','date'=>'Fri, Feb 28','time'=>'11 PM','genre'=>'Free Jazz','price'=>20,'image'=>'drums','sold_pct'=>30],
        ];

        $stats = ['years_open' => 12, 'shows_per_year' => 200, 'artists_hosted' => 850, 'cocktails_served' => '50K+'];

        return view('pages.home', compact('upcomingEvents', 'stats'));
    }

    public function about() { return view('pages.about'); }
    public function contact() { return view('pages.contact'); }
    public function gallery() { return view('pages.gallery'); }
}
