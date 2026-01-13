<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Price;

class PublicController extends Controller
{
    public function home(){
        return view("welcome");
    }
    public function prices(){
        $prices= Price::all();
        return view("prices.prices", compact("prices"));
    }
    public function create_prices(){
        return view("prices.create-prices");
    }
    public function add_price(Request $request){
        Price:: create([
            "name"=> $request->name,
            "price"=>$request->price,
            "info"=>$request->info,
        ]);
        return redirect(route("home"))->with("status", "Prodotto aggiunto con successo!");
    }
}
