<?php

namespace App\Livewire\Kelas;

use App\Models\ClassModel;
use App\Models\Teacher;
use Livewire\Component;

class Index extends Component
{
    public string $cari = '';

    public string $tingkatFilter = '';

    public string $jurusanFilter = '';

    public string $statusFilter = '';

    public string $urutkan = 'grade';

    public string $arahUrut = 'asc';

    public bool $modalBuka = false;

    public bool $modeEdit = false;

    public ?int $kelasId = null;

    public string $nama = '';

    public string $tingkat = 'X';

    public string $jurusan = '';

    public string $tahunAjaran = '';

    public string $statusKelas = 'active';

    public ?int $waliKelasId = null;

    protected array $messages = [
        'nama.required'        => 'Nama kelas wajib diisi.',
        'nama.max'             => 'Nama kelas maksimal 255 karakter.',
        'tingkat.required'     => 'Tingkat wajib dipilih.',
        'tahunAjaran.required' => 'Tahun ajaran wajib diisi.',
        'tahunAjaran.max'      => 'Format tahun ajaran tidak valid.',
        'statusKelas.required' => 'Status wajib dipilih.',
        'statusKelas.in'       => 'Status tidak valid.',
        'waliKelasId.exists'   => 'Guru wali kelas tidak ditemukan.',
    ];

    public function openModalTambah(): void
    {
        $this->resetForm();
        $this->modeEdit = false;
        $this->modalBuka = true;
    }

    public function openModalEdit(int $id): void
    {
        $kelas = ClassModel::findOrFail($id);
        $this->kelasId       = $kelas->id;
        $this->nama          = $kelas->name;
        $this->tingkat       = $kelas->grade;
        $this->jurusan       = $kelas->major ?? '';
        $this->tahunAjaran   = $kelas->academic_year;
        $this->statusKelas   = $kelas->status;
        $this->waliKelasId   = $kelas->homeroom_teacher_id;
        $this->modeEdit      = true;
        $this->modalBuka     = true;
    }

    public function tutupModal(): void
    {
        $this->modalBuka = false;
        $this->resetForm();
    }

    public function simpan(): void
    {
        $validated = $this->validate([
            'nama'        => 'required|string|max:255',
            'tingkat'     => 'required|string|max:10',
            'jurusan'     => 'nullable|string|max:100',
            'tahunAjaran' => 'required|string|max:20',
            'statusKelas' => 'required|in:active,inactive',
            'waliKelasId' => 'nullable|exists:teachers,nip',
        ]);

        // Cek apakah guru sudah menjadi wali kelas di kelas lain
        if ($this->waliKelasId) {
            $query = ClassModel::where('homeroom_teacher_id', $this->waliKelasId);
            if ($this->modeEdit && $this->kelasId) {
                $query->where('id_kelas', '!=', $this->kelasId);
            }
            if ($query->exists()) {
                $guru = Teacher::find($this->waliKelasId);
                $this->addError('waliKelasId', "Guru {$guru->name} sudah menjadi wali kelas di kelas lain.");
                return;
            }
        }

        $data = [
            'name'                 => $validated['nama'],
            'grade'                => $validated['tingkat'],
            'major'                => $validated['jurusan'] ?: null,
            'academic_year'        => $validated['tahunAjaran'],
            'status'               => $validated['statusKelas'],
            'homeroom_teacher_id'  => $this->waliKelasId ?: null,
        ];

        if ($this->modeEdit && $this->kelasId) {
            $kelas = ClassModel::findOrFail($this->kelasId);
            $kelas->update($data);
            $this->dispatch('notify', type: 'success', message: 'Kelas berhasil diperbarui.');
        } else {
            ClassModel::create($data);
            $this->dispatch('notify', type: 'success', message: 'Kelas berhasil ditambahkan.');
        }

        $this->tutupModal();
    }

    public function hapus(int $id): void
    {
        $kelas = ClassModel::findOrFail($id);

        if ($kelas->students()->count() > 0) {
            $this->dispatch('notify', type: 'error', message: 'Tidak dapat menghapus kelas yang masih memiliki siswa.');
            return;
        }

        $kelas->delete();
        $this->dispatch('notify', type: 'success', message: 'Kelas berhasil dihapus.');
    }

    public function sortKolom(string $kolom): void
    {
        if ($this->urutkan === $kolom) {
            $this->arahUrut = $this->arahUrut === 'asc' ? 'desc' : 'asc';
            return;
        }

        $this->urutkan  = $kolom;
        $this->arahUrut = 'asc';
    }

    public function resetFilter(): void
    {
        $this->reset(['cari', 'tingkatFilter', 'jurusanFilter', 'statusFilter']);
    }

    public function render()
    {
        $classes = ClassModel::withCount('students')
            ->with('homeroomTeacher')
            ->when($this->cari !== '', fn ($q) => $q->where('name', 'like', "%{$this->cari}%"))
            ->when($this->tingkatFilter !== '', fn ($q) => $q->byGrade($this->tingkatFilter))
            ->when($this->jurusanFilter !== '', fn ($q) => $q->byMajor($this->jurusanFilter))
            ->when($this->statusFilter !== '', fn ($q) => $q->where('status', $this->statusFilter))
            ->orderBy($this->urutkan, $this->arahUrut)
            ->orderBy('name')
            ->get();

        $jurusans = ClassModel::whereNotNull('major')->where('major', '!=', '')->distinct()->pluck('major')->sort()->values();

        // Hanya guru aktif yang bisa dijadikan wali kelas
        $guruAktif = Teacher::active()
            ->orderBy('name')
            ->get(['id', 'name', 'nip', 'subject']);

        return view('livewire.kelas.index', [
            'classes'    => $classes,
            'jurusans'   => $jurusans,
            'guruAktif'  => $guruAktif,
            'totalKelas' => ClassModel::count(),
            'totalAktif' => ClassModel::active()->count(),
            'totalSiswa' => \App\Models\Student::count(),
        ]);
    }

    protected function resetForm(): void
    {
        $this->reset(['kelasId', 'nama', 'tingkat', 'jurusan', 'tahunAjaran', 'statusKelas', 'waliKelasId', 'modeEdit']);
        $this->tingkat     = 'X';
        $this->statusKelas = 'active';
        $this->tahunAjaran = now()->year . '/' . (now()->year + 1);
        $this->resetErrorBag();
    }
}
