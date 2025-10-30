<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'title',
        'images',
        'background_music_url',
        'background_music_file',
        'user_id',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'images' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class); // Relacja do użytkownika
    }

    public function likes()
    {
        return $this->belongsToMany(User::class, 'user_likes', 'post_id', 'user_id'); // Relacja do modelu User przez tabelę 'likes'
    }

    public function shares()
    {
        return $this->belongsToMany(User::class, 'user_shares', 'post_id', 'user_id'); // Relacja do udostępnień
    }

    public function savedForLater()
    {
        return $this->belongsToMany(User::class, 'user_saved_posts', 'post_id', 'user_id'); // Relacja do zapisanych postów
    }

    public function comments()
    {
        return $this->hasMany(Comment::class); // Relacja jeden do wielu z komentarzami
    }
}