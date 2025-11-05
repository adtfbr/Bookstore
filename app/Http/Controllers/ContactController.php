<?php
namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class ContactController extends Controller
{
    // Tampilkan halaman form kontak
    public function index()
    {
        return Inertia::render('Contact', [
            // Kirim data user jika login, agar form bisa terisi otomatis
            'auth' => Auth::user() ? [
                'name' => Auth::user()->name,
                'email' => Auth::user()->email,
            ] : null
        ]);
    }

    // Simpan pesan kontak
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // Cek jika user login, lampirkan user_id
        if (Auth::check()) {
            $data['user_id'] = Auth::id();
        }

        Contact::create($data);

        return redirect()->route('contact.index')->with('success', 'Pesan Anda telah terkirim!');
    }

    // (Admin) Tampilkan semua pesan masuk
    public function showMessages()
    {
        return Inertia::render('Admin/Contacts/Index', [
            'messages' => Contact::latest()->get()
        ]);
    }
}
