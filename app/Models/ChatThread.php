<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use InvalidArgumentException;

class ChatThread extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_one_id',
        'user_two_id',
        'last_message_at',
    ];

    protected function casts(): array
    {
        return [
            'last_message_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (ChatThread $thread) {
            if ($thread->user_one_id === $thread->user_two_id) {
                throw new InvalidArgumentException('Cannot create a chat thread with oneself.');
            }

            if ($thread->user_one_id > $thread->user_two_id) {
                $temp = $thread->user_one_id;
                $thread->user_one_id = $thread->user_two_id;
                $thread->user_two_id = $temp;
            }
        });
    }

    /**
     * Look up or create a thread between two users with normalized ID ordering.
     */
    public static function findOrCreateBetween(int $userAId, int $userBId): self
    {
        if ($userAId === $userBId) {
            throw new InvalidArgumentException('Cannot create a chat thread with oneself.');
        }

        $userOneId = min($userAId, $userBId);
        $userTwoId = max($userAId, $userBId);

        return static::firstOrCreate([
            'user_one_id' => $userOneId,
            'user_two_id' => $userTwoId,
        ]);
    }

    public static function getOrCreateBetween(int $userAId, int $userBId): self
    {
        return static::findOrCreateBetween($userAId, $userBId);
    }

    public static function findBetween(int $userAId, int $userBId): ?self
    {
        $userOneId = min($userAId, $userBId);
        $userTwoId = max($userAId, $userBId);

        return static::where('user_one_id', $userOneId)
            ->where('user_two_id', $userTwoId)
            ->first();
    }

    public function userOne(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_one_id');
    }

    public function userTwo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_two_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(ChatMessage::class);
    }

    public function latestMessage(): HasOne
    {
        return $this->hasOne(ChatMessage::class)->latestOfMany();
    }
}
