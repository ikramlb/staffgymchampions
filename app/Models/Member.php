<?php
namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Member extends Model {
    use HasFactory;

    protected $fillable = [
        'first_name','last_name','cin','phone','address',
        'subscription_type','start_date','end_date','price','status','created_by'
    ];
    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
        'price'      => 'decimal:2',
    ];

    public function creator() {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getFullNameAttribute(): string {
        return "{$this->first_name} {$this->last_name}";
    }
    public function getInitialsAttribute(): string {
        return strtoupper(substr($this->first_name,0,1).substr($this->last_name,0,1));
    }
    public function getDaysLeftAttribute(): int {
        return (int) now()->diffInDays($this->end_date, false);
    }
    public function getSubscriptionLabelAttribute(): string {
        return match($this->subscription_type) {
            '1'  => 'monthly',
            '3'  => '3 month',
            '6'  => '6 month',
            '12' => 'Annuelle',
            default => $this->subscription_type.' months',
        };
    }

    public function calculateStatus(): string {
        $d = $this->days_left;
        if ($d < 0)  return 'expired';
        if ($d <= 7) return 'expiring_soon';
        return 'active';
    }
    public function refreshStatus(): void {
        $this->update(['status' => $this->calculateStatus()]);
    }

    public function scopeActive($q)        { return $q->where('status','active'); }
    public function scopeExpiringSoon($q)  { return $q->where('status','expiring_soon'); }
    public function scopeExpired($q)       { return $q->where('status','expired'); }
    public function scopeByStaff($q, $id)  { return $q->where('created_by',$id); }

    protected static function booted(): void {
        static::creating(function (Member $m) {
            $m->end_date = Carbon::parse($m->start_date)->addMonths((int)$m->subscription_type);
            $m->status   = $m->calculateStatus();
        });
        static::updating(function (Member $m) {
            if ($m->isDirty(['start_date','subscription_type'])) {
                $m->end_date = Carbon::parse($m->start_date)->addMonths((int)$m->subscription_type);
            }
            $m->status = $m->calculateStatus();
        });
    }
}