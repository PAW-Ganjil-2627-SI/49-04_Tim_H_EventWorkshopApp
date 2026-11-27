<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketCategory extends Model
{
    protected $table = 'ticket_categories';

    protected $fillable = [
        'event_id',
        'tipe_tiket',
        'harga',
        'kuota',
        'benefit',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}
