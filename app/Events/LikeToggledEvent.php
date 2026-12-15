<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class LikeToggledEvent implements ShouldBroadcast
{
    use Dispatchable, SerializesModels;

    public $likeableId;
    public $likeableType;
    public $likesCount;
    public $liked;
    public $userId;

    public function __construct($likeable, int $likesCount, bool $liked, int $userId)
    {
        $this->likeableId = $likeable->id;
        $this->likeableType = get_class($likeable) === \App\Models\Post::class ? 'post' : 'comment';
        $this->likesCount = $likesCount;
        $this->liked = $liked;
        $this->userId = $userId;
    }

    public function broadcastOn(): array
    {
        // البث على قناة خاصة بالمنشور أو العنصر
        $channelName = $this->likeableType === 'post' 
            ? 'post.' . $this->likeableId 
            : 'post.comment.' . $this->likeableId;

        return [
            new Channel($channelName),
        ];
    }
}