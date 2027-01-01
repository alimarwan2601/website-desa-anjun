<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ComplaintController extends Controller
{

    public function track(Request $request)
{
    $ticket = trim((string) $request->query('tiket', ''));
    $complaint = null;

    if ($ticket !== '') {
        // PENTING: cek nama kolom tiket di tabel complaints lo (biasanya 'ticket_number' atau 'ticket_code')
        $complaint = Complaint::where('ticket_number', $ticket)->first();
    }

    return view('complaints.track', compact('ticket', 'complaint'));
}
    public function create() { return view('complaints.create'); }
    public function store(Request $request)
    {
        $validated = $request->validate(['name' => ['required','string','max:120'], 'phone' => ['required','string','max:30'], 'category' => ['required','in:Pelayanan,Infrastruktur,Kebersihan,Keamanan,Lingkungan,Lainnya'], 'message' => ['required','string','min:10','max:3000'], 'attachment' => ['nullable','file','mimes:jpg,jpeg,png,pdf','max:3072']]);
        if ($request->hasFile('attachment')) $validated['attachment'] = $request->file('attachment')->store('complaints', 'local');
        $validated['ticket_number'] = 'ANJ-'.now()->format('ymd').'-'.Str::upper(Str::random(5));
        $validated['status'] = 'Baru';
        $complaint = Complaint::create($validated);
        return view('complaints.success', compact('complaint'));
    }
}
