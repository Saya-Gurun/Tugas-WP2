<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Claim;
use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $stats = [
            'lost' => Report::where('jenis', 'hilang')->where('is_archived', false)->count(),
            'found' => Report::where('jenis', 'temuan')->where('is_archived', false)->count(),
            'returned' => Report::where('status', 'Selesai')->where('is_archived', true)->count(),
        ];

        return view('public.home', [
            'stats' => $stats,
            'latestLost' => $this->publicReports('lost')->take(3)->get(),
            'latestFound' => $this->publicReports('found')->take(3)->get(),
        ]);
    }

    public function catalog(Request $request, string $type): View
    {
        abort_unless(in_array($type, ['lost', 'found'], true), 404);

        $reports = $this->publicReports($type)
            ->when($request->filled('q'), fn ($query) => $query->where(function ($query) use ($request) {
                $query->where('nama_barang', 'like', '%'.$request->string('q').'%')
                    ->orWhere('warna', 'like', '%'.$request->string('q').'%')
                    ->orWhere('nomor_laporan', 'like', '%'.$request->string('q').'%');
            }))
            ->when($request->filled('category'), fn ($query) => $query->where('kategori_id', $request->integer('category')))
            ->when($request->filled('location'), fn ($query) => $query->where('lokasi', 'like', '%'.$request->string('location').'%'))
            ->when($request->filled('date'), fn ($query) => $query->whereDate('tanggal_kejadian', $request->date('date')))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->paginate(9)
            ->withQueryString();

        return view('public.catalog', [
            'type' => $type,
            'reports' => $reports,
            'categories' => Category::orderBy('nama')->get(),
        ]);
    }

    public function reportForm(Request $request): View
    {
        return view('public.report-form', [
            'categories' => Category::orderBy('nama')->get(),
            'type' => $request->get('type', 'lost'),
        ]);
    }

    public function storeReport(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:lost,found'],
            'item_name' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'exists:kategori_barang,id'],
            'color' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:2000'],
            'special_marks' => ['required', 'string', 'max:1000'],
            'location' => ['required', 'string', 'max:200'],
            'incident_date' => ['required', 'date', 'before_or_equal:today'],
            'reporter_name' => ['required', 'string', 'max:150'],
            'reporter_whatsapp' => ['required', 'string', 'max:30'],
            'reporter_email' => ['required', 'email', 'max:150'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'without_photo' => ['nullable', 'boolean'],
        ]);

        if ($validated['type'] === 'lost' && ! $request->hasFile('photo')) {
            return back()->withErrors(['photo' => 'Foto wajib diunggah untuk laporan barang hilang.'])->withInput();
        }

        if ($validated['type'] === 'found' && ! $request->hasFile('photo') && ! $request->boolean('without_photo')) {
            return back()->withErrors(['photo' => 'Unggah foto atau pilih pengecualian jika foto belum tersedia.'])->withInput();
        }

        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store('reports', 'public')
            : null;

        $report = Report::create([
            ...$validated,
            'report_number' => $this->generateNumber('TMN-'.($validated['type'] === 'lost' ? 'H' : 'T'), 'laporan_barang', 'nomor_laporan'),
            'photo_path' => $photoPath,
            'status' => 'Pending',
        ]);

        return redirect()->route('public.report.form')
            ->with('created_report_number', $report->report_number);
    }

    public function storeClaim(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'report_id' => ['required', 'exists:laporan_barang,id'],
            'claimant_name' => ['required', 'string', 'max:150'],
            'claimant_whatsapp' => ['required', 'string', 'max:30'],
            'claimant_email' => ['required', 'email', 'max:150'],
            'claim_reason' => ['required', 'string', 'max:2000'],
            'special_marks' => ['required', 'string', 'max:1000'],
            'ownership_evidence' => ['required', 'string', 'max:1000'],
            'evidence_photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'statement_accepted' => ['accepted'],
        ]);

        $claim = DB::transaction(function () use ($validated, $request): Claim {
            $report = Report::whereKey($validated['report_id'])
                ->where('jenis', 'temuan')
                ->where('status', 'Disetujui')
                ->where('is_archived', false)
                ->lockForUpdate()
                ->firstOrFail();
            $evidencePhotoPath = $request->file('evidence_photo')->store('claims', 'public');

            $claim = Claim::create([
                ...$validated,
                'claim_number' => $this->generateNumber('KLM', 'pengajuan_klaim', 'nomor_klaim'),
                'evidence_photo_path' => $evidencePhotoPath,
                'statement_accepted' => true,
                'status' => 'Pending',
            ]);

            $report->update(['status' => 'In Process']);

            return $claim;
        });

        return back()->with('created_claim_number', $claim->claim_number);
    }

    public function track(Request $request): View
    {
        $request->validate(['number' => ['required', 'string', 'max:50']]);
        $number = strtoupper(trim($request->string('number')));

        $record = Report::where('nomor_laporan', $number)->first()
            ?? Claim::with('report')->where('nomor_klaim', $number)->first();

        abort_if(! $record, 404);

        return view('public.track-result', ['record' => $record]);
    }

    public function about(): View
    {
        return view('public.about');
    }

    private function publicReports(string $type)
    {
        return Report::with('category')
            ->where('jenis', $type === 'lost' ? 'hilang' : 'temuan')
            ->where('is_archived', false)
            ->whereIn('status', ['Disetujui', 'Dalam Proses', 'Selesai'])
            ->latest('tanggal_kejadian');
    }

    private function generateNumber(string $prefix, string $table, string $column): string
    {
        $date = now()->format('Ymd');
        $sequence = (int) DB::table($table)->where($column, 'like', "{$prefix}-{$date}-%")->count() + 1;

        return sprintf('%s-%s-%04d', $prefix, $date, $sequence);
    }
}
