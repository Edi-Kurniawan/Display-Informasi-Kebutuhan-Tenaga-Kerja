<?php

namespace App\Livewire;

use App\Models\JobRequest;
use Livewire\Component;

class DisplayBoard extends Component
{
    public $filter = 'aktif';
    
    // allow URL querystring binding
    protected $queryString = ['filter'];

    public function setFilter($f)
    {
        $this->filter = $f;
    }

    public function render()
    {
        $query = JobRequest::with('company')->orderBy('queue_number');

        if ($this->filter === 'aktif') {
            $query->whereIn('status', ['baru', 'proses']);
        } elseif ($this->filter === 'terpenuhi') {
            $query->where('status', 'terpenuhi');
        }

        $permintaan = $query->get();

        $totalPermintaan = JobRequest::count();
        $permintaanBaru = JobRequest::where('status', 'baru')->count();
        $dalamProses = JobRequest::where('status', 'proses')->count();
        $totalKebutuhan = JobRequest::sum('quantity');

        // ================= RUNNING TEXT =================
        $activeRequests = JobRequest::with('company')
            ->whereIn('status', ['baru', 'proses'])
            ->orderBy('deadline', 'asc')
            ->get();

        $runningText = "";
        if ($activeRequests->isEmpty()) {
            $runningText = "📢 Saat ini tidak ada permintaan tenaga kerja baru.";
        } else {
            foreach ($activeRequests as $req) {
                $company = $req->company ? $req->company->name : 'Perusahaan';
                $deadline = \Carbon\Carbon::parse($req->deadline)->format('d M Y');
                $runningText .= "📢 DIBUTUHKAN: {$req->position} di {$company} ({$req->quantity} Orang) - {$req->location} | Batas Waktu: {$deadline} &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; • &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; ";
            }
        }

        return view('livewire.display-board', compact(
            'permintaan',
            'totalPermintaan',
            'permintaanBaru',
            'dalamProses',
            'totalKebutuhan',
            'runningText'
        ));
    }
}
