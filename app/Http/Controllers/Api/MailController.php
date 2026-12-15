<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Notifications\BirthdayWish;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;

#[Group('Notifications')]
class MailController extends Controller
{
    /** POST /notifications/birthday-wish: sends the wish to the authenticated user only. */
    #[Endpoint('Send a birthday email', 'Queues a demo email to the authenticated user. Limited to 3 per hour.')]
    public function birthdayWish(Request $request): JsonResponse
    {
        $request->user()->notify(new BirthdayWish);

        // 202 Accepted: the email is queued, not sent yet
        return response()->json(['message' => 'Birthday wish is being sent to your email.'], 202);
    }
}
