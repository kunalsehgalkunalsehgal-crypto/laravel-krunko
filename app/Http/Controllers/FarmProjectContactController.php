<?php

namespace App\Http\Controllers;

use App\Mail\FarmProjectContactMail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Throwable;

class FarmProjectContactController extends Controller
{
    public function send(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email:rfc', 'max:150'],
            'phone' => [
                'nullable',
                'string',
                'regex:/^[0-9+(). \-]{10,20}$/'
            ],
            'business' => ['nullable', 'string', 'max:120'],
            'topic' => [
                'required',
                Rule::in([
                    'Product Enquiry',
                    'Bulk / Wholesale',
                    'Packaging / Supply',
                    'Business Partnership',
                    'General Question'
                ])
            ],
            'message' => [
                'required',
                'string',
                'min:10',
                'max:2000'
            ],
            'consent' => ['accepted'],
            'website' => ['nullable', 'max:0'],
        ]);

        $recipient = trim(
            (string) config('farm.enquiry_to', '')
        );

        if (!filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            Log::error('Farm Project contact inbox not configured.');

            return back()->withInput()->with(
                'contact_error',
                'Contact form is temporarily unavailable. Please email our team directly.'
            );
        }

        if (in_array(config('mail.default'), ['log', 'array'], true)) {
            return back()->withInput()->with(
                'contact_error',
                'Email sending is not configured yet.'
            );
        }

        try {
            $mail = new FarmProjectContactMail($data);

            $mail->replyTo(
                $data['email'],
                $data['name']
            );

            Mail::to($recipient)->send($mail);

        } catch (Throwable $exception) {
            Log::error('Farm Project contact email failed.', [
                'exception' => $exception::class,
                'message' => $exception->getMessage(),
            ]);

            return back()->withInput()->with(
                'contact_error',
                'Your message could not be sent. Please try again.'
            );
        }

        return redirect(
            route('farm.contact') . '#contact-form'
        )->with(
            'contact_success',
            'Thank you! Your message has been sent to The Farm Project team.'
        );
    }
}
