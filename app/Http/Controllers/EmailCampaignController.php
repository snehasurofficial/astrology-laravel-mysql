<?php

namespace App\Http\Controllers;

use App\Services\EmailCampaignService;
use App\Models\CampaignRecipient;
use Illuminate\Http\Request;

class EmailCampaignController extends Controller
{
    protected EmailCampaignService $campaignService;

    public function __construct(EmailCampaignService $campaignService)
    {
        $this->campaignService = $campaignService;
    }

    /**
     * Track email open (1x1 pixel)
     */
    public function trackOpen(string $token)
    {
        $this->campaignService->trackOpen($token);

        // Return 1x1 transparent pixel
        return response(base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7'))
            ->header('Content-Type', 'image/gif')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');
    }

    /**
     * Track link click and redirect
     */
    public function trackClick(Request $request, string $token)
    {
        $this->campaignService->trackClick($token);

        $url = urldecode($request->query('url'));
        
        return redirect($url);
    }

    /**
     * Unsubscribe page
     */
    public function unsubscribe(Request $request)
    {
        $email = $request->query('email');
        
        if ($email) {
            $this->campaignService->unsubscribe($email);
            return view('campaigns.unsubscribed');
        }

        return view('campaigns.unsubscribe-form');
    }

    /**
     * Handle unsubscribe form submission
     */
    public function processUnsubscribe(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $this->campaignService->unsubscribe($request->email);

        return redirect()->route('campaigns.unsubscribe')
            ->with('success', 'You have been unsubscribed successfully');
    }
}
