<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index(Request $request)
    {
        $packages = Package::with('destination')->where('is_active', true)
            ->when($request->q, fn($q, $term) => $q->where(fn($w) => $w->where('name','like',"%$term%")->orWhereHas('destination', fn($d) => $d->where('name','like',"%$term%"))))
            ->when($request->destination, fn($q, $id) => $q->where('destination_id', $id))
            ->latest()->paginate(9)->withQueryString();
        $destinations = \App\Models\Destination::orderBy('name')->get();
        return view('packages.index', compact('packages','destinations'));
    }

    public function show(Package $package)
    {
        abort_unless($package->is_active, 404);
        return view('packages.show', compact('package'));
    }
}
