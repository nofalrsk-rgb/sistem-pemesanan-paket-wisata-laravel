<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    public function index() { $destinations = Destination::latest()->paginate(10); return view('admin.destinations.index', compact('destinations')); }
    public function create() { return view('admin.destinations.form', ['destination'=>new Destination]); }
    public function store(Request $request) { Destination::create($this->validated($request)); return redirect()->route('admin.destinasi.index')->with('success','Destinasi ditambahkan.'); }
    public function edit(Destination $destination) { return view('admin.destinations.form', compact('destination')); }
    public function update(Request $request, Destination $destination) { $destination->update($this->validated($request)); return redirect()->route('admin.destinasi.index')->with('success','Destinasi diperbarui.'); }
    public function destroy(Destination $destination) { abort_if($destination->packages()->exists(), 422, 'Hapus paket terkait terlebih dahulu.'); $destination->delete(); return back()->with('success','Destinasi dihapus.'); }
    private function validated(Request $request): array { return $request->validate(['name'=>'required|string|max:120','location'=>'required|string|max:160','description'=>'nullable|string','image_url'=>'nullable|url|max:2048']); }
}
