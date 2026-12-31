<?php

namespace App\Http\Controllers;

use App\Mail\Contact as MailContact;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function show()
    {
        return response()->view('front.contact-standalone')
            ->header('Cache-Control', 'no-store, private');
    }

    public function index()
    {
        $contacts = Contact::latest()->paginate(10);

        return view('contact.index', compact('contacts'));
    }

    public function store(Request $request)

    {
        // Never confirm a save for a request rejected by the spam check.
        if ($request->filled('company_site')) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'company_site' => 'Please refresh the page and submit again. Leave the hidden website field empty.',
            ]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', "regex:/^[\pL\pM\pN\s\-'.&,()\/]+$/u"],
            'email' => ['nullable', 'string', 'max:255', 'email:rfc'],
            'phone' => [
                'required_without:email', 'nullable', 'string', 'regex:/^\+?[0-9\s\-\(\)]{10,20}$/',
                function ($attribute, $value, $fail) {
                    $digits = preg_replace('/\D/', '', (string) $value);
                    if (strlen($digits) < 10 || strlen($digits) > 15) {
                        $fail('Phone number must have 10 to 15 digits.');
                    }
                },
            ],
            'subject' => ['nullable', 'string', 'max:255', 'regex:/^[^<>]+$/'],
            'message' => ['nullable', 'string', 'max:3000', 'not_regex:/\b(?:https?:\/\/|www\.)\S+/i', 'regex:/^[^<>]*$/'],
        ], [
            'name.regex' => 'Please write your name without special symbols.',
            'phone.required_without' => 'Please add your phone number.',
            'phone.regex' => 'Please enter a valid phone number with 10-15 digits.',
            'message.not_regex' => 'Please remove the web link from your message.',
            'message.regex' => 'Please remove the < and > signs from your message.',
        ]);

        // Button do baar dab jaye to ek hi enquiry bane.
        $contact = Contact::where('name', $validated['name'])
            ->where('created_at', '>', now()->subMinutes(2))
            ->where('phone', $validated['phone'] ?? null)
            ->where('email', $validated['email'] ?? null)
            ->where('subject', $validated['subject'] ?? null)
            ->where('message', $validated['message'] ?? null)
            ->first();

        if (! $contact) {
            try {
                $contact = Contact::create($validated);
            } catch (\Illuminate\Database\QueryException $e) {
                Log::error('Contact enquiry database save failed', [
                    'sqlstate' => $e->errorInfo[0] ?? null,
                    'driver_code' => $e->errorInfo[1] ?? null,
                ]);

                $message = 'Your enquiry could not be saved. Please call us or try again later.';
                return $request->expectsJson() || $request->ajax()
                    ? response()->json(['success' => false, 'message' => $message], 500)
                    : back()->withInput($request->except('company_site'))->withErrors(['enquiry' => $message]);
            }

            // Email jawab dene ke baad jata hai. Email ruk bhi jaye to enquiry admin panel mein bani rehti hai.
            dispatch(function () use ($contact) {
                try {
                    Mail::to(array_filter(array_map('trim', explode(',', config('rvg.enquiry_email')))))
                        ->send(new MailContact($contact));
                } catch (\Throwable $e) {
                    Log::error('Enquiry email failed', ['contact_id' => $contact->id, 'error' => $e->getMessage()]);
                }
            })->afterResponse();
        }

        return $request->expectsJson() || $request->ajax()
            ? response()->json(['success' => true, 'contact_id' => $contact->getKey()])
            : redirect()->route('contact')->with('success', 'Thank you! Your message has been sent. Our team will get in touch.');
    }

    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return redirect()->route('contact.index')->with('success', 'Contact deleted successfully.');
    }
}
