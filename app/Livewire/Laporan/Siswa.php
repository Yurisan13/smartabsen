<?php

namespace App\Livewire\Laporan;

use App\Models\Attendance;
use App\Models\ClassModel;
use Livewire\Component;
use Livewire\WithPagination;

class Siswa extends Component
{
    use WithPagination;

    public string $tanggalMulai = '';

    public string $tanggalSelesai = '';

    public string $kelasFilter = '';

    public string $statusFilter = '';

    public int $perHalaman = 20;

    public function mount(): void
    {
        $this->tanggalMulai = now()->startOfMonth()->format('Y-m-d');
        $this->tanggalSelesai = now()->endOfMonth()->format('Y-m-d');
    }

    public function updatedTanggalMulai(): void
    {
        $this->resetPage();
    }

    public function updatedTanggalSelesai(): void
    {
        $this->resetPage();
    }

    public function updatedKelasFilter(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatedPerHalaman(): void
    {
        $this->resetPage();
    }

    public function resetFilter(): void
    {
        $this->tanggalMulai = now()->startOfMonth()->format('Y-m-d');
        $this->tanggalSelesai = now()->endOfMonth()->format('Y-m-d');
        $this->reset(['kelasFilter', 'statusFilter']);
        $this->resetPage();
    }

    public function exportParams(): array
    {
        return array_filter([
            'start_date' => $this->tanggalMulai,
            'end_date' => $this->tanggalSelesai,
            'class_id' => $this->kelasFilter,
            'status' => $this->statusFilter,
        ], fn ($v) => $v !== '');
    }

    public function render()
    {
        $query = Attendance::with(['student.class'])
            ->where('date', '>=', $this->tanggalMulai)
            ->where('date', '<=', $this->tanggalSelesai)
            ->when($this->kelasFilter !== '', function ($q) {
                $q->whereHas('student', fn ($sq) => $sq->where('class_id', $this->kelasFilter));
            })
            ->when($this->statusFilter !== '', fn ($q) => $q->where('status', $this->statusFilter));

        $statsQuery = clone $query;

        $stats = [
            'total' => $statsQuery->count(),
            'hadir' => (clone $statsQuery)->where('status', 'hadir')->count(),
            'terlambat' => (clone $statsQuery)->where('status', 'terlambat')->count(),
            'izin' => (clone $statsQuery)->where('status', 'izin')->count(),
            'sakit' => (clone $statsQuery)->where('status', 'sakit')->count(),
            'alpha' => (clone $statsQuery)->where('status', 'alpha')->count(),
        ];

        $attendances = $query->orderBy('date', 'desc')->paginate($this->perHalaman);

        return view('livewire.laporan.siswa', [
            'attendances' => $attendances,
            'stats' => $stats,
            'classes' => ClassModel::orderBy('name')->get(),
        ]);
    }
}
