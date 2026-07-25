<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class ContactController extends Controller
{
    /**
     * Display the Contact page.
     */
    public function index(): View
    {
        return view('landing.contact');
    }

    /**
     * Validate, store the contact form to the database,
     * then redirect with a success flash message.
     *
     * Uses 'email' validator (without DNS check) so it works
     * in local / offline environments too.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|max:150',
            'company'  => 'nullable|string|max:150',
            'category' => 'required|string|in:platform,api,data,kerjasama,bug,saran,lainnya',
            'subject'  => 'required|string|max:200',
            'message'  => 'required|string|min:10|max:5000',
        ], [
            'name.required'     => 'Nama lengkap wajib diisi.',
            'name.max'          => 'Nama terlalu panjang (maksimal 100 karakter).',
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'email.max'         => 'Email terlalu panjang (maksimal 150 karakter).',
            'category.required' => 'Kategori wajib dipilih.',
            'category.in'       => 'Pilih kategori yang tersedia.',
            'subject.required'  => 'Subjek wajib diisi.',
            'subject.max'       => 'Subjek terlalu panjang (maksimal 200 karakter).',
            'message.required'  => 'Pesan wajib diisi.',
            'message.min'       => 'Pesan terlalu pendek (minimal 10 karakter).',
            'message.max'       => 'Pesan terlalu panjang (maksimal 5000 karakter).',
        ]);

        // ── Simpan ke tabel contact_messages ─────────────────────
        $contactMessage = ContactMessage::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'company'  => $validated['company'] ?? null,
            'category' => $validated['category'],
            'subject'  => $validated['subject'],
            'message'  => $validated['message'],
            'status'   => 'new',
        ]);

        \App\Services\ActivityLogService::contactSubmitted($contactMessage);
        // ─────────────────────────────────────────────────────────

        // Redirect ke halaman kontak dengan flash sukses,
        // atau ke welcome jika form dikirim dari landing.
        $referrer = $request->headers->get('referer', '');
        $isFromLandingContact = str_contains($referrer, '/contact');

        if ($isFromLandingContact) {
            return redirect()
                ->route('landing.contact')
                ->with('success', 'Terima kasih! Pesan Anda telah berhasil dikirim. Tim DaisyRisk akan segera menghubungi Anda.');
        }

        return redirect()
            ->route('welcome')
            ->with('contact_success', true)
            ->with('success', 'Terima kasih! Pesan Anda telah berhasil dikirim. Tim DaisyRisk akan segera menghubungi Anda.')
            ->withFragment('contact');
    }
}
