<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_number', 'subject', 'type_id', 'cc_emails',
        'status_id', 'assigned_operator_id', 'entity_id',
        'created_by_id', 'inbox_id'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($ticket) {
            if (!$ticket->ticket_number) {
                $lastTicket = static::orderBy('id', 'desc')->first();
                $nextId = $lastTicket ? $lastTicket->id + 1 : 1;
                $ticket->ticket_number = 'TC-' . $nextId;
            }
        });
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(TicketType::class, 'type_id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(TicketStatus::class, 'status_id');
    }

    public function assignedOperator(): BelongsTo
    {
        return $this->belongsTo(Contact::class, 'assigned_operator_id');
    }

    public function entity(): BelongsTo
    {
        return $this->belongsTo(Entity::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(Contact::class, 'created_by_id');
    }

    public function inbox(): BelongsTo
    {
        return $this->belongsTo(Inbox::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(TicketMessage::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(TicketLog::class);
    }

    public function addMessage(Contact $author, string $content): TicketMessage
    {
        return $this->messages()->create([
            'author_id' => $author->id,
            'author_type' => $author->is_operator ? 'operator' : 'client',
            'content' => $content,
        ]);
    }

    public function changeStatus(TicketStatus $status, Contact $operator): void
    {
        $oldStatus = $this->status_id;
        $this->status_id = $status->id;
        $this->save();

        $this->logs()->create([
            'action' => 'status_change',
            'operator_id' => $operator->id,
            'changes' => json_encode(['old_status' => $oldStatus, 'new_status' => $status->id]),
        ]);
    }

    public function assignOperator(Contact $operator): void
    {
        $oldOperator = $this->assigned_operator_id;
        $this->assigned_operator_id = $operator->id;
        $this->save();

        $this->logs()->create([
            'action' => 'operator_assignment',
            'operator_id' => $operator->id,
            'changes' => json_encode(['old_operator' => $oldOperator, 'new_operator' => $operator->id]),
        ]);
    }
}
