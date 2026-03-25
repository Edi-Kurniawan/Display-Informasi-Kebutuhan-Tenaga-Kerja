<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobRequest;
use App\Models\Company;
use Illuminate\Http\Request;

class PermintaanController extends Controller
{
    /**
     * LIST PERMINTAAN
     */
    public function index()
    {
        $permintaans = JobRequest::with('company')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.permintaan.index', compact('permintaans'));
    }

    /**
     * FORM TAMBAH
     */
    public function create()
    {
        $companies = Company::orderBy('name')->get();

        return view('admin.permintaan.create', compact('companies'));
    }

    /**
     * SIMPAN DATA
     */
    public function store(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'position'     => 'required|string|max:255',
            'quantity'     => 'required|integer|min:1',
            'location'     => 'required|string|max:255',
            'deadline'     => 'required|date',
        ]);

        $company = Company::firstOrCreate([
            'name' => $request->company_name
        ]);

        $lastQueue = JobRequest::max('queue_number') ?? 0;

        JobRequest::create([
            'company_id'   => $company->id,
            'position'     => $request->position,
            'quantity'     => $request->quantity,
            'location'     => $request->location,
            'deadline'     => $request->deadline,
            'status'       => 'baru',
            'queue_number' => $lastQueue + 1,
            'is_called'    => false,
        ]);

        return redirect()
            ->route('admin.permintaan.index')
            ->with('success', 'Permintaan tenaga kerja berhasil ditambahkan');
    }

    /**
     * FORM EDIT
     */
    public function edit(JobRequest $permintaan)
    {
        $companies = Company::orderBy('name')->get();

        return view(
            'admin.permintaan.edit',
            compact('permintaan', 'companies')
        );
    }

    /**
     * UPDATE DATA
     */
    public function update(Request $request, JobRequest $permintaan)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'position'     => 'required|string|max:255',
            'quantity'     => 'required|integer|min:1',
            'location'     => 'required|string|max:255',
            'deadline'     => 'required|date',
            'status'       => 'required|in:baru,proses,terpenuhi',
        ]);

        $company = Company::firstOrCreate([
            'name' => $request->company_name
        ]);

        $permintaan->update([
            'company_id' => $company->id,
            'position'   => $request->position,
            'quantity'   => $request->quantity,
            'location'   => $request->location,
            'deadline'   => $request->deadline,
            'status'     => $request->status,
        ]);

        return redirect()
            ->route('admin.permintaan.index')
            ->with('success', 'Data permintaan berhasil diperbarui');
    }

    /**
     * HAPUS DATA
     */
    public function destroy(JobRequest $permintaan)
    {
        $permintaan->delete();

        return redirect()
            ->route('admin.permintaan.index')
            ->with('success', 'Data permintaan berhasil dihapus');
    }
}
