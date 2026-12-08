<?php

namespace App\Livewire\Guru;

use App\Models\Teacher;
use App\Models\TeacherAttendance;
use App\Models\TeacherPermissionRequest;
use App\Models\ClassModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $cari = '';

    public string $tipeFilter = '';

    public string $statusFilter = '';

    public string $wajahFilter = '';

    public int $perHalaman = 15;

    public string $urutkan = 'created_at';

    public string $arahUrut = 'desc';

    public array $dipilih = [];

    public bool $pilihSemua = false;

    protected $queryString = [
        'cari' => ['except' => ''],
        'tipeFilter' => ['except' => ''],
        'statusFilter' => ['except' => ''],
        'wajahFilter' => ['except' => ''],
    ];

    public function updatedCari(): void
    {
        $this->resetPage();
    }

    public function updatedTipeFilter(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatedWajahFilter(): void
    {
        $this->resetPage();
    }

    public function updatedPerHalaman(): void
    {
        $this->resetPage();
    }

    public function updatedPilihSemua(bool $value): void
    {
        $this->dipilih = $value
            ? $this->queryGuru()->limit($this->perHalaman)->pluck('id')->map(fn ($id) => (string) $id)->toArray()
            : [];
    }

    public function sortKolom(string $kolom): void
    {
        if ($this->urutkan === $kolom) {
            $this->arahUrut = $this->arahUrut === 'asc' ? 'desc' : 'asc';
            return;
        }

        $this->urutkan = $kolom;
        $this->arahUrut = 'asc';
    }

    public function resetFilter(): void
    {
        $this->reset(['cari', 'tipeFilter', 'statusFilter', 'wajahFilter', 'dipilih', 'pilihSemua']);
        $this->resetPage();
    }

    public function hapus(int $id): void
    {
        $teacher = Teacher::findOrFail($id);

        DB::transaction(function () use ($teacher) {
            // Null out homeroom class reference to avoid constraint issues
            ClassModel::where('homeroom_teacher_id', $teacher->id)
                ->update(['homeroom_teacher_id' => null]);

            // Delete related attendance records
            TeacherAttendance::where('teacher_id', $teacher->id)->delete();

            // Delete related permission request records
            TeacherPermissionRequest::where('teacher_id', $teacher->id)->delete();

            // Delete face photo if exists
            if ($teacher->face_photo) {
                Storage::delete($teacher->face_photo);
            }

            $teacher->delete();
        });

        $this->dipilih = array_values(array_filter($this->dipilih, fn ($item) => (int) $item !== $id));
        $this->dispatch('notify', type: 'success', message: 'Data guru berhasil dihapus.');
    }

    public function bulkHapus(): void
    {
        $ids = array_map('intval', $this->dipilih);

        if (count($ids) === 0) {
            $this->dispatch('notify', type: 'warning', message: 'Pilih guru terlebih dahulu.');
            return;
        }

        DB::transaction(function () use ($ids) {
            // Null out homeroom class references
            ClassModel::whereIn('homeroom_teacher_id', $ids)
                ->update(['homeroom_teacher_id' => null]);

            // Delete related attendance records
            TeacherAttendance::whereIn('teacher_id', $ids)->delete();

            // Delete related permission request records
            TeacherPermissionRequest::whereIn('teacher_id', $ids)->delete();

            Teacher::whereIn('id', $ids)->get()->each(function (Teacher $teacher) {
                if ($teacher->face_photo) {
                    Storage::delete($teacher->face_photo);
                }
                $teacher->delete();
            });
        });

        $this->reset(['dipilih', 'pilihSemua']);
        $this->dispatch('notify', type: 'success', message: 'Data guru terpilih berhasil dihapus.');
    }

    public function render()
    {
        return view('livewire.guru.index', [
            'teachers' => $this->queryGuru()->paginate($this->perHalaman),
            'totalGuru' => Teacher::count(),
            'totalAktif' => Teacher::active()->count(),
            'totalWajah' => Teacher::hasFaceDescriptor()->count(),
            'totalPns' => Teacher::pns()->count(),
        ]);
    }

    protected function queryGuru()
    {
        return Teacher::query()
            ->with('homeroomClass')
            ->when($this->cari !== '', fn ($query) => $query->search($this->cari))
            ->when($this->tipeFilter !== '', fn ($query) => $query->byEmployeeType($this->tipeFilter))
            ->when($this->statusFilter !== '', fn ($query) => $query->where('status', $this->statusFilter))
            ->when($this->wajahFilter === 'yes', fn ($query) => $query->hasFaceDescriptor())
            ->when($this->wajahFilter === 'no', fn ($query) => $query->whereNull('face_descriptor'))
            ->orderBy($this->urutkan, $this->arahUrut);
    }
}
