<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\ConstructionInformation; // Add this line

use Illuminate\Http\Request;

class ConstructionInformationController extends Controller

    {
        public function index()
            {
    $items = ConstructionInformation::latest()->paginate(20); return view('admin.construction-information.index', compact('items')); }

    public function create(){ return view('admin.construction-information.create'); }

    public function store(Request $r){ $r->validate(['name'=>'required']); ConstructionInformation::create($r->all()); return redirect()->route('construction-information.index')->with('success','Saved'); }

    public function edit(ConstructionInformation $information){ return view('admin.construction-information.edit', ['item'=>$information]); }

    public function update(Request $r, ConstructionInformation $information){ $information->update($r->all()); return redirect()->route('construction-information.index')->with('success','Updated'); }

    public function destroy(ConstructionInformation $information){ $information->delete(); return back()->with('success','Deleted'); }

    }
