<?php

namespace App\Livewire\Izin;

use App\Models\Attendance;
use App\Models\PermissionRequest;
use App\Models\TeacherAttendance;
use App\Models\TeacherPermissionRequest;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $tipe = 'student';

    public string $cari = '';

    public string $statusFilter = '';

    public string $jenisFilter = '';

    public int $perHalaman = 15;

    public bool $modalDetail = false;

    public bool $modalSetujui = false;

    public bool $modalTolak = false;

    public ?int $izinId = null;

    public string $catatan = '';

    public string $alasanTolak = '';

    protected $queryString = [
        'tipe' => ['except' => 'student'],
        'cari' => ['except' => ''],
        'statusFilter' => ['except' => ''],
        'jenisFilter' => ['except' => ''],
    ];

    protected array $messages = [
        'alasanTolak.required' => 'Alasan penolakan wajib diisi.',
        'alasanTolak.max' => 'Alasan penolakan maksimal 500 karakter.',
        'catatan.max' => 'Catatan maksimal 500 karakter.',
    ];

    public function updatedTipe(): void
    {
        $this->resetPage();
    }

    public function updatedCari(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatedJenisFilter(): void
    {
        $this->resetPage();
    }

    public function updatedPerHalaman(): void
    {
        $this->resetPage();
    }

    public function setTipe(string $tipe): void
    {
        $this->tipe = $tipe;
        $this->resetPage();
    }

    public function bukaDetail(int $id): void
    {
        $this->izinId = $id;
        $this->modalDetail = true;
    }

    public function bukaSetujui(int $id): void
    {
        $this->izinId = $id;
        $this->catatan = '';
        $this->modalSetujui = true;
    }

    public function bukaTolak(int $id): void
    {
        $this->izinId = $id;
        $this->alasanTolak = '';
        $this->modalTolak = true;
    }

    public function tutupModal(): void
    {
        $this->reset(['modalDetail', 'modalSetujui', 'modalTolak', 'izinId', 'catatan', 'alasanTolak']);
        $this->resetErrorBag();
    }

    public function setujui(): void
    {
        $this->validate(['catatan' => 'nullable|string|max:500']);

        $permission = $this->getPermission();

        if (! $permission || ! $permission->isPending()) {
            $this->dispatch('notify', type: 'error', message: 'Permohonan ini sudah diproses.');
            $this->tutupModal();
            return;
        }

        $permission->approve(auth()->id(), $this->catatan);

        $this->createAttendanceRecords($permission);

        $this->dispatch('notify', type: 'success', message: 'Permohonan berhasil disetujui.');
        $this->tutupModal();
    }

    public function tolak(): void
    {
        $this->validate(['alasanTolak' => 'required|string|max:500']);

        $permission = $this->getPermission();

        if (! $permission || ! $permission->isPending()) {
            $this->dispatch('notify', type: 'error', message: 'Permohonan ini sudah diproses.');
            $this->tutupModal();
            return;
        }

        $permission->reject(auth()->id(), $this->alasanTolak);

        $this->dispatch('notify', type: 'success', message: 'Permohonan berhasil ditolak.');
        $this->tutupModal();
    }

    public function hapus(int $id): void
    {
        $this->izinId = $id;
        $permission = $this->getPermission();

        if ($permission) {
            if ($permission->attachment && Storage::exists($permission->attachment)) {
                Storage::delete($permission->attachment);
            }
            $permission->delete();
        }

        $this->dispatch('notify', type: 'success', message: 'Permohonan berhasil dihapus.');
        $this->tutupModal();
    }

    public function resetFilter(): void
    {
        $this->reset(['cari', 'statusFilter', 'jenisFilter']);
        $this->resetPage();
    }

    public function render()
    {
        $permissions = $this->queryIzin()->paginate($this->perHalaman);

        $pendingSiswa = PermissionRequest::pending()->count();
        $pendingGuru = TeacherPermissionRequest::pending()->count();

        return view('livewire.izin.index', [
            'permissions' => $permissions,
            'pendingSiswa' => $pendingSiswa,
            'pendingGuru' => $pendingGuru,
            'detailPermission' => $this->izinId ? $this->getPermission() : null,
        ]);
    }

    protected function queryIzin()
    {
        if ($this->tipe === 'student') {
            return PermissionRequest::with(['student.class', 'approver'])
                ->when($this->cari !== '', function ($query) {
                    $query->whereHas('student', function ($q) {
                        $q->where('name', 'like', "%{$this->cari}%")
                          ->orWhere('nisn', 'like', "%{$this->cari}%");
                    });
                })
                ->when($this->statusFilter !== '', fn ($q) => $q->where('status', $this->statusFilter))
                ->when($this->jenisFilter !== '', fn ($q) => $q->where('type', $this->jenisFilter))
                ->latest();
        }

        return TeacherPermissionRequest::with(['teacher', 'approver'])
            ->when($this->cari !== '', function ($query) {
                $query->whereHas('teacher', function ($q) {
                    $q->where('name', 'like', "%{$this->cari}%")
                      ->orWhere('nip', 'like', "%{$this->cari}%");
                });
            })
            ->when($this->statusFilter !== '', fn ($q) => $q->where('status', $this->statusFilter))
            ->when($this->jenisFilter !== '', fn ($q) => $q->where('type', $this->jenisFilter))
            ->latest();
    }

    protected function getPermission()
    {
        if (! $this->izinId) {
            return null;
        }

        if ($this->tipe === 'student') {
            return PermissionRequest::with(['student.class', 'approver'])->find($this->izinId);
        }

        return TeacherPermissionRequest::with(['teacher', 'approver'])->find($this->izinId);
    }

    protected function createAttendanceRecords($permission): void
    {
        $startDate = $permission->start_date->copy();
        $endDate = $permission->end_date->copy();

        for ($date = $startDate; $date->lte($endDate); $date->addDay()) {
            if ($this->tipe === 'student') {
                Attendance::updateOrCreate(
                    ['nisn' => $permission->nisn, 'date' => $date->format('Y-m-d')],
                    ['status' => $permission->type, 'method' => 'manual', 'note' => "Permohonan #{$permission->id}"]
                );
            } else {
                TeacherAttendance::updateOrCreate(
                    ['teacher_id' => $permission->teacher_id, 'date' => $date->format('Y-m-d')],
                    ['status' => $permission->type, 'method' => 'manual', 'note' => "Permohonan #{$permission->id}"]
                );
            }
        }
    }
}
