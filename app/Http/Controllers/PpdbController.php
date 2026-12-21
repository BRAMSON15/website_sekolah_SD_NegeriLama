<?php

namespace App\Http\Controllers;

use App\Models\PpdbRegistration;
use App\Services\PpdbService;
use App\Services\WebsiteContentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PpdbController extends Controller
{
    public function __construct(
        protected PpdbService $ppdbService,
        protected WebsiteContentService $websiteService
    ) {}

    public function create()
    {
        $settings = $this->websiteService->getSettings();

        if (($settings["ppdb_status"] ?? "open") !== "open") {
            return redirect()->route("ppdb")
                ->with("error", "Pendaftaran PPDB saat ini ditutup. Silakan pantau informasi gelombang berikutnya di halaman ini.");
        }

        return view("pages.ppdb-register", compact("settings"));
    }

    public function store(Request $request)
    {
        $settings = $this->websiteService->getSettings();

        if (($settings["ppdb_status"] ?? "open") !== "open") {
            return redirect()->route("ppdb")
                ->with("error", "Pendaftaran PPDB saat ini ditutup, sehingga data tidak dapat dikirim.");
        }

        try {
            // Validate registration data using service
            $validated = $this->ppdbService->validateRegistration($request->all());

            // Handle file uploads using service
            $uploadedFiles = $this->ppdbService->handleSupportingFileUploads($request);
            $validated = array_merge($validated, $uploadedFiles);

            // Register using service (includes activity recording)
            $registration = $this->ppdbService->register($validated);
            $ownedIds = $request->session()->get("ppdb_owned_registration_ids", []);
            $ownedIds[] = $registration->public_id;
            $request->session()->put("ppdb_owned_registration_ids", array_values(array_unique($ownedIds)));

            return redirect()->route("ppdb.success", $registration)
                ->with("success", "Pendaftaran PPDB berhasil dikirim.");

        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            \Log::error("PPDB Registration Error", [
                "message" => $e->getMessage(),
                "file" => $e->getFile(),
                "line" => $e->getLine(),
                "trace" => $e->getTraceAsString(),
            ]);

            return back()
                ->with("error", "Terjadi kesalahan saat memproses pendaftaran: " . $e->getMessage() . ". Silakan coba lagi atau hubungi admin.")
                ->withInput();
        }
    }

    public function success(Request $request, PpdbRegistration $registration)
    {
        $this->ensureOwnedRegistration($request, $registration);
        $settings = $this->websiteService->getSettings();
        return response(view("pages.ppdb-success", compact("settings", "registration")))
            ->withHeaders(["Cache-Control" => "private, no-store, max-age=0", "Referrer-Policy" => "no-referrer"]);
    }

    public function printProof(Request $request, PpdbRegistration $registration)
    {
        $this->ensureOwnedRegistration($request, $registration);
        $settings = $this->websiteService->getSettings();
        return response(view("pages.ppdb-print-proof", compact("settings", "registration")))
            ->withHeaders(["Cache-Control" => "private, no-store, max-age=0", "Referrer-Policy" => "no-referrer"]);
    }

    public function downloadProofPdf(Request $request, PpdbRegistration $registration)
    {
        $this->ensureOwnedRegistration($request, $registration);
        $settings = $this->websiteService->getSettings();
        $export = $this->ppdbService->generateSingleProofPdf($registration, $settings);

        return response($export["content"])
            ->header("Content-Type", "application/pdf")
            ->header("Content-Disposition", "attachment; filename=\"".$export["filename"]."\"")
            ->header("Cache-Control", "private, no-store, max-age=0")
            ->header("Referrer-Policy", "no-referrer");
    }

    public function printProofAdmin(PpdbRegistration $registration)
    {
        $settings = $this->websiteService->getSettings();

        return response(view("pages.ppdb-print-proof", [
            "settings" => $settings,
            "registration" => $registration,
            "isAdminProof" => true,
        ]))->withHeaders(["Cache-Control" => "private, no-store, max-age=0", "Referrer-Policy" => "no-referrer"]);
    }

    public function downloadProofPdfAdmin(PpdbRegistration $registration)
    {
        $settings = $this->websiteService->getSettings();
        $export = $this->ppdbService->generateSingleProofPdf($registration, $settings);

        return response($export["content"])
            ->header("Content-Type", "application/pdf")
            ->header("Content-Disposition", "attachment; filename=\"".$export["filename"]."\"")
            ->header("Cache-Control", "private, no-store, max-age=0")
            ->header("Referrer-Policy", "no-referrer");
    }

    private function ensureOwnedRegistration(Request $request, PpdbRegistration $registration): void
    {
        $ownedIds = $request->session()->get("ppdb_owned_registration_ids", []);

        if (! in_array($registration->public_id, $ownedIds, true)) {
            abort(403);
        }
    }

    public function index()
    {
        $settings = $this->websiteService->getSettings();
        return view("admin.ppdb.index", compact("settings"));
    }

    public function monitoringDashboard()
    {
        $settings = $this->websiteService->getSettings();
        return view("admin.ppdb.monitoring", compact("settings"));
    }

    public function exportPdf()
    {
        $settings = $this->websiteService->getSettings();
        $export = $this->ppdbService->generatePdfExport($settings);

        return response($export["content"])
            ->header("Content-Type", "application/pdf")
            ->header("Content-Disposition", "attachment; filename=\"".$export["filename"]."\"");
    }

    public function exportExcel()
    {
        $settings = $this->websiteService->getSettings();
        $export = $this->ppdbService->generateExcelExport($settings);

        return response($export["content"])
            ->header("Content-Type", "application/vnd.ms-excel; charset=UTF-8")
            ->header("Content-Disposition", "attachment; filename=\"".$export["filename"]."\"")
            ->header("Pragma", "no-cache")
            ->header("Expires", "0");
    }
    public function document(PpdbRegistration $registration, string $type)
{
    abort_unless(in_array($type, ['kk', 'akte', 'rapor'], true), 404);

    $path = $registration->{"supporting_file_{$type}"};

    abort_unless($path && Storage::disk('local')->exists($path), 404);

    return Storage::disk('local')->response($path);
}
}
