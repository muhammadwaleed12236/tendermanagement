<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;

class CompanyProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if ($user && !$user->hasPermission('company.profile')) {
            abort(403, 'Unauthorized access to Company Profile.');
        }
        $profile = self::defaultProfileData();
        $departmentsCount = Department::where('status', 'active')->count();
        return view('company_profile.index', compact('profile', 'departmentsCount'));
    }

    public function downloadPdf()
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
                return response()->download($path, 'Al-Madina-Enterprises-Company-Profile.pdf');
            }
        }

        return back()->with('info', 'Print-ready Company Profile preview can be saved via Print / Save PDF.');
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
