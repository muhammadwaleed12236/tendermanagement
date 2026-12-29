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
        return view('company_profile.index', compact('profile', 'departmentsCount', 'canEditProfile'));
    }

    public function officialPdf()
    {
        $user = auth()->user();
        if ($user && !$user->hasPermission('company.profile')) {
            abort(403, 'Unauthorized access to Company Profile.');
        }
        $profile = self::mergedProfileData();
        $departmentsCount = Department::where('status', 'active')->count();
        $hasOriginalPdf = file_exists(public_path('docs/Al-Madina Enterprises Final Profile.pdf'))
            || file_exists(storage_path('app/public/company_profile/Al-Madina Enterprises Final Profile.pdf'));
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

    public function downloadPdf(Request $request)
    {
        $user = auth()->user();
        if ($user && !$user->hasPermission('company.profile')) {
            abort(403, 'Unauthorized access to Company Profile.');
        }
        $candidates = [
            public_path('docs/Al-Madina Enterprises Final Profile.pdf'),
            storage_path('app/public/company_profile/Al-Madina Enterprises Final Profile.pdf'),
            'C:\\Users\\Abdullah\\Downloads\\Manage Dashboard Full Setting\\Manage Dashboard Full Setting\\Company Profile\\Al-Madina Enterprises Final Profile.pdf',
        ];

        foreach ($candidates as $path) {
            if ($path && file_exists($path)) {
                if ($request->boolean('inline')) {
                    return response()->file($path, [
                        'Content-Type' => 'application/pdf',
                        'Content-Disposition' => 'inline; filename="Al-Madina-Enterprises-Company-Profile.pdf"',
                    ]);
                }
                return response()->download($path, 'Al-Madina-Enterprises-Company-Profile.pdf');
            }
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
