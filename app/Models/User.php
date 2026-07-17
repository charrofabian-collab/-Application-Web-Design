<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class User extends Authenticatable
{
 use HasFactory,Notifiable;
 protected $fillable=['name','email','password','role_id','department_id','is_active'];
 protected $hidden=['password','remember_token'];
 protected function casts(): array { return ['email_verified_at'=>'datetime','password'=>'hashed','is_active'=>'boolean']; }
 public function role(): BelongsTo { return $this->belongsTo(Role::class); }
 public function department(): BelongsTo { return $this->belongsTo(Department::class); }
 public function orders(): HasMany { return $this->hasMany(Order::class,'created_by'); }
 public function statusChanges(): HasMany { return $this->hasMany(OrderStatusHistory::class); }
 public function isAdmin(): bool { return $this->role?->name === 'Administrador'; }
}
