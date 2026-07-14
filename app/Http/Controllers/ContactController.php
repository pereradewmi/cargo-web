<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use App\Services\Mailer;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Blade;

class ContactController extends Controller
{
    /**
     * Display all contact messages
     */
    public function index()
    {
        $contacts = Contact::latest()->paginate(15);
        return view('backend.contacts.index', compact('contacts'));
    }

   public function store(Request $request): RedirectResponse
    {
    $validated = $request->validate([
        'name'        => ['required', 'string', 'max:255'],
        'company'     => ['nullable', 'string', 'max:255'],
        'phone'       => ['nullable', 'string', 'max:20'],
        'email'       => ['required', 'email', 'max:255'],
        'type'        => ['nullable', 'string', 'max:255'],
        'description' => ['required', 'string'],
        'g-recaptcha-response' => ['required'],
    ], [
        'g-recaptcha-response.required' => 'Please complete the reCAPTCHA.',
    ]);

    // Verify reCAPTCHA with Google
    $response = Http::asForm()->post(
        'https://www.google.com/recaptcha/api/siteverify',
        [
            'secret'   => config('services.recaptcha.secret_key'),
            'response' => $request->input('g-recaptcha-response'),
            'remoteip' => $request->ip(),
        ]
    );

    $result = $response->json();

    if (!($result['success'] ?? false)) {
        return back()
            ->withErrors([
                'g-recaptcha-response' => 'reCAPTCHA verification failed. Please try again.'
            ])
            ->withInput();
    }

    // Remove captcha field before saving
    unset($validated['g-recaptcha-response']);

    // Save contact message
    Contact::create($validated);

    $data = array_merge($validated, [
        'received_at' => now()->toDateTimeString()
    ]);

    try {
        $template = Blade::render('email.contact-us', $data);

        $to = [env('CONTACT_US_EMAIL')];
        $cc = [$request->input('email')];

        Mailer::sendMail(
            "cms@fitscargo.com",
            implode(',', array_filter($to, fn($email) => filter_var($email, FILTER_VALIDATE_EMAIL))),
            implode(',', array_filter($cc, fn($email) => filter_var($email, FILTER_VALIDATE_EMAIL))),
            "EightD - " . $request->input('type', 'New Contact Message') . " from " . $request->input('name'),
            $template
        );

    } catch (\Exception $e) {
        \Log::error('Contact email send failed: ' . $e->getMessage());
    }

    return redirect()->back()
        ->with('success', 'Thank you for contacting us! We will get back to you soon.');
}

    /**
     * Show the email template in the browser with passed form data
     */
    public function email(Request $request): View
    {
        return view('email.contact-us', $request->only([
            'name',
            'company',
            'phone',
            'email',
            'type',
            'description',
            'received_at',
        ]));
    }

    /**
     * Show a single contact message
     */
    public function show(Contact $contact)
    {
        // Mark as read when viewing
        if ($contact->status === Contact::STATUS_UNREAD) {
            $contact->update(['status' => Contact::STATUS_READ]);
        }

        return view('backend.contacts.show', compact('contact'));
    }

    /**
     * Toggle read/unread status
     */
    public function toggleStatus(Contact $contact): RedirectResponse
    {
        $newStatus = (int) $contact->status === Contact::STATUS_UNREAD
            ? Contact::STATUS_READ
            : Contact::STATUS_UNREAD;

        $contact->update(['status' => $newStatus]);

        return redirect()->route('backend.contacts.index')
            ->with('success', 'Contact status updated successfully.');
    }

    /**
     * Delete a contact message
     */
    public function destroy(Contact $contact): RedirectResponse
    {
        $contact->delete();

        return redirect()->route('backend.contacts.index')
            ->with('success', 'Contact message deleted successfully.');
    }
}
