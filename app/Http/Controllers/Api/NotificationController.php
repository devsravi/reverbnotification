<?php

namespace App\Http\Controllers\Api;

use App\Events\NotificationSent;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;
use App\Jobs\LongRunningTaskJob;
use App\Models\User;
use App\Notifications\DatabaseNotification;
use Illuminate\Support\Str;

class NotificationController extends Controller
{

    public function send(Request $request)
    {
        Log::info('Notify API hit');

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $user = User::findOrFail(1);

        $user->notify(new DatabaseNotification([
            'title' => $data['title'],
            'message' => $data['message'],
        ]));

        // event(new NotificationSent([
        //     'title' => $data['title'],
        //     'message' => $data['message'],
        //     'time' => now()->toDateTimeString(),
        // ]));

        return response()->json([
            'message' => 'Notification stored in database successfully',
            'data' => [
                'title' => $data['title'],
                'message' => $data['message'],
                'time' => now()->toDateTimeString(),
            ]
        ]);
    }


    public function startTask()
    {
        $taskId = Str::uuid()->toString();

        LongRunningTaskJob::dispatch($taskId);

        return response()->json([
            'message' => 'Notification broadcasted successfully',
            'data' => [
                'task_id' => $taskId
            ]
        ]);
    }
}
