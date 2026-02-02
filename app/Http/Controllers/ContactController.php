<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\ContactMessage;

class ContactController extends Controller
{
    /**
     * Show the contact form.
     */
    public function showForm()
    {
        return view('Home.contact');
    }

    /**
     * Handle form submission: send email and store message.
     */
    public function sendEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'message' => 'required',
        ]);

        // Save to database
        ContactMessage::create([
            'email' => $request->email,
            'message' => $request->message,
        ]);

        // Send email
        Mail::raw($request->message, function ($mail) use ($request) {
            $mail->to('your@email.com') // Replace with your actual inbox
                 ->from($request->email)
                 ->subject('Contact Form Message');
        });

        return back()->with('success', 'Email sent and saved successfully!');
    }

    /**
     * Show all messages in admin dashboard.
     */
    public function showMessages()
{
    $messages = \App\Models\ContactMessage::latest()->paginate(10);
    return view('Dashboard.message', compact('messages'));
}
}