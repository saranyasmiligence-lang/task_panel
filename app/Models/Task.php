<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = ['title','description','status','requester_id','contributor_id','created_by'];

    public function requester() {
        return $this->belongsTo(User::class,'requester_id','id');
    }
    public function contributor() {
        return $this->belongsTo(User::class,'contributor_id','id');
    }
    public function creator() {
        return $this->belongsTo(User::class,'created_by','id');
    }
    public function comments() {
        return $this->hasMany(Comment::class);
    }
    public function audits() {
        return $this->hasMany(AuditLog::class);
    }
}
