<?php
namespace App\Http\Controllers;
use App\Models\{Order,User};
use Illuminate\View\View;
class DashboardController extends Controller { public function __invoke(): View { return view('dashboard',['users'=>User::count(),'orders'=>Order::count(),'inRoute'=>Order::where('status','en_ruta')->count(),'delivered'=>Order::where('status','entregado')->count()]); } }
