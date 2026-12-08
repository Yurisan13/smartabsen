<?php

namespace App\Livewire\Siswa;

use App\Imports\StudentImport;
use Livewire\Component;
use Livewire\WithFileUploads;
use Maatwebsite\Excel\Facades\Excel;

class ImportSiswa extends Component
{
    use WithFileUploads;

    /** @var \Livewire\Features\SupportFileUploads\TemporaryUploadedFile|null */
    public $file = null;

    public bool $showModal = false;

    public ?string $successMessage = null;

    public ?string $errorMessage = null;

    public int $importedCount = 0;

    public int $skippedCount = 0;

    public array $validationErrors = [];

    protected $rules = [
        'file' => 'required|file|mimes:xlsx,xls,csv|max:5120', // max 5 MB
    ];

    protected $messages = [
        'file.required' => 'Pilih file Excel terlebih dahulu.',
        'file.mimes'    => 'Format file harus .xlsx, .xls, atau .csv.',
        'file.max'      => 'Ukuran file maksimal 5 MB.',
    ];

    public function openModal(): void
    {
        $this->resetState();
        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->resetState();
    }

    public function import(): void
    {
        $this->validate();
        $this->resetState(keepModal: true);

        try {
            $wrapper = new \App\Imports\StudentImportWrapper();

            Excel::import($wrapper, $this->file->getRealPath());

            $importer = $wrapper->sheetImporter;
            $this->importedCount   = $importer->importedCount;
            $this->skippedCount    = $importer->skippedCount;
            $this->validationErrors = collect($importer->failures())
                // Saring error kosong dari baris yang tidak diisi
                ->filter(function ($f) {
                    return !in_array('Kolom NISN wajib diisi.', $f->errors());
                })
                ->map(fn ($f) => 'Baris ' . $f->row() . ': ' . implode(', ', $f->errors()))
                ->toArray();

            // Hitung skipped count hanya dari yang bukan baris kosong
            $realFailures = collect($importer->failures())->filter(function ($f) {
                return !in_array('Kolom NISN wajib diisi.', $f->errors());
            });
            $this->skippedCount += count($realFailures);

            $this->successMessage = "Import selesai! {$this->importedCount} data berhasil diproses.";
            $this->file = null;

            // Refresh tabel siswa
            $this->dispatch('siswa-imported');

        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $this->validationErrors = collect($e->failures())
                ->map(fn ($f) => 'Baris ' . $f->row() . ' [' . $f->attribute() . ']: ' . implode(', ', $f->errors()))
                ->toArray();
            $this->errorMessage = 'Import gagal karena terdapat error validasi.';

        } catch (\Exception $e) {
            $this->errorMessage = 'Terjadi kesalahan: ' . $e->getMessage();
            \Log::error('StudentImport error: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
        }
    }

    public function downloadTemplate(): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $this->showModal = false;
        return response()->streamDownload(function () {
            // Redirect ke route download template
        }, 'template-import-siswa.xlsx');
    }

    public function render()
    {
        return view('livewire.siswa.import-siswa');
    }

    private function resetState(bool $keepModal = false): void
    {
        $this->successMessage   = null;
        $this->errorMessage     = null;
        $this->importedCount    = 0;
        $this->skippedCount     = 0;
        $this->validationErrors = [];

        if (!$keepModal) {
            $this->file = null;
        }
    }
}
