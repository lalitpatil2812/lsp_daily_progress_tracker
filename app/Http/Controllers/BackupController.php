<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\Backup;
use Illuminate\Http\Request;

class BackupController extends Controller
{

    public function index()

    { $items = Backup::latest()->paginate(20); return view('admin.backup.index', compact('items')); }    public function create(){ return view('admin.backup.create'); }    public function store(Request $r){ $r->validate(['name'=>'required']); Backup::create($r->all()); return redirect()->route('backup.index')->with('success','Saved'); }    public function edit(Backup $backup){ return view('admin.backup.edit', ['item'=>$backup]); }    public function update(Request $r, Backup $backup){ $backup->update($r->all()); return redirect()->route('backup.index')->with('success','Updated'); }


public function destroy(Backup $backup){ $backup->delete(); return back()->with('success','Deleted'); }}
