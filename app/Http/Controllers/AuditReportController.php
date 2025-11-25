<?php namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\AuditReport;
use Illuminate\Http\Request;
class AuditReportController extends Controller
{
    public function index()
    {
        $items = AuditReport::latest()->paginate(20);
        return view('admin.audit-report.index', compact('items'));
    }
    public function create()
    {
        return view('admin.audit-report.create');
    }
    public function store(Request $r)
    {
        $r->validate(['name' => 'required']);
        AuditReport::create($r->all());
        return redirect()->route('audit-report.index')->with('success', 'Saved');
    }
    public function edit(AuditReport $report)
    {
        return view('admin.audit-report.edit', ['item' => $report]);
    }
    public function update(Request $r, AuditReport $report)
    {
        $report->update($r->all());
        return redirect()->route('audit-report.index')->with('success', 'Updated');
    }
    public function destroy(AuditReport $report)
    {
        $report->delete();
        return back()->with('success', 'Deleted');
    }
}
