<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Destination;
use Illuminate\Http\Request;

class AdminPackageController extends Controller
{
    public function index(Request $request) {
        $packages = Package::with('destination')->when($request->q,fn($q,$term)=>$q->where('name','like',"%$term%"))->latest()->paginate(10)->withQueryString();
        return view('admin.packages.index',compact('packages'));
    }
    public function create() { return view('admin.packages.form',['package'=>new Package,'destinations'=>Destination::orderBy('name')->get()]); }
    public function store(Request $request) { Package::create($this->validated($request)); return redirect()->route('admin.paket.index')->with('success','Paket ditambahkan.'); }
    public function edit(Package $package) { return view('admin.packages.form',['package'=>$package,'destinations'=>Destination::orderBy('name')->get()]); }
    public function update(Request $request, Package $package) { $package->update($this->validated($request)); return redirect()->route('admin.paket.index')->with('success','Paket diperbarui.'); }
    public function destroy(Package $package) { abort_if($package->bookings()->whereIn('status',['pending','confirmed'])->exists(),422,'Paket masih memiliki pemesanan aktif.'); $package->delete(); return back()->with('success','Paket dihapus.'); }
    private function validated(Request $request): array { return $request->validate(['destination_id'=>'required|exists:destinations,id','name'=>'required|string|max:150','description'=>'required|string','duration_days'=>'required|integer|min:1|max:60','price'=>'required|numeric|min:1','quota'=>'required|integer|min:1','image_url'=>'nullable|url|max:2048','is_active'=>'nullable|boolean']) + ['is_active'=>$request->boolean('is_active')]; }
}
