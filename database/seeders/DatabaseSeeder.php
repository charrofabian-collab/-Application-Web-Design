<?php
namespace Database\Seeders;
use App\Models\{Customer,Department,Order,OrderStatusHistory,Role,User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder
{
 public function run(): void
 {
  $adminRole=Role::create(['name'=>'Administrador']); $staffRole=Role::create(['name'=>'Empleado']);
  $admin=Department::create(['name'=>'Administración']); $sales=Department::create(['name'=>'Ventas']); $prep=Department::create(['name'=>'Preparación']); $route=Department::create(['name'=>'Reparto']);
  $user=User::create(['name'=>'Administrador Chaplin','email'=>'admin@chaplin.test','password'=>Hash::make('Chaplin2026!'),'role_id'=>$adminRole->id,'department_id'=>$admin->id,'is_active'=>true]);
  User::create(['name'=>'Encargado de ventas','email'=>'ventas@chaplin.test','password'=>Hash::make('Chaplin2026!'),'role_id'=>$staffRole->id,'department_id'=>$sales->id,'is_active'=>true]);
  User::create(['name'=>'Encargado de preparación','email'=>'preparacion@chaplin.test','password'=>Hash::make('Chaplin2026!'),'role_id'=>$staffRole->id,'department_id'=>$prep->id,'is_active'=>true]);
  User::create(['name'=>'Repartidor','email'=>'reparto@chaplin.test','password'=>Hash::make('Chaplin2026!'),'role_id'=>$staffRole->id,'department_id'=>$route->id,'is_active'=>true]);
  $c1=Customer::create(['customer_number'=>'CLI-001','name'=>'María González','phone'=>'3311111111','email'=>'maria@example.com','fiscal_data'=>'Público en general','address'=>'Guadalajara, Jalisco']);
  $c2=Customer::create(['customer_number'=>'CLI-002','name'=>'José Ramírez','phone'=>'3322222222','email'=>'jose@example.com','fiscal_data'=>'Público en general','address'=>'Zapopan, Jalisco']);
  foreach ([['F-1001',$c1,'en_preparacion','Preparando vitroleros',450],['F-1002',$c2,'en_ruta','Pedido cargado para reparto',300],['F-1003',$c1,'entregado','Entrega completada',250]] as [$invoice,$customer,$status,$process,$total]) { $o=Order::create(['invoice_number'=>$invoice,'customer_id'=>$customer->id,'created_by'=>$user->id,'order_date'=>now(),'delivery_address'=>$customer->address,'notes'=>'Pedido de prueba','total'=>$total,'status'=>$status,'process_name'=>$process,'status_changed_at'=>now()]); OrderStatusHistory::create(['order_id'=>$o->id,'user_id'=>$user->id,'status'=>$status,'process_name'=>$process,'changed_at'=>now()]); }
 }
}
