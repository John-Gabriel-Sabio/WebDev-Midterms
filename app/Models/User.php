<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['firstName', 'lastName', 'userName', 'city', 'zip', 'status'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Your table is called "user" (singular), not Laravel's default "users".
     */
    protected $table = 'user';

    /**
     * The "user" table was created by hand and has no created_at/updated_at
     * columns that we know of, so tell Eloquent not to try to fill them in.
     */
    public $timestamps = false;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * The status record this user belongs to.
     *
     * IMPORTANT: this method must NOT be called "status". The table already has
     * a column called "status", and Eloquent would return the raw column value
     * ($user->status) instead of the Status model. That is what caused
     * "Attempt to read property display_name on string".
     *
     * Use it as: $user->statusRecord->display_name
     *
     * belongsTo(Model, foreign key on THIS table, key on the statuses table)
     */
    public function statusRecord(): BelongsTo
    {
        return $this->belongsTo(Status::class, 'status', 'id')
            ->withDefault(['display_name' => 'No Status']);
    }
}
