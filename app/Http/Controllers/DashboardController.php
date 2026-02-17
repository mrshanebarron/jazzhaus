<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'tickets_sold_mtd' => 342,
            'revenue_mtd' => 'CHF 18,450',
            'avg_occupancy' => '78%',
            'upcoming_shows' => 12,
            'pending_reservations' => 8,
            'newsletter_subs' => 2840,
        ];

        $recentSales = [
            ['event'=>'Nina Simone Tribute','qty'=>2,'total'=>'CHF 110','buyer'=>'T. Weber','time'=>'12 min ago'],
            ['event'=>'Marcus Miller Quartet','qty'=>4,'total'=>'CHF 180','buyer'=>'S. Müller','time'=>'45 min ago'],
            ['event'=>'Swiss Jazz Collective','qty'=>1,'total'=>'CHF 35','buyer'=>'L. Hofmann','time'=>'2 hours ago'],
            ['event'=>'Django Reinhardt Anniversary','qty'=>2,'total'=>'CHF 180','buyer'=>'M. Brunetti','time'=>'3 hours ago'],
            ['event'=>'Late Night Jam','qty'=>3,'total'=>'CHF 60','buyer'=>'A. Keller','time'=>'5 hours ago'],
        ];

        $weeklyRevenue = [4200,3800,5100,6200,7800,8900,5200];

        return view('admin.dashboard', compact('stats', 'recentSales', 'weeklyRevenue'));
    }

    public function events()
    {
        $events = [
            ['id'=>1,'title'=>'Marcus Miller Quartet','date'=>'Feb 21','capacity'=>120,'sold'=>86,'revenue'=>'CHF 3,870','status'=>'on_sale'],
            ['id'=>2,'title'=>'Nina Simone Tribute Night','date'=>'Feb 22','capacity'=>120,'sold'=>107,'revenue'=>'CHF 5,885','status'=>'almost_sold_out'],
            ['id'=>3,'title'=>'The Swiss Jazz Collective','date'=>'Feb 27','capacity'=>120,'sold'=>54,'revenue'=>'CHF 1,890','status'=>'on_sale'],
            ['id'=>4,'title'=>'Late Night Jam Session','date'=>'Feb 28','capacity'=>120,'sold'=>36,'revenue'=>'CHF 720','status'=>'on_sale'],
            ['id'=>5,'title'=>'Django Reinhardt Anniversary','date'=>'Mar 1','capacity'=>120,'sold'=>68,'revenue'=>'CHF 3,400','status'=>'on_sale'],
            ['id'=>6,'title'=>'Blue Note Sunday Brunch','date'=>'Mar 2','capacity'=>80,'sold'=>52,'revenue'=>'CHF 3,380','status'=>'on_sale'],
        ];
        return view('admin.events', compact('events'));
    }

    public function tickets()
    {
        $tickets = [
            ['ref'=>'JH-A3F8B2C1','event'=>'Nina Simone Tribute','buyer'=>'Thomas Weber','email'=>'t.weber@email.ch','qty'=>2,'total'=>'CHF 110','purchased'=>'Feb 17, 14:32','status'=>'confirmed'],
            ['ref'=>'JH-7D2E9A4B','event'=>'Marcus Miller Quartet','buyer'=>'Sarah Müller','email'=>'s.mueller@email.ch','qty'=>4,'total'=>'CHF 180','purchased'=>'Feb 17, 13:45','status'=>'confirmed'],
            ['ref'=>'JH-C5F1D8E3','event'=>'Swiss Jazz Collective','buyer'=>'Lukas Hofmann','email'=>'l.hofmann@email.ch','qty'=>1,'total'=>'CHF 35','purchased'=>'Feb 17, 12:01','status'=>'confirmed'],
            ['ref'=>'JH-9B3A7F6D','event'=>'Django Reinhardt','buyer'=>'Marco Brunetti','email'=>'m.brunetti@email.ch','qty'=>2,'total'=>'CHF 180','purchased'=>'Feb 17, 09:22','status'=>'confirmed'],
            ['ref'=>'JH-E4C2B8A5','event'=>'Late Night Jam','buyer'=>'Anna Keller','email'=>'a.keller@email.ch','qty'=>3,'total'=>'CHF 60','purchased'=>'Feb 16, 22:10','status'=>'confirmed'],
            ['ref'=>'JH-F7D5E1C9','event'=>'Blue Note Brunch','buyer'=>'Pierre Dumont','email'=>'p.dumont@email.ch','qty'=>2,'total'=>'CHF 130','purchased'=>'Feb 16, 18:45','status'=>'refunded'],
        ];
        return view('admin.tickets', compact('tickets'));
    }

    public function reservations()
    {
        $reservations = [
            ['id'=>1,'name'=>'Weber Party','date'=>'Feb 21','time'=>'8:00 PM','guests'=>6,'table'=>'VIP Booth 1','event'=>'Marcus Miller','phone'=>'+41 79 123 4567','status'=>'confirmed','notes'=>'Birthday celebration, need cake'],
            ['id'=>2,'name'=>'Müller','date'=>'Feb 22','time'=>'7:30 PM','guests'=>2,'table'=>'Table 12','event'=>'Nina Simone Tribute','phone'=>'+41 79 234 5678','status'=>'confirmed','notes'=>null],
            ['id'=>3,'name'=>'Corporate — UBS','date'=>'Feb 27','time'=>'7:00 PM','guests'=>12,'table'=>'Private Room','event'=>'Swiss Jazz Collective','phone'=>'+41 44 555 0000','status'=>'pending','notes'=>'Pre-dinner drinks, vegetarian options required'],
            ['id'=>4,'name'=>'Hofmann','date'=>'Feb 28','time'=>'10:30 PM','guests'=>4,'table'=>'Bar Seats','event'=>'Late Night Jam','phone'=>'+41 79 345 6789','status'=>'confirmed','notes'=>null],
            ['id'=>5,'name'=>'Date Night — Brunetti','date'=>'Mar 1','time'=>'7:00 PM','guests'=>2,'table'=>'Window Seat','event'=>'Django Reinhardt','phone'=>'+41 79 456 7890','status'=>'pending','notes'=>'Anniversary, surprise dessert'],
        ];
        return view('admin.reservations', compact('reservations'));
    }
}
