<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CampaignSubscriber;

class CampaignSubscriberController extends Controller
{
    public function addSubscriber(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'name' => 'required|string',
            'tags' => 'nullable|string',
        ]);

        $tags = $validated['tags'] ? array_map('trim', explode(',', $validated['tags'])) : [];

        $subscriber = CampaignSubscriber::create([
            'email' => $validated['email'],
            'name' => $validated['name'],
            'status' => 'active',
            'tags' => $tags,
            'subscribed_at' => now(),
        ]);

        return response()->json(['success' => true, 'subscriber' => $subscriber], 201);
    }

    public function unsubscribe($subscriberId)
    {
        $subscriber = CampaignSubscriber::findOrFail($subscriberId);
        $subscriber->unsubscribe();

        return response()->json(['success' => true, 'message' => 'Subscriber unsubscribed']);
    }

    public function resubscribe($subscriberId)
    {
        $subscriber = CampaignSubscriber::findOrFail($subscriberId);
        $subscriber->resubscribe();

        return response()->json(['success' => true, 'message' => 'Subscriber reactivated']);
    }
}
