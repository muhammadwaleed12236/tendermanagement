<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Department;
use App\Models\ErpSystemSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class CompanyProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if ($user && !$user->hasPermission('company.profile')) {
            abort(403, 'Unauthorized access to Company Profile.');
        }
        $profile = self::mergedProfileData();
        $departmentsCount = Department::where('status', 'active')->count();
        $canEditProfile = $user && ($user->isAdmin() || $user->hasPermission('company.profile'));
        $pdfMeta = self::resolveProfilePdfFile();
        return view('company_profile.index', compact('profile', 'departmentsCount', 'canEditProfile', 'pdfMeta'));
    }

    public function officialPdf()
    {
        $user = auth()->user();
        if ($user && !$user->hasPermission('company.profile')) {
            abort(403, 'Unauthorized access to Company Profile.');
        }
        $profile = self::mergedProfileData();
        $departmentsCount = Department::where('status', 'active')->count();
        $pdfMeta = self::resolveProfilePdfFile();
        $hasOriginalPdf = $pdfMeta['path'] !== null;
        $canEditProfile = $user && ($user->isAdmin() || $user->hasPermission('company.profile'));

        return view('company_profile.official_pdf', compact('profile', 'departmentsCount', 'hasOriginalPdf', 'canEditProfile'));
    }

    public function updateSection(Request $request)
    {
        $user = auth()->user();
        if ($user && !$user->hasPermission('company.profile')) {
            abort(403, 'Unauthorized.');
        }

        $section = (string) $request->input('section', '');
        $current = self::mergedProfileData();

        if ($section === 'header_tax') {
            $data = $request->validate([
                'name' => 'required|string|max:160',
                'established' => 'required|string|max:80',
                'tagline' => 'required|string|max:240',
                'sub_tagline' => 'nullable|string|max:240',
                'cities_text' => 'required|string|max:300',
                'ntn' => 'required|string|max:60',
                'gst' => 'required|string|max:60',
                'srb' => 'required|string|max:60',
            ]);
            $current['name'] = trim($data['name']);
            $current['established'] = trim($data['established']);
            $current['tagline'] = trim($data['tagline']);
            if (!empty($data['sub_tagline'])) {
                $current['sub_tagline'] = trim($data['sub_tagline']);
            }
            $current['cities'] = array_values(array_filter(array_map('trim', preg_split('/[,|\n]+/', $data['cities_text']))));
            $current['ntn'] = trim($data['ntn']);
            $current['gst'] = trim($data['gst']);
            $current['srb'] = trim($data['srb']);
        } elseif ($section === 'overview') {
            $data = $request->validate([
                'status_badge' => 'required|string|max:240',
                'introduction' => 'required|string|max:2500',
                'vision' => 'required|string|max:1000',
                'mission' => 'required|string|max:1000',
                'license' => 'required|string|max:1000',
                'achievement' => 'required|string|max:1000',
            ]);
            foreach ($data as $k => $v) {
                $current[$k] = trim($v);
            }
        } elseif ($section === 'contact_keypoints') {
            $data = $request->validate([
                'proprietor' => 'required|string|max:180',
                'phone_primary' => 'required|string|max:60',
                'phone_secondary' => 'nullable|string|max:60',
                'email' => 'required|string|max:120',
                'website' => 'required|string|max:160',
                'address' => 'required|string|max:400',
                'key_points_text' => 'required|string|max:3000',
            ]);
            $current['proprietor'] = trim($data['proprietor']);
            $current['phone_primary'] = trim($data['phone_primary']);
            $current['phone_secondary'] = trim((string) ($data['phone_secondary'] ?? ''));
            $current['email'] = trim($data['email']);
            $current['website'] = trim($data['website']);
            $current['address'] = trim($data['address']);
            $current['key_points'] = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', $data['key_points_text']))));
        } elseif ($section === 'services') {
            $data = $request->validate([
                'services_general_text' => 'required|string|max:4000',
                'services_provider_text' => 'required|string|max:4000',
                'services_other_text' => 'nullable|string|max:3000',
            ]);
            $current['services_general'] = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', $data['services_general_text']))));
            $current['services_provider'] = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', $data['services_provider_text']))));
            $current['services_other'] = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string) ($data['services_other_text'] ?? '')))));
        } elseif ($section === 'clients') {
            $data = $request->validate([
                'clients_text' => 'required|string|max:6000',
            ]);
            $current['clients'] = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', $data['clients_text']))));
        } elseif ($section === 'about_business') {
            $data = $request->validate([
                'about_us' => 'required|string|max:2500',
                'why_choose_us' => 'required|string|max:1500',
            ]);
            $current['about_us'] = trim($data['about_us']);
            $current['why_choose_us'] = trim($data['why_choose_us']);
        } else {
            return back()->with('error', 'Unknown profile section.');
        }

        if (Schema::hasTable('erp_system_settings')) {
            ErpSystemSetting::updateOrCreate(
                [
                    'category' => 'company_profile',
                    'scope_type' => 'global',
                    'module_id' => null,
                    'setting_key' => 'profile_data_json',
                ],
                [
                    'sub_pages_scope' => true,
                    'setting_value' => json_encode($current, JSON_UNESCAPED_UNICODE),
                    'updated_by' => Auth::id(),
                ]
            );
        }

        ActivityLog::record(
            action: 'updated',
            module: 'Company Profile',
            description: "Updated Company Profile section [{$section}]."
        );

        return back()->with('success', 'Company profile section updated successfully.');
    }

    public function uploadPdf(Request $request)
    {
        $user = auth()->user();
        if ($user && !$user->hasPermission('company.profile')) {
            abort(403, 'Unauthorized access to Company Profile.');
        }

        @set_time_limit(180);

        $dir = storage_path('app/public/company_profile');
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }

        // Chunked upload path for large Company Profile PDFs exceeding PHP post_max_size/upload_max_filesize
        if ($request->filled('chunk_id')) {
            $validated = $request->validate([
                'chunk_id' => 'required|string|max:80',
                'chunk_index' => 'required|integer|min:0|max:500',
                'total_chunks' => 'required|integer|min:1|max:500',
                'original_name' => 'required|string|max:200',
                'chunk_data' => 'required|file|max:2048',
            ]);

            $safeId = preg_replace('/[^A-Za-z0-9_-]/', '', $validated['chunk_id']) ?: 'upload';
            $chunkDir = storage_path('app/temp_profile_chunks/' . $safeId . '_' . ($user?->id ?? 0));
            if (!is_dir($chunkDir)) {
                @mkdir($chunkDir, 0775, true);
            }

            $idx = (int) $validated['chunk_index'];
            $total = (int) $validated['total_chunks'];
            $partPath = $chunkDir . DIRECTORY_SEPARATOR . "part_{$idx}";
            $request->file('chunk_data')->move($chunkDir, "part_{$idx}");

            if ($idx + 1 < $total) {
                return response()->json(['ok' => true, 'completed' => false, 'chunk_index' => $idx]);
            }

            $storedName = 'Al-Madina-Profile-' . now('Asia/Karachi')->format('Ymd-His') . '.pdf';
            $finalPath = $dir . DIRECTORY_SEPARATOR . $storedName;
            $out = fopen($finalPath, 'wb');
            if (!$out) {
                \Illuminate\Support\Facades\File::deleteDirectory($chunkDir);
                return response()->json(['ok' => false, 'message' => 'Unable to save assembled PDF file.'], 500);
            }
            for ($i = 0; $i < $total; $i++) {
                $p = $chunkDir . DIRECTORY_SEPARATOR . "part_{$i}";
                if (!is_file($p)) {
                    fclose($out);
                    @unlink($finalPath);
                    \Illuminate\Support\Facades\File::deleteDirectory($chunkDir);
                    return response()->json(['ok' => false, 'message' => 'Missing upload chunk; please retry.'], 422);
                }
                fwrite($out, (string) file_get_contents($p));
            }
            fclose($out);
            \Illuminate\Support\Facades\File::deleteDirectory($chunkDir);

            $head = @file_get_contents($finalPath, false, null, 0, 5);
            if ($head !== '%PDF-') {
                @unlink($finalPath);
                return response()->json(['ok' => false, 'message' => 'Uploaded file must be a valid PDF document.'], 422);
            }

            $origName = $this->sanitizePdfDownloadName($validated['original_name']);
            $this->persistUploadedProfilePdf('company_profile/' . $storedName, $origName);
            session()->flash('success', "Updated Company Profile PDF ({$origName}) uploaded successfully. 'Download PDF' will now download this file.");

            return response()->json([
                'ok' => true,
                'completed' => true,
                'message' => "Updated company profile PDF [{$origName}] uploaded successfully.",
            ]);
        }

        // Standard direct upload path
        $request->validate([
            'profile_pdf' => 'required|file|mimes:pdf|max:102400',
        ], [
            'profile_pdf.required' => 'Please choose a PDF file to upload.',
            'profile_pdf.mimes' => 'Only PDF files are supported.',
            'profile_pdf.max' => 'PDF size must not exceed 100 MB.',
        ]);

        $file = $request->file('profile_pdf');
        $storedName = 'Al-Madina-Profile-' . now('Asia/Karachi')->format('Ymd-His') . '.pdf';
        $file->move($dir, $storedName);

        $origName = $this->sanitizePdfDownloadName($file->getClientOriginalName());
        $this->persistUploadedProfilePdf('company_profile/' . $storedName, $origName);

        if ($request->expectsJson()) {
            session()->flash('success', "Updated Company Profile PDF ({$origName}) uploaded successfully. 'Download PDF' will now download this file.");
            return response()->json([
                'ok' => true,
                'completed' => true,
                'message' => "Updated company profile PDF [{$origName}] uploaded successfully.",
            ]);
        }

        return back()->with('success', "Updated Company Profile PDF ({$origName}) uploaded successfully. 'Download PDF' will now download this file.");
    }

    private function persistUploadedProfilePdf(string $relativeStoragePath, string $downloadName): void
    {
        if (Schema::hasTable('erp_system_settings')) {
            $oldRel = ErpSystemSetting::where('category', 'company_profile')
                ->where('scope_type', 'global')
                ->where('setting_key', 'uploaded_pdf_path')
                ->value('setting_value');
            if ($oldRel && $oldRel !== $relativeStoragePath && str_starts_with($oldRel, 'company_profile/Al-Madina-Profile-')) {
                $oldAbs = storage_path('app/public/' . $oldRel);
                if (is_file($oldAbs)) {
                    @unlink($oldAbs);
                }
            }

            foreach ([
                'uploaded_pdf_path' => $relativeStoragePath,
                'uploaded_pdf_name' => $downloadName,
                'uploaded_pdf_at' => now('Asia/Karachi')->format('d-M-Y h:i A'),
            ] as $key => $val) {
                ErpSystemSetting::updateOrCreate(
                    [
                        'category' => 'company_profile',
                        'scope_type' => 'global',
                        'module_id' => null,
                        'setting_key' => $key,
                    ],
                    [
                        'sub_pages_scope' => true,
                        'setting_value' => $val,
                        'updated_by' => Auth::id(),
                    ]
                );
            }
        }

        ActivityLog::record(
            action: 'updated',
            module: 'Company Profile',
            description: "Uploaded updated Company Profile PDF [{$downloadName}]."
        );
    }

    private function sanitizePdfDownloadName(string $name): string
    {
        $clean = preg_replace('/[^A-Za-z0-9_\-. ]+/', '-', trim(basename($name))) ?: 'Al-Madina-Enterprises-Company-Profile.pdf';
        if (!str_ends_with(strtolower($clean), '.pdf')) {
            $clean .= '.pdf';
        }
        return $clean;
    }

    /**
     * Resolve the active downloadable Company Profile PDF (prioritizing user-uploaded updates).
     *
     * @return array{path:?string, filename:string, is_custom:bool, updated_at:?string, size:?string}
     */
    public static function resolveProfilePdfFile(): array
    {
        $defaultFilename = 'Al-Madina-Enterprises-Company-Profile.pdf';
        if (Schema::hasTable('erp_system_settings')) {
            $rel = ErpSystemSetting::where('category', 'company_profile')
                ->where('scope_type', 'global')
                ->where('setting_key', 'uploaded_pdf_path')
                ->value('setting_value');
            if ($rel) {
                $customAbs = storage_path('app/public/' . ltrim((string) $rel, '/'));
                if (is_file($customAbs) && (int) @filesize($customAbs) > 0) {
                    $customName = ErpSystemSetting::where('category', 'company_profile')
                        ->where('scope_type', 'global')
                        ->where('setting_key', 'uploaded_pdf_name')
                        ->value('setting_value') ?: basename($customAbs);
                    $updatedAt = ErpSystemSetting::where('category', 'company_profile')
                        ->where('scope_type', 'global')
                        ->where('setting_key', 'uploaded_pdf_at')
                        ->value('setting_value');
                    return [
                        'path' => $customAbs,
                        'filename' => $customName,
                        'is_custom' => true,
                        'updated_at' => $updatedAt,
                        'size' => self::humanFileSize((int) filesize($customAbs)),
                    ];
                }
            }
        }

        $candidates = [
            storage_path('app/public/company_profile/Al-Madina Enterprises Final Profile.pdf'),
            public_path('docs/Al-Madina Enterprises Final Profile.pdf'),
            'C:\\Users\\Abdullah\\Downloads\\Manage Dashboard Full Setting\\Manage Dashboard Full Setting\\Company Profile\\Al-Madina Enterprises Final Profile.pdf',
        ];
        foreach ($candidates as $path) {
            if ($path && is_file($path) && (int) @filesize($path) > 0) {
                return [
                    'path' => $path,
                    'filename' => $defaultFilename,
                    'is_custom' => false,
                    'updated_at' => null,
                    'size' => self::humanFileSize((int) filesize($path)),
                ];
            }
        }

        return ['path' => null, 'filename' => $defaultFilename, 'is_custom' => false, 'updated_at' => null, 'size' => null];
    }

    private static function humanFileSize(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1) . ' KB';
        }
        return $bytes . ' B';
    }

    public function downloadPdf(Request $request)
    {
        $user = auth()->user();
        if ($user && !$user->hasPermission('company.profile')) {
            abort(403, 'Unauthorized access to Company Profile.');
        }

        $resolved = self::resolveProfilePdfFile();
        $path = $resolved['path'];
        $downloadName = $resolved['filename'];

        if ($path && file_exists($path)) {
            if ($request->boolean('inline')) {
                return response()->file($path, [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'inline; filename="' . $downloadName . '"',
                ]);
            }
            return response()->download($path, $downloadName);
        }

        return redirect()->route('company.profile.official');
    }

    public static function mergedProfileData(): array
    {
        $defaults = self::defaultProfileData();
        if (!Schema::hasTable('erp_system_settings')) {
            return $defaults;
        }
        $row = ErpSystemSetting::where('category', 'company_profile')
            ->where('scope_type', 'global')
            ->where('setting_key', 'profile_data_json')
            ->first();
        if (!$row || !$row->setting_value) {
            return $defaults;
        }
        $decoded = json_decode((string) $row->setting_value, true);
        return is_array($decoded) ? array_merge($defaults, $decoded) : $defaults;
    }

    public static function defaultProfileData(): array
    {
        return [
            'name' => 'Al-Madina Enterprises',
            'tagline' => 'Empowering Your Growth, Our Prime Responsibility',
            'sub_tagline' => 'Your Trusted Source for Quality Supplies and Service Provider',
            'established' => '2004 (14-Jul-2004)',
            'proprietor' => 'Rizwanullah Khan S/O Rafaqatullah Khan',
            'status_badge' => "Government-Approved 'A' Class Service Provider & General Order Supplier",
            'cities' => ['Karachi', 'Hyderabad', 'Lahore', 'Islamabad', 'Gwadar'],
            'phone_primary' => '+92 300 2216873',
            'phone_secondary' => '+92 336 0305448',
            'email' => 'almadinaenterprises2000@gmail.com',
            'website' => 'almadinaenterprises.com.pk',
            'address' => 'B-26, 4th Floor, Faraz Avenue, Block-20, Near Jauhar Moore, Gulistan-e-Jauhar, Karachi',
            'ntn' => '2128115-7',
            'gst' => '1700212811518',
            'srb' => 'S-2128115-7',
            'about_us' => "We specialize as a government-approved 'A' Class service provider and general order supplier, committed to upholding the highest standards in supplying various materials to large corporate clients, especially government departments, since 2004. We have earned their complete confidence and genuine appreciation for delivering high-quality supplies and completing projects in a timely manner.",
            'why_choose_us' => 'We are trusted for our commitment to quality, efficiency, and personalized solutions. We ensure excellence with every order, contributing to the thriving success of your business.',
            'introduction' => 'Under the leadership of Mr. Rizwanullah Khan, son of Mr. Rafaqatullah Khan, Al-Madina Enterprises has been specialized as a General Order Supplier & Service Provider since 2004. The firm is registered with the Sales Tax (GST), Income Tax (NTN), and Sindh Revenue Board (SRB), trusted by large corporate and Government departments for delivering top-tier supplies and completing projects on time.',
            'vision' => 'To be a leading national partner in innovative supply chain & engineering solutions, driving positive change and fostering sustainable institutional growth.',
            'mission' => 'Empower Government & enterprise clients through cutting-edge solutions, ethical procurement practices, exceptional service, and 24/7 operational responsiveness.',
            'license' => 'Licensed by the Government of Pakistan since 2004; officially registered with FBR (NTN & STRN), SRB, and e-PADS.',
            'achievement' => "Recipient of Prestigious Appreciation & Performance Recognition for Excellence in General Order Supplies & Public Sector Services.",
            'key_points' => [
                'Unique and creative solutions aligned with client expectations',
                'Ethical adherence to public relations and PPRA/e-PADS principles',
                'Budget-appropriate & transparent institutional pricing',
                'Tailored communication & supply execution for special client needs',
                'Teamwork backed by strong technological tools & digital ERP tracking',
                '24/7 availability for urgent Government department assistance',
            ],
            'services_general' => [
                'Office Machinery & Equipment (Sound System, Intercom, PABX, AC, Photocopier, Generator)',
                'CCTV & Blast-Proofing / Physical Security Systems',
                'Computer Hardware, Software Items & Licensed IT Peripherals',
                'Office Furniture, Fixtures & Interior Decor',
                'Stationery Items, Printing & Panaflex Displays',
                'Educational Materials, Promotional Items & Uniforms',
                'Food & Refreshment Supplies & Event Management',
            ],
            'services_provider' => [
                'Comprehensive Repair & Maintenance (Machinery, Furniture, Office & Residential Buildings)',
                'Civil Works, Renovation, Plumbing & Electrical Infrastructure',
                'Telecommunication & Networking / ICT Infrastructure Solutions',
                'Computer Hardware & Enterprise Software Maintenance',
                'Office Fleet & Heavy Machinery Maintenance & Transportation of Goods',
                'Safety & Security: Fire Fighting Equipment, Perimeter Protection, Road Blockers, Access Control & Emergency Kits',
            ],
            'services_other' => [
                'CCTV Surveillance & Armored Door',
                'Safe Havens & Blast Proofing',
                'Fire Fighting Equipment & Safety Equipment',
                'Perimeter Protections & Road Blockers',
                'Emergency Kits & Force Entry Control',
                'Access Control & Automatic Door Alarm',
            ],
            'clients' => [
                'Accountant General Pakistan Revenue (AGPR), Karachi',
                'Accountant General Sindh, Karachi',
                'Federal Board of Revenue (FBR)',
                'Airports Security Force (ASF)',
                'National Accountability Bureau (NAB) Sindh',
                'Pakistan Meteorological Department HQs, Karachi',
                'Federal Public Service Commission (FPSC), Karachi',
                'Custom House Karachi',
                'Federal Treasury Office, Karachi',
                'Wafaqi Mohtasib Secretariat Regional Office, Karachi',
                'DG Audit Defence Services / Sindh / Inland Revenue & Local Councils',
                'Marine Fisheries Department, Government of Pakistan',
                'National Highways & Motorway Police (NHMP) South',
                'Provincial Election Commissioner Sindh (HQ), Karachi',
                'District & Sessions Court (Naushahro Feroze / Shikarpur)',
                'Border Health Services & Central Government Dispensaries, Karachi',
                'Survey of Pakistan & Geo Informatics Center',
                'Anti Corruption Establishment & Planning & Development Sindh',
                'Workers Welfare Board Sindh & Quaid-e-Azam Academy',
                'Pakistan Post & Animal Quarantine Department',
            ],
        ];
    }
}
