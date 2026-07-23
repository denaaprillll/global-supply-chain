<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    /**
     * Display the Contact page
     */
    public function index(): View
    {
        return view('landing.contact');
    }

    /**
     * Store contact form submission
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email:rfc,dns',
            'company'  => 'nullable|string|max:255',
            'subject'  => 'required|string|max:255',
            'category' => 'required|string|in:platform,api,data,kerjasama,bug,saran,lainnya',
            'message'  => 'required|string|min:10|max:5000',
        ], [
            'name.required'     => 'Nama lengkap wajib diisi.',
            'name.max'          => 'Nama terlalu panjang (maksimal 255 karakter).',
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'subject.required'  => 'Subjek wajib diisi.',
            'subject.max'       => 'Subjek terlalu panjang (maksimal 255 karakter).',
            'category.required' => 'Kategori wajib dipilih.',
            'category.in'       => 'Kategori tidak valid.',
            'message.required'  => 'Pesan wajib diisi.',
            'message.min'       => 'Pesan terlalu pendek (minimal 10 karakter).',
            'message.max'       => 'Pesan terlalu panjang (maksimal 5000 karakter).',
        ]);

        // TODO: Send email or store to database
        // For now, we'll just redirect with success message

        return redirect()->route('welcome')
            ->with('contact_success', true)
            ->with('success', 'Terima kasih! Pesan Anda berhasil dikirim. Tim DaisyRisk akan segera menghubungi Anda.')
            ->withFragment('contact');
    }
}
