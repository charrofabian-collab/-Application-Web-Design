<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Order extends Model
{
 use SoftDeletes;
 protected $fillable=['invoice_number','customer_id','created_by','order_date','delivery_address','notes','total','status','process_name','status_changed_at','route_photo','delivery_photo'];
 protected function casts(): array { return ['order_date'=>'datetime','status_changed_at'=>'datetime','total'=>'decimal:2']; }
 public function customer(): BelongsTo { return $this->belongsTo(Customer::class); }
 public function creator(): BelongsTo { return $this->belongsTo(User::class,'created_by'); }
 public function statusHistory(): HasMany { return $this->hasMany(OrderStatusHistory::class)->latest(); }
}
