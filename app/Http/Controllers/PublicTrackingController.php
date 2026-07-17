<?php
namespace App\Http\Controllers;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;
class PublicTrackingController extends Controller
{
 public function index(): View { return view('home'); }
 public function search(Request $request): View { $data=$request->validate(['invoice_number'=>'required|string|max:50']); $order=Order::with(['customer','statusHistory'])->where('invoice_number',$data['invoice_number'])->first(); return view('tracking.result',compact('order')); }
}
