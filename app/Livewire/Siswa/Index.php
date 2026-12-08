<?php

namespace App\Livewire\Siswa;

use App\Models\ClassModel;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $cari = '';

    public string $kelasFilter = '';

    public string $statusFilter = '';

    public string $wajahFilter = '';

    public int $perHalaman = 15;

    public string $urutkan = 'created_at';

    public string $arahUrut = 'desc';

    public array $dipilih = [];

    public bool $pilihSemua = false;

    protected $listeners = ['siswa-imported' => '$refresh'];

    protected $queryString = [
        'cari' => ['except' => ''],
        'kelasFilter' => ['except' => ''],
        'statusFilter' => ['except' => ''],
        'wajahFilter' => ['except' => ''],
    ];

    public function updatedCari(): void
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
            ? $this->querySiswa()->limit($this->perHalaman)->pluck('nisn')->map(fn ($nisn) => (string) $nisn)->toArray()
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
        $this->reset(['cari', 'kelasFilter', 'statusFilter', 'wajahFilter', 'dipilih', 'pilihSemua']);
        $this->resetPage();
    }

    public function hapus(string $nisn): void
    {
        $student = Student::whereKey($nisn)->firstOrFail();

        DB::transaction(function () use ($student) {
            $student->attendances()->delete();
            $student->permissionRequests()->delete();

            if ($student->face_photo) {
                Storage::delete($student->face_photo);
            }

            $student->delete();
        });

        $this->dipilih = array_values(array_filter($this->dipilih, fn ($item) => $item !== $nisn));
        $this->dispatch('notify', type: 'success', message: 'Data siswa berhasil dihapus.');
    }

    public function bulkHapus(): void
    {
        $nisnTerpilih = $this->dipilih;

        if (count($nisnTerpilih) === 0) {
            $this->dispatch('notify', type: 'warning', message: 'Pilih siswa terlebih dahulu.');
            return;
        }

        DB::transaction(function () use ($nisnTerpilih) {
            Student::whereIn('nisn', $nisnTerpilih)->get()->each(function (Student $student) {
                $student->attendances()->delete();
                $student->permissionRequests()->delete();

                if ($student->face_photo) {
                    Storage::delete($student->face_photo);
                }

                $student->delete();
            });
        });

        $this->reset(['dipilih', 'pilihSemua']);
        $this->dispatch('notify', type: 'success', message: 'Data siswa terpilih berhasil dihapus.');
    }

    public function render()
    {
        return view('livewire.siswa.index', [
            'students' => $this->querySiswa()->paginate($this->perHalaman),
            'classes' => ClassModel::active()->orderBy('name')->get(),
            'totalSiswa' => Student::count(),
            'totalAktif' => Student::active()->count(),
            'totalWajah' => Student::hasFaceDescriptor()->count(),
        ]);
    }

    protected function querySiswa()
    {
        return Student::with('class')
            ->when($this->cari !== '', fn ($query) => $query->search($this->cari))
            ->when($this->kelasFilter !== '', fn ($query) => $query->byClass($this->kelasFilter))
            ->when($this->statusFilter !== '', fn ($query) => $query->where('status', $this->statusFilter))
            ->when($this->wajahFilter === 'yes', fn ($query) => $query->hasFaceDescriptor())
            ->when($this->wajahFilter === 'no', fn ($query) => $query->whereNull('face_descriptor'))
            ->orderBy($this->urutkan, $this->arahUrut);
    }
}
