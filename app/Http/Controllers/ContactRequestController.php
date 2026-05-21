<?php

namespace App\Http\Controllers;

use App\Models\ContactRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactRequestController extends Controller
{
    public function create(): View
    {
        return view('contact', [
            'serviceTypes' => ContactRequest::serviceTypeOptions(),
            'budgetRanges' => ContactRequest::budgetRangeOptions(),
            'deadlines' => ContactRequest::deadlineOptions(),
            'preferredContacts' => ContactRequest::preferredContactOptions(),
            'contactEmail' => config('services.jcdev.email', 'contato@jcdev.com.br'),
            'whatsappUrl' => config('services.jcdev.whatsapp_url'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email:rfc', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'company' => ['nullable', 'string', 'max:255'],
            'service_type' => ['required', 'string', 'in:' . implode(',', array_keys(ContactRequest::serviceTypeOptions()))],
            'budget_range' => ['nullable', 'string', 'in:' . implode(',', array_keys(ContactRequest::budgetRangeOptions()))],
            'project_deadline' => ['nullable', 'string', 'in:' . implode(',', array_keys(ContactRequest::deadlineOptions()))],
            'preferred_contact' => ['required', 'string', 'in:' . implode(',', array_keys(ContactRequest::preferredContactOptions()))],
            'message' => ['required', 'string', 'min:20', 'max:5000'],
            'accepted_privacy_terms' => ['accepted'],
        ]);

        ContactRequest::create([
            ...$validated,
            'accepted_privacy_terms' => true,
            'source_page' => url()->previous(),
            'metadata' => [
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'utm_source' => $request->query('utm_source'),
                'utm_medium' => $request->query('utm_medium'),
                'utm_campaign' => $request->query('utm_campaign'),
            ],
        ]);

        return redirect()
            ->route('contact.create')
            ->with('success', 'Recebemos sua solicitação. A JCDEV vai analisar seu projeto e retornar pelo canal escolhido.');
    }
}
