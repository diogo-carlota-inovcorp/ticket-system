<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable; 

class Contact extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'contacts';

    protected $fillable = [
        'name', 'role_id', 'email', 'phone', 'mobile',
        'internal_notes', 'password', 'is_operator'
    ];

    protected $hidden = ['password', 'internal_notes'];

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function entities(): BelongsToMany
    {
        return $this->belongsToMany(Entity::class, 'contact_entity');
    }

    public function inboxes(): BelongsToMany
    {
        return $this->belongsToMany(Inbox::class, 'inbox_operators', 'operator_id', 'inbox_id');
    }

    public function assignedTickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'assigned_operator_id');
    }

    public function createdTickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'created_by_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(TicketMessage::class, 'author_id');
    }
}
