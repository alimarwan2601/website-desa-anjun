<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Potential;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class PotentialController extends Controller
{
    public function index() { $potentials = Potential::latest()->paginate(12); return view('admin.potentials.index', compact('potentials')); }
    public function create() { return view('admin.potentials.form', ['potential' => new Potential()]); }
    public function store(Request $request) { $data = $this->validated($request); if ($request->hasFile('image')) $data['image'] = $request->file('image')->store('potentials','public'); $data['slug'] = Str::slug($data['title']).'-'.Str::lower(Str::random(5)); $data['is_published'] = $request->boolean('is_published'); $data['is_featured'] = $request->boolean('is_featured'); Potential::create($data); return redirect()->route('admin.potentials.index')->with('success','Potensi desa ditambahkan.'); }
    public function edit(Potential $potential) { return view('admin.potentials.form', compact('potential')); }
    public function update(Request $request, Potential $potential) { $data = $this->validated($request); if ($request->hasFile('image')) { if ($potential->image) Storage::disk('public')->delete($potential->image); $data['image'] = $request->file('image')->store('potentials','public'); } $data['is_published'] = $request->boolean('is_published'); $data['is_featured'] = $request->boolean('is_featured'); $potential->update($data); return redirect()->route('admin.potentials.index')->with('success','Potensi desa diperbarui.'); }
    public function destroy(Potential $potential) { if ($potential->image) Storage::disk('public')->delete($potential->image); $potential->delete(); return back()->with('success','Potensi desa dihapus.'); }
    private function validated(Request $request): array { return $request->validate(['title'=>['required','string','max:180'],'category'=>['required','string','max:80'],'summary'=>['nullable','string','max:300'],'description'=>['required','string'],'location'=>['nullable','string','max:180'],'image'=>['nullable','image','mimes:jpg,jpeg,png,webp','max:3072']]); }
}
