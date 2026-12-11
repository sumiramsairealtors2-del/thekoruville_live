<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class DocumentLeadController extends Controller
{
    private const MESSAGES = [
        'brochure' => 'Requested Brochure via website download form.',
        'price' => 'Requested Price List via website unlock form.',
        'layout' => 'Requested Layout Plan via website unlock form.',
    ];

    public function __invoke(Request $request): JsonResponse
    {
        $lead = $request->validate([
            'document' => ['required', Rule::in(array_keys(self::MESSAGES))],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'mobile' => ['required', 'string', 'regex:/^[0-9+()\s-]{7,15}$/'],
            'source' => ['required', 'string', 'max:100'],
        ]);

        $lead['message'] = self::MESSAGES[$lead['document']];
        unset($lead['document']);

        try {
            $response = Http::asForm()->acceptJson()->connectTimeout(5)->timeout(15)
                ->withoutRedirecting()->post(config('services.koru_crm.document_lead_url'), $lead);
        } catch (ConnectionException) {
            Log::warning('The CRM could not be reached for a document lead.');

            return response()->json(['message' => 'The enquiry service is temporarily unavailable. Please try again shortly.'], 503);
        }

        if ($response->successful() && $response->json('status') === 'success') {
            return response()->json(['status' => 'success']);
        }

        if ($response->unprocessableEntity()) {
            return response()->json(['message' => 'Please check your name, email address, and phone number and try again.'], 422);
        }

        Log::warning('The CRM did not confirm a document lead.', ['status' => $response->status()]);

        return response()->json(['message' => 'The enquiry service could not confirm your request. Please try again shortly.'], 502);
    }
}
