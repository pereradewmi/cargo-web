<?php

namespace App\Http\Controllers;

use App\Models\Career;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FrontendController extends Controller
{
    public function index()
    {
        return view('index');
    }
    public function aboutUs()
    {
        return view('about-us');
    }
    public function productsServices()
    {
        return view('products-services');
    }

    public function airFreight()
    {
        return view('air-freight');
    }

    public function trackShipments()
    {
        return view('track-shipments');
    }

    public function trackingDetails(Request $request)
    {
        $validated = $request->validate([
            'awbNo' => ['required', 'string', 'max:50'],
        ]);

        $awbNo = trim($validated['awbNo']);
        $endpoint = 'https://api.airhawq.com/api/tracking-details';

        try {
            $client = Http::acceptJson()->timeout(20);

            // Keep SSL verification enabled in non-local environments.
            if (app()->environment('local')) {
                $client = $client->withoutVerifying();
            }

            $response = $client->post($endpoint . '?awbNo=' . urlencode($awbNo), [
                    'awbNo' => $awbNo,
                ]);

            if (! $response->successful()) {
                return response()->json([
                    'message' => 'Unable to fetch tracking details right now.',
                ], $response->status());
            }

            return response()->json($response->json());
        } catch (\Throwable $exception) {
            Log::error('Tracking API request failed', [
                'awbNo' => $awbNo,
                'error' => $exception->getMessage(),
            ]);

            return response()->json([
                'message' => 'Tracking service is temporarily unavailable.',
            ], 502);
        }
    }

    public function agentTrackingDetails(Request $request)
    {
        $validated = $request->validate([
            'hawb_number' => ['required', 'string', 'max:50'],
        ]);

        $hawbNumber = trim($validated['hawb_number']);
        $endpoint = 'https://api.airhawq.com/api/tracking-details';

        try {
            $client = Http::acceptJson()->timeout(20);

            // Keep SSL verification enabled in non-local environments.
            if (app()->environment('local')) {
                $client = $client->withoutVerifying();
            }

            $response = $client->post($endpoint, [
                'hawb_number' => $hawbNumber,
            ]);

            if (! $response->successful()) {
                return response()->json([
                    'message' => 'Unable to fetch agent tracking details right now.',
                ], $response->status());
            }

            return response()->json($response->json());
        } catch (\Throwable $exception) {
            Log::error('Agent tracking API request failed', [
                'hawb_number' => $hawbNumber,
                'error' => $exception->getMessage(),
            ]);

            return response()->json([
                'message' => 'Agent tracking service is temporarily unavailable.',
            ], 502);
        }
    }

    public function careers()
    {
        $careers = Career::query()
            ->where('status', Career::STATUS_ACTIVE)
            ->latest()
            ->get();

        return view('careers', compact('careers'));
    }
    public function contactUs()
    {
        return view('get-in-touch');
    }

    public function ourGlobalGsas()
    {
        return view('our-global-gsas');
    }

}
