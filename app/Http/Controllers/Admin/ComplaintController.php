<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ComplaintController extends Controller
{
    public function index(Request $request) { $complaints = Complaint::when($request->status, fn($q) => $q->where('status', $request->status))->latest()->paginate(15)->withQueryString(); return view('admin.complaints.index', compact('complaints')); }
    public function show(Complaint $complaint) { return view('admin.complaints.show', compact('complaint')); }
    public function download(Complaint $complaint)
    {
        abort_unless($complaint->attachment && Storage::disk('local')->exists($complaint->attachment), 404);
        return Storage::disk('local')->download($complaint->attachment);
    }

    public function update(Request $request, Complaint $complaint)
    {
        $data = $request->validate(['status' => ['required','in:Baru,Diproses,Selesai,Ditolak'], 'admin_note' => ['nullable','string','max:2000']]);
        $complaint->update($data); return back()->with('success', 'Status pengaduan diperbarui.');
    }
    public function destroy(Complaint $complaint) { if ($complaint->attachment) Storage::disk('local')->delete($complaint->attachment); $complaint->delete(); return redirect()->route('admin.complaints.index')->with('success', 'Pengaduan dihapus.'); }
}
