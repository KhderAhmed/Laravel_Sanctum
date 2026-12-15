<?php

use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

// Each user can only listen to their own private notification channel
Broadcast::channel('App.Models.User.{id}', function (User $user, $id) {
    return (int) $user->id === (int) $id;
});
