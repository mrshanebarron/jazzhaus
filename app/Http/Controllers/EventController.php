<?php

namespace App\Http\Controllers;

class EventController extends Controller
{
    private function allEvents()
    {
        return [
            ['id'=>1,'title'=>'Marcus Miller Quartet','subtitle'=>'An evening of funk-infused jazz','date'=>'Fri, Feb 21, 2026','time'=>'9:00 PM','doors'=>'8:00 PM','genre'=>'Funk Jazz','price'=>45,'vip_price'=>85,'capacity'=>120,'sold'=>86,'artists'=>['Marcus Miller — Bass','Leo Genovese — Keys','Alex Bailey — Drums','Adam Agati — Guitar'],'description'=>'Grammy-winning bassist Marcus Miller brings his legendary quartet to JazzHaus for an unforgettable night of funk, soul, and jazz fusion. Known for his work with Miles Davis and his own groundbreaking albums, Miller delivers performances that are equal parts technical mastery and pure groove.'],
            ['id'=>2,'title'=>'Nina Simone Tribute Night','subtitle'=>'A celebration of the High Priestess of Soul','date'=>'Sat, Feb 22, 2026','time'=>'8:30 PM','doors'=>'7:30 PM','genre'=>'Vocal Jazz','price'=>55,'vip_price'=>95,'capacity'=>120,'sold'=>107,'artists'=>['Samara Joy — Vocals','Sullivan Fortner — Piano','David Wong — Bass','Kyle Poole — Drums'],'description'=>'Rising star Samara Joy leads a world-class ensemble through the timeless catalogue of Nina Simone. From "Feeling Good" to "I Put a Spell on You," this tribute captures the raw emotion and revolutionary spirit that made Simone one of the greatest artists of the 20th century.'],
            ['id'=>3,'title'=>'The Swiss Jazz Collective','subtitle'=>'Zurich\'s finest contemporary jazz ensemble','date'=>'Thu, Feb 27, 2026','time'=>'9:00 PM','doors'=>'8:00 PM','genre'=>'Contemporary Jazz','price'=>35,'vip_price'=>65,'capacity'=>120,'sold'=>54,'artists'=>['Thierry Lang — Piano','Heiri Känzig — Bass','Marcel Papaux — Drums','Domenic Landolf — Saxophone'],'description'=>'The Swiss Jazz Collective brings together four of Switzerland\'s most acclaimed jazz musicians for an evening of original compositions and reimagined standards. Their sound bridges European classical traditions with American jazz, creating something uniquely captivating.'],
            ['id'=>4,'title'=>'Late Night Jam Session','subtitle'=>'Bring your instrument, bring your soul','date'=>'Fri, Feb 28, 2026','time'=>'11:00 PM','doors'=>'10:30 PM','genre'=>'Free Jazz','price'=>20,'vip_price'=>null,'capacity'=>120,'sold'=>36,'artists'=>['House Band: JazzHaus Trio','Open Stage — All Welcome'],'description'=>'Our legendary late-night jam sessions are where magic happens. The JazzHaus Trio lays down the groove, and then the stage opens to anyone brave enough to sit in. From seasoned pros to passionate amateurs, every session brings surprises.'],
            ['id'=>5,'title'=>'Django Reinhardt Anniversary','subtitle'=>'Gypsy jazz at its finest','date'=>'Sat, Mar 1, 2026','time'=>'8:00 PM','doors'=>'7:00 PM','genre'=>'Gypsy Jazz','price'=>50,'vip_price'=>90,'capacity'=>120,'sold'=>68,'artists'=>['Stochelo Rosenberg — Guitar','Tim Kliphuis — Violin','Mozes Rosenberg — Guitar','Nous\'che Rosenberg — Bass'],'description'=>'Celebrating the birthday of the legendary Django Reinhardt with an evening of authentic gypsy jazz. The Rosenberg Trio, direct descendants of Django\'s musical lineage, bring their fiery virtuosity to our intimate stage.'],
            ['id'=>6,'title'=>'Blue Note Sunday Brunch','subtitle'=>'Jazz, champagne, and a lazy Sunday','date'=>'Sun, Mar 2, 2026','time'=>'11:00 AM','doors'=>'10:30 AM','genre'=>'Cool Jazz','price'=>65,'vip_price'=>null,'capacity'=>80,'sold'=>52,'artists'=>['Ella Ronen — Vocals','Joel Holmes — Piano','Live Cooking Station'],'description'=>'Our monthly Sunday brunch combines live cool jazz with a curated brunch menu featuring Swiss and Mediterranean flavors. Includes one glass of champagne and access to the live cooking station. Reservations essential.'],
        ];
    }

    public function index()
    {
        $events = $this->allEvents();
        $genres = ['All','Funk Jazz','Vocal Jazz','Contemporary Jazz','Free Jazz','Gypsy Jazz','Cool Jazz'];
        return view('events.index', compact('events', 'genres'));
    }

    public function show($id)
    {
        $events = $this->allEvents();
        $event = collect($events)->firstWhere('id', (int)$id) ?? $events[0];
        $related = collect($events)->where('id', '!=', $event['id'])->take(3)->values()->all();
        return view('events.show', compact('event', 'related'));
    }

    public function checkout($id)
    {
        $events = $this->allEvents();
        $event = collect($events)->firstWhere('id', (int)$id) ?? $events[0];
        return view('events.checkout', compact('event'));
    }

    public function confirmation($id)
    {
        $events = $this->allEvents();
        $event = collect($events)->firstWhere('id', (int)$id) ?? $events[0];
        $booking = ['ref'=>'JH-'.strtoupper(substr(md5($id.now()), 0, 8)),'tickets'=>2,'total'=>$event['price']*2,'name'=>'Thomas Weber'];
        return view('events.confirmation', compact('event', 'booking'));
    }
}
