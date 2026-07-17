<?php
namespace App\Http\Controllers;
use App\Models\{Customer,Order,OrderStatusHistory};
use Illuminate\Http\{RedirectResponse,Request};
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
class OrderController extends Controller
{
 public function index(): View { return view('orders.index',['orders'=>Order::with('customer')->latest('order_date')->get()]); }
 public function create(): View { return view('orders.create',['customers'=>Customer::orderBy('name')->get()]); }
 public function store(Request $r): RedirectResponse { $d=$this->validated($r); $d['created_by']=$r->user()->id; $d['status']='recibido'; $d['process_name']='Pedido recibido'; $d['status_changed_at']=now(); $o=Order::create($d); $this->history($o,$r,'recibido','Pedido recibido'); return redirect()->route('orders.show',$o)->with('success','Pedido creado.'); }
 public function show(Order $order): View { return view('orders.show',['order'=>$order->load(['customer','creator','statusHistory.user'])]); }
 public function edit(Order $order): View { return view('orders.edit',['order'=>$order,'customers'=>Customer::orderBy('name')->get()]); }
 public function update(Request $r,Order $order): RedirectResponse { $order->update($this->validated($r,$order)); return redirect()->route('orders.show',$order)->with('success','Pedido actualizado.'); }
 public function changeStatus(Request $r,Order $order): RedirectResponse { $d=$r->validate(['status'=>'required|in:recibido,en_preparacion,en_ruta,entregado,cancelado','process_name'=>'required|max:255','photo'=>'nullable|image|max:5120']); if(in_array($d['status'],['en_ruta','entregado'])&&!$r->hasFile('photo')) return back()->withErrors(['photo'=>'La fotografía es obligatoria para pedidos en ruta o entregados.']); $update=['status'=>$d['status'],'process_name'=>$d['process_name'],'status_changed_at'=>now()]; if($r->hasFile('photo')){$field=$d['status']==='entregado'?'delivery_photo':'route_photo';$update[$field]=$r->file('photo')->store('evidence','public');} DB::transaction(function()use($order,$update,$r,$d){$order->update($update);$this->history($order,$r,$d['status'],$d['process_name']);}); return back()->with('success','Estado actualizado.'); }
 public function destroy(Order $order): RedirectResponse { $order->delete(); return redirect()->route('orders.index')->with('success','Pedido archivado correctamente.'); }
 public function archived(): View { return view('orders.archived',['orders'=>Order::onlyTrashed()->with('customer')->latest('deleted_at')->get()]); }
 public function restore(int $id): RedirectResponse { Order::onlyTrashed()->findOrFail($id)->restore(); return redirect()->route('orders.archived')->with('success','Pedido recuperado.'); }
 private function validated(Request $r,?Order $o=null): array { return $r->validate(['invoice_number'=>'required|max:50|unique:orders,invoice_number,'.($o?->id??'NULL'),'customer_id'=>'required|exists:customers,id','order_date'=>'required|date','delivery_address'=>'required','notes'=>'nullable','total'=>'required|numeric|min:0']); }
 private function history(Order $o,Request $r,string $status,string $process): void { OrderStatusHistory::create(['order_id'=>$o->id,'user_id'=>$r->user()->id,'status'=>$status,'process_name'=>$process,'changed_at'=>now()]); }
}
