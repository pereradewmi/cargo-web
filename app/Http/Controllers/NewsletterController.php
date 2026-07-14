<?php

namespace App\Http\Controllers;

use App\Models\Newsletter;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    // Frontend: Subscribe to newsletter
    public function subscribe(Request $request)
    {
        // Validate the email
        $validated = $request->validate([
            'email' => 'required|email|unique:newsletters,email'
        ], [
            'email.required' => 'Email is required.',
            'email.email' => 'Please provide a valid email address.',
            'email.unique' => 'You are already subscribed. Thank you!'
        ]);

        try {
            // Create newsletter subscription
            Newsletter::create([
                'email' => $validated['email']
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Thank you for subscribing! Check your email for updates.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred. Please try again later.'
            ], 500);
        }
    }

    // Backend: Display all newsletters
    public function index()
    {
        $newsletters = Newsletter::orderBy('created_at', 'desc')->paginate(20);
        return view('backend.news-letter.index', compact('newsletters'));
    }

    // Backend: Delete a newsletter
    public function destroy(Newsletter $newsletter)
    {
        $newsletter->delete();
        return redirect()->route('backend.newsletters.index')->with('success', 'Newsletter subscription deleted.');
    }

    // Backend: Export newsletters as CSV
    public function export()
    {
        $newsletters = Newsletter::all();
        
        $filename = 'newsletters_' . date('Y-m-d_H-i-s') . '.csv';
        
        $handle = fopen('php://memory', 'w+');
        fputcsv($handle, ['Email', 'Subscribed Date']);
        
        foreach ($newsletters as $newsletter) {
            fputcsv($handle, [
                $newsletter->email,
                $newsletter->created_at->format('Y-m-d H:i:s')
            ]);
        }
        
        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);
        
        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', "attachment; filename=\"$filename\"");
    }
}
