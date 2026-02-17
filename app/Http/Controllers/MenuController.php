<?php

namespace App\Http\Controllers;

class MenuController extends Controller
{
    public function index()
    {
        $cocktails = [
            ['name'=>'Miles Ahead','price'=>'CHF 18','desc'=>'Bourbon, Campari, sweet vermouth, orange zest — our signature old fashioned with a jazz twist','tag'=>'Signature'],
            ['name'=>'Blue in Green','price'=>'CHF 16','desc'=>'Gin, blue curaçao, fresh lime, elderflower tonic, butterfly pea flower ice','tag'=>'Popular'],
            ['name'=>'Coltrane Sour','price'=>'CHF 17','desc'=>'Rye whiskey, lemon, honey syrup, egg white, Angostura — smooth and complex','tag'=>null],
            ['name'=>'The Ellington','price'=>'CHF 19','desc'=>'Cognac, Grand Marnier, champagne float, gold leaf — for the sophisticated palate','tag'=>'Premium'],
            ['name'=>'Monk\'s Dream','price'=>'CHF 15','desc'=>'Dark rum, coffee liqueur, coconut cream, espresso, nutmeg — a late-night classic','tag'=>null],
            ['name'=>'Nardis','price'=>'CHF 16','desc'=>'Mezcal, Aperol, passion fruit, chili tincture — smoky and surprising','tag'=>'New'],
        ];

        $wines = [
            ['name'=>'Aigle Les Murailles','origin'=>'Vaud, Switzerland','price'=>'CHF 14 / 58','type'=>'White'],
            ['name'=>'Pinot Noir, Salgesch','origin'=>'Valais, Switzerland','price'=>'CHF 15 / 62','type'=>'Red'],
            ['name'=>'Champagne Billecart-Salmon','origin'=>'Champagne, France','price'=>'CHF 22 / 95','type'=>'Sparkling'],
            ['name'=>'Amarone della Valpolicella','origin'=>'Veneto, Italy','price'=>'CHF 18 / 78','type'=>'Red'],
        ];

        $food = [
            ['category'=>'To Start','items'=>[
                ['name'=>'Truffle Fries','price'=>'CHF 14','desc'=>'Hand-cut fries, truffle oil, Gruyère, fresh herbs'],
                ['name'=>'Tuna Tartare','price'=>'CHF 22','desc'=>'Yellowfin tuna, avocado, sesame, wasabi aioli, crispy wonton'],
                ['name'=>'Burrata & Figs','price'=>'CHF 19','desc'=>'Creamy burrata, roasted figs, honey, toasted walnuts, rocket'],
            ]],
            ['category'=>'Mains','items'=>[
                ['name'=>'Zürich Geschnetzeltes','price'=>'CHF 34','desc'=>'Classic veal in cream sauce, rösti, seasonal vegetables'],
                ['name'=>'Pan-Seared Sea Bass','price'=>'CHF 38','desc'=>'Crispy skin sea bass, saffron risotto, fennel, cherry tomatoes'],
                ['name'=>'Black Angus Burger','price'=>'CHF 28','desc'=>'200g patty, aged cheddar, caramelized onions, truffle mayo, brioche bun'],
            ]],
            ['category'=>'Sweet','items'=>[
                ['name'=>'Chocolate Fondant','price'=>'CHF 16','desc'=>'Valrhona dark chocolate, vanilla ice cream, salted caramel'],
                ['name'=>'Crème Brûlée','price'=>'CHF 14','desc'=>'Classic vanilla bean, torched sugar crust, seasonal berries'],
            ]],
        ];

        return view('pages.menu', compact('cocktails', 'wines', 'food'));
    }
}
