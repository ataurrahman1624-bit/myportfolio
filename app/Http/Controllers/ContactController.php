<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Mail\NewContactMessageMail;
use App\Models\ContactMessage;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    private const SUCCESS_MESSAGE = "Thanks! Your message has been sent. I'll get back to you soon.";

    /**
     * Validate and store an incoming contact form submission.
     */
    public function store(StoreContactMessageRequest $request): JsonResponse|RedirectResponse
    {
        // Honeypot check: bots often fill hidden fields; pretend success without saving spam.
        if ($request->filled('website')) {
            return $this->respondSuccess($request);
        }

        $data = $request->validated();

        $contactMessage = ContactMessage::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'subject' => $data['subject'],
            'message' => $data['message'],
            'ip_address' => $request->ip(),
            'is_read' => false,
        ]);

        $recipient = SiteSetting::current()->contact_email;
        if (filled($recipient)) {
            try {
                Mail::to($recipient)->send(new NewContactMessageMail($contactMessage));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return $this->respondSuccess($request);
    }

    private function respondSuccess(StoreContactMessageRequest $request): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'ok',
                'message' => self::SUCCESS_MESSAGE,
            ], 201);
        }

        return redirect()
            ->to(url('/#contact'))
            ->with('contact_success', self::SUCCESS_MESSAGE);
    }
}
