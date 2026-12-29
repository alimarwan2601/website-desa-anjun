<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VillageProfile;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit() { $profile = VillageProfile::firstOrCreate([], ['village_name'=>'Desa Anjun','district'=>'Plered','regency'=>'Purwakarta']); return view('admin.profile.edit', compact('profile')); }
    public function update(Request $request) { $profile = VillageProfile::firstOrFail(); $data = $request->validate(['head_name'=>['nullable','string','max:150'],'welcome_title'=>['nullable','string','max:180'],'welcome_text'=>['nullable','string','max:1000'],'history'=>['nullable','string'],'vision'=>['nullable','string','max:1000'],'mission'=>['nullable','string'],'population_total'=>['nullable','integer','min:0'],'population_male'=>['nullable','integer','min:0'],'population_female'=>['nullable','integer','min:0'],'area_hectares'=>['nullable','numeric','min:0'],'email'=>['nullable','email','max:180'],'website'=>['nullable','string','max:180'],'sotk_text'=>['nullable','string']]); $profile->update($data); return back()->with('success','Profil desa berhasil diperbarui.'); }
}
