<?php

namespace App\Models\SsmServiceDesk;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

// An SSM officer (Settings › Members & roles). The same list fills the Officer / Assignee options.
class Member extends Model
{
    protected $table = 'ssm_desk_members';

    protected $fillable = ['user_id', 'name', 'email', 'role', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'assigned_member_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
