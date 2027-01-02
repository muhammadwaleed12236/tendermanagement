<?php

namespace App\Services;

use App\Models\ErpSystemSetting;
use Illuminate\Support\Facades\Cache;
use Throwable;

class PopupLanguageService
{
    public const SETTING_CATEGORY = 'popup_language';
    public const SETTING_SCOPE = 'global';
    public const SETTING_KEY = 'language';

    public const LANG_ENGLISH = 'en';
    public const LANG_ROMAN_URDU = 'roman_ur';

    public const CACHE_KEY = 'erp_global_popup_language_v1';

    public const SUPPORTED_LANGUAGES = [
        self::LANG_ENGLISH => 'English',
        self::LANG_ROMAN_URDU => 'Roman Urdu',
    ];

    public static function currentLanguage(): string
    {
        try {
            $cached = Cache::get(self::CACHE_KEY);
            if (is_string($cached) && array_key_exists($cached, self::SUPPORTED_LANGUAGES)) {
                return $cached;
            }

            $value = ErpSystemSetting::query()
                ->where('category', self::SETTING_CATEGORY)
                ->where('scope_type', self::SETTING_SCOPE)
                ->where('setting_key', self::SETTING_KEY)
                ->value('setting_value');

            $lang = array_key_exists((string) $value, self::SUPPORTED_LANGUAGES)
                ? (string) $value
                : self::LANG_ENGLISH;

            Cache::forever(self::CACHE_KEY, $lang);
            return $lang;
        } catch (Throwable) {
            return self::LANG_ENGLISH;
        }
    }

    public static function setLanguage(string $language, ?int $userId = null): string
    {
        $normalized = array_key_exists($language, self::SUPPORTED_LANGUAGES)
            ? $language
            : self::LANG_ENGLISH;

        ErpSystemSetting::updateOrCreate(
            [
                'category' => self::SETTING_CATEGORY,
                'scope_type' => self::SETTING_SCOPE,
                'module_id' => 'global',
                'sub_pages_scope' => 'all',
                'setting_key' => self::SETTING_KEY,
            ],
            [
                'setting_value' => $normalized,
                'updated_by' => $userId,
            ]
        );

        Cache::forever(self::CACHE_KEY, $normalized);

        return $normalized;
    }

    /**
     * Full dictionary payload consumed by the global software popup engine
     * (erp_global_popup.blade.php) when Roman Urdu mode is active.
     * Scope is strictly the 6+1 global software popup variants (info, success,
     * warning, error, delete, confirm, reminder) and never touches bank popups.
     */
    public static function dictionaryPayload(): array
    {
        return [
            'titles' => [
                'Information' => 'Maloomat',
                'Success' => 'Kamyabi',
                'Warning' => 'Intibah',
                'Error' => 'Kharabi',
                'Confirm Delete' => 'Delete Ki Tasdeeq',
                'Confirmation' => 'Tasdeeq',
                'Reminder' => 'Yaad-Dahani',
                'Notice' => 'Zaroori Ittila',
                'Alert' => 'Intibah',
                'Validation Error' => 'Validation Ki Ghalti',
                'Validation Errors' => 'Validation Ki Ghaltiyan',
                'Cannot Import' => 'Import Nahi Ho Sakta',
                'Import Error' => 'Import Mein Masla',
                'Parse Error' => 'File Parhne Mein Masla',
                'Upload Error' => 'Upload Mein Masla',
                'Access Denied' => 'Ijazat Nahi Hai',
                'Duplicate Token' => 'Duplicate Token',
                'Duplicate Token Error' => 'Duplicate Token Ki Ghalti',
                'Duplicate Entry' => 'Duplicate Entry',
                'Budget Exceeded' => 'Budget Had Se Zyada Hai',
                'Save Confirmation' => 'Save Ki Tasdeeq',
                'Discard Changes' => 'Tabdeeliyan Chhor Den?',
            ],
            'headings' => [
                'Upcoming Task' => 'Aanay Wala Kaam',
                'Task Reminder' => 'Kaam Ki Yaad-Dahani',
                'Overdue Task' => 'Waqt Guzar Chuka Kaam',
                'Pending Reminder' => 'Baqi Kaam Ki Yaad-Dahani',
                'Scheduled Task' => 'Tay Shuda Kaam',
            ],
            'buttons' => [
                'OK' => 'Theek Hai',
                'Ok' => 'Theek Hai',
                'Done' => 'Mukammal',
                'Close' => 'Band Karen',
                'Cancel' => 'Mansookh',
                'Delete' => 'Delete Karen',
                'Remove' => 'Hataen',
                'Update' => 'Update Karen',
                'Save' => 'Save Karen',
                'Proceed' => 'Aage Barhen',
                'Continue' => 'Jari Rakhen',
                'Confirm' => 'Tasdeeq Karen',
                'Discard' => 'Chhor Den',
                'Stay' => 'Yahin Rahen',
                'Yes' => 'Haan',
                'No' => 'Nahi',
                'Yes, Submit' => 'Haan, Submit Karen',
                'Yes, Confirm' => 'Haan, Tasdeeq Karen',
                'Yes, Proceed' => 'Haan, Aage Barhen',
                'Yes, Delete' => 'Haan, Delete Karen',
                'Yes, Update' => 'Haan, Update Karen',
                'Yes, Continue' => 'Haan, Jari Rakhen',
                'Yes, Match' => 'Haan, Match Karen',
                'No, Cancel' => 'Nahi, Mansookh',
                'No, Keep' => 'Nahi, Rakhen',
                'Snooze' => 'Baad Mein',
                'View' => 'Dekhen',
                'View Task' => 'Kaam Dekhen',
                'View Invoice' => 'Invoice Dekhen',
                'View Bill' => 'Bill Dekhen',
                'View Record' => 'Record Dekhen',
                'View Details' => 'Tafseel Dekhen',
            ],
            'duePrefix' => 'Akhri Tareekh:',
            'exactMessages' => [
                // Core sample & generic prompts
                'Record has been saved successfully.' => 'Record kamyabi se save ho gaya hai.',
                'Your password has been updated successfully.' => 'Aapka password kamyabi se update ho gaya hai.',
                'Your profile details have been saved successfully.' => 'Aapki profile ki tafseelat kamyabi se save ho gayi hain.',
                'A fresh verification link has been sent to your email address.' => 'Aapke email par aik naya tasdeeqi link bhej diya gaya hai.',
                'This record already exists. Do you want to update it?' => 'Yeh record pehle se maujood hai. Kya aap isay update karna chahte hain?',
                'Are you sure you want to delete this record?' => 'Kya aap waqai yeh record delete karna chahte hain?',
                'Do you want to submit this tender now?' => 'Kya aap yeh tender abhi submit karna chahte hain?',
                'Are you sure you want to delete this department?' => 'Kya aap waqai yeh department delete karna chahte hain?',
                'Are you sure you want to remove this budget head?' => 'Kya aap waqai yeh budget head hatana chahte hain?',
                'Are you sure you want to revoke this fund release?' => 'Kya aap waqai yeh fund release wapas lena (revoke) chahte hain?',
                'Are you sure you want to delete this ledger record?' => 'Kya aap waqai yeh ledger record delete karna chahte hain?',
                'Discard unsaved department changes?' => 'Kya aap department ki baghair save ki gayi tabdeeliyan chhorna chahte hain?',
                'Discard unsaved product changes?' => 'Kya aap product ki baghair save ki gayi tabdeeliyan chhorna chahte hain?',
                'Clear all rows in BOTH Department Copy (Sheet-1) and Office Record (Sheet-2)?' => 'Kya Department Copy (Sheet-1) aur Office Record (Sheet-2) dono ki tamam rows saaf kar den?',

                // Controller flash messages
                'Please review the following validation issues before continuing:' => 'Aage barhne se pehle darj-zail validation masail check karen:',
                'These credentials do not match our records.' => 'Aapka darj karda email ya password hamare record se match nahi karta.',
                'Popup language setting updated across the entire software.' => 'Poore software mein popup ki zubaan kamyabi se update ho gayi hai.',
                'Popup language switched to Roman Urdu across the software.' => 'Poore software mein popups ki zubaan kamyabi se Roman Urdu par set ho gayi hai.',
                'Popup language switched to English across the software.' => 'Popup language switched to English across the software.',
                'Automatic backup settings saved successfully.' => 'Automatic backup ki settings kamyabi se save ho gayi hain.',
                'Backup archive does not contain valid ERP database snapshots.' => 'Is backup file mein ERP database ke durust snapshots maujood nahi hain.',
                'Backup file not found.' => 'Backup file nahi mili.',
                'Balances hidden and security lock restored.' => 'Balances chhupa diye gaye hain aur security lock dobara lag gaya hai.',
                'All notifications marked as read.' => 'Tamam notifications parhi hui mark ho gayi hain.',
                'Notification removed.' => 'Notification hata di gayi hai.',
                'AGPR cheque entry removed from queue.' => 'AGPR cheque ki entry queue se hata di gayi hai.',
                'All Cheque rows in Sheet-1 are already matched to a Bill.' => 'Sheet-1 ki tamam cheque rows pehle hi bills ke sath match ho chuki hain.',
                'No Pending Bills remain for this Department.' => 'Is Department ke liye koi bhi Pending Bill baqi nahi raha.',
                'AGPR cheques imported successfully.' => 'AGPR cheques kamyabi se import ho gaye hain.',
                'Payment recorded successfully.' => 'Adaigi (payment) kamyabi se darj ho gayi hai.',
                'Updated Company Profile PDF uploaded successfully!' => 'Updated Company Profile PDF kamyabi se upload ho gayi hai!',
                'Could not find any available unmatched AGPR cheque or pending bill to pair.' => 'Pair karne ke liye koi bhi unmatched AGPR cheque ya pending bill nahi mila.',
                'Failed finding closest pending bill match.' => 'Qareebi pending bill talaash karne mein nakami hui.',
                'Payment / Token No. is required.' => 'Payment / Token No. darj karna zaroori hai.',
                'Payment Date is required.' => 'Payment ki tareekh darj karna zaroori hai.',
                'Please enter a valid Actual Payment Amount greater than 0.' => 'Meharbani karke 0 se zyada durust Actual Payment Amount darj karen.',
                'Please select at least 2 bills to combine.' => 'Combine karne ke liye kam az kam 2 bills select karen.',
                'Please select at least 2 pending bills to combine under one payment.' => 'Aik payment mein combine karne ke liye kam az kam 2 pending bills select karen.',
                'Please select bills belonging to the same Company / Vendor to combine into one AGPR payment.' => 'Aik AGPR payment mein combine karne ke liye aik hi Company / Vendor ke bills select karen.',
                'Please select or specify a Detail Object Head.' => 'Meharbani karke Detail Object Head select ya darj karen.',
                'No valid cheque rows to import. Please fix or remove rows marked with errors.' => 'Import karne ke liye koi durust cheque rows nahi hain. Ghalti wali rows theek karen ya hataen.',
                'The PDF library is still loading. Please try again in a moment.' => 'PDF library abhi load ho rahi hai. Thori der baad dobara koshish karen.',
                'Date From cannot be later than Date To.' => 'Shuru ki tareekh (Date From) akhri tareekh (Date To) se aage nahi ho sakti.',
                'Budget head updated successfully!' => 'Budget head kamyabi se update ho gaya hai!',
                'Budget head removed successfully.' => 'Budget head kamyabi se hata diya gaya hai.',
                'Detail Object Head deleted successfully.' => 'Detail Object Head kamyabi se delete ho gaya hai.',
                'Font uploaded and applied to preview.' => 'Font upload ho gaya aur preview par lag gaya hai.',
                'Margins & spacing saved to company template.' => 'Margins aur spacing company template mein save ho gaye hain.',
                'Document restored to locked default.' => 'Document wapas locked default par restore ho gaya hai.',
                'Template saved across the entire software.' => 'Template poore software mein save ho gaya hai.',
                'Unable to save template customization.' => 'Template ki tabdeeli save karne mein masla aaya.',
                'Reset failed.' => 'Reset karne mein nakami hui.',
                'An error occurred while assigning design.' => 'Design lagate waqt aik masla pesh aaya.',
                'Error assigning template.' => 'Template lagate waqt masla aaya.',
                'Unable to create vendor.' => 'Vendor banana mumkin nahi hua.',
                'Bill ledger item updated successfully!' => 'Bill ledger item kamyabi se update ho gaya hai!',
                'Cheque record removed successfully.' => 'Cheque record kamyabi se hata diya gaya hai.',
                'Category budget & list settings updated cleanly.' => 'Category budget aur list ki settings durust tareeqe se update ho gayi hain.',
                'Company profile section updated successfully.' => 'Company profile ka hissa kamyabi se update ho gaya hai.',
                'Contract details saved successfully.' => 'Contract ki tafseelat kamyabi se save ho gayi hain.',
                'Could not save number because it already exists or is locked in the system.' => 'Yeh number save nahi ho saka kyunki yeh pehle se maujood hai ya system mein lock hai.',
                'Custom font removed successfully.' => 'Custom font kamyabi se hata diya gaya hai.',
                'Dashboard 4-Box Layout restored to defaults.' => 'Dashboard ke 4 boxes ka layout wapas default par aa gaya hai.',
                'Dashboard 4-Box Layout updated successfully! Open Dashboard to preview your customized widgets.' => 'Dashboard ke 4 boxes ka layout kamyabi se update ho gaya hai! Preview dekhne ke liye Dashboard kholen.',
                'Default Inter Font System configuration has been restored across all modules.' => 'Default Inter Font System poore software mein wapas restore ho gaya hai.',
                'Document file could not be found on server.' => 'Document ki file server par nahi mili.',
                'Evaluation score and remarks saved successfully.' => 'Evaluation score aur remarks kamyabi se save ho gaye hain.',
                'Fuel Management settings saved and applied.' => 'Fuel Management ki settings save aur lagoo ho gayi hain.',
                'Cash Flow entry removed cleanly.' => 'Cash Flow entry kamyabi se hata di gayi hai.',
                'Cash Flow entry updated successfully.' => 'Cash Flow entry kamyabi se update ho gayi hai.',
                'Import preview cleared.' => 'Import preview saaf kar diya gaya hai.',
                'Incorrect Primary System Admin password. Account balances remain hidden.' => 'Primary System Admin ka password ghalat hai. Account balances abhi bhi chhupe hue hain.',
                'Interest recorded! Please complete Document Fee & Bid Security to enter Tender Management.' => 'Dilchaspi darj ho gayi hai! Tender Management mein jane ke liye Document Fee aur Bid Security mukammal karen.',
                'Invalid backup format.' => 'Backup file ka format ghalat hai.',
                'Invoice must have at least one product with a valid price and quantity.' => 'Invoice mein kam az kam aik product durust qeemat aur miqdar ke sath hona zaroori hai.',
                'Last Excel import rolled back successfully.' => 'Pichla Excel import kamyabi se wapas (rollback) kar diya gaya hai.',
                'Ledger record updated successfully!' => 'Ledger record kamyabi se update ho gaya hai!',
                'Letter of Intent (LOI) saved successfully.' => 'Letter of Intent (LOI) kamyabi se save ho gaya hai.',
                'Letterhead image removed successfully.' => 'Letterhead ki tasveer kamyabi se hata di gayi hai.',
                'Linked expense ledger entries can only be deleted by System Administrators.' => 'Juri hui expense ledger entries sirf System Administrators hi delete kar sakte hain.',
                'No accessible bills found for bulk printing.' => 'Bulk printing ke liye koi qabil-e-rasai bills nahi mile.',
                'No department specified.' => 'Koi department muntakhib nahi kiya gaya.',
                'No document attachment is available for this record.' => 'Is record ke sath koi document attach nahi hai.',
                'No matching active records found to delete.' => 'Delete karne ke liye koi milta-julta active record nahi mila.',
                'No matching budget head records were found for deletion.' => 'Delete karne ke liye koi budget head record nahi mila.',
                'No pending import preview found. Please upload a file first.' => 'Koi pending import preview nahi mila. Meharbani karke pehle file upload karen.',
                'No recent import available to undo.' => 'Undo karne ke liye koi haliya import maujood nahi hai.',
                'No recognizable Date / Premier / Diesel rate columns were found in this file.' => 'Is file mein Date / Premier / Diesel rate ke durust columns nahi mile.',
                'No valid budget rows found to import.' => 'Import karne ke liye koi durust budget rows nahi milin.',
                'No valid product rows found to import. Please check your file or pasted text.' => 'Import karne ke liye koi durust product rows nahi milin. Apni file ya paste shuda text check karen.',
                'Note: Another task with the same title and due date already exists.' => 'Note: Is hi title aur akhri tareekh ke sath aik aur kaam pehle se maujood hai.',
                'Cannot deactivate the only active administrator account.' => 'Akele active administrator account ko deactivate nahi kiya ja sakta.',
                'Cannot delete the only administrator account.' => 'Akele administrator account ko delete nahi kiya ja sakta.',
                'Access Denied: Editing bidding companies is locked for 3rd/subsequent Administrators.' => 'Ijazat Nahi Hai: Doosre / baad mein aane wale Administrators ke liye bidding companies edit karna lock hai.',
                'Access Denied: Only the Primary System Administrator can delete bank accounts or vaults.' => 'Ijazat Nahi Hai: Bank accounts ya vaults sirf Primary System Administrator hi delete kar sakta hai.',
                'Access Denied: Only the Primary System Administrator can delete bidding companies.' => 'Ijazat Nahi Hai: Bidding companies sirf Primary System Administrator hi delete kar sakta hai.',
                'Your account has been deactivated by the System Administrator. Please contact administrator.' => 'Aapka account System Administrator ne deactivate kar diya hai. Meharbani karke administrator se rabta karen.',
            ],
            // Ordered [regexSource, replacement] rules using JS RegExp syntax; preserves dynamic tokens ($1, $2, $3)
            'regexRules' => [
                ['^Please fix the following errors:\\s*([\\s\\S]+)$', "Meharbani karke darj-zail ghaltiyan theek karen:\n$1"],
                ['^The (.+?) field is required\\.?$', '$1 darj karna zaroori hai.'],
                ['^The (.+?) has already been taken\\.?$', '$1 pehle se maujood hai.'],
                ['^The (.+?) must be a valid (.+?)\\.?$', '$1 durust $2 hona zaroori hai.'],
                ['^Are you sure you want to permanently delete (.+)\\?$', 'Kya aap waqai hamesha ke liye $1 ko delete karna chahte hain?'],
                ['^Are you sure you want to delete (.+)\\?$', 'Kya aap waqai $1 ko delete karna chahte hain?'],
                ['^Are you sure you want to remove (.+)\\?$', 'Kya aap waqai $1 ko hatana chahte hain?'],
                ['^Are you sure you want to revoke (.+)\\?$', 'Kya aap waqai $1 ko wapas lena (revoke) chahte hain?'],
                ['^Are you sure you want to deactivate (.+)\\?$', 'Kya aap waqai $1 ko deactivate karna chahte hain?'],
                ['^Are you sure you want to activate (.+)\\?$', 'Kya aap waqai $1 ko activate karna chahte hain?'],
                ['^Are you sure you want to (.+)\\?$', 'Kya aap waqai $1 karna chahte hain?'],
                ['^Do you want to submit (.+?) now\\?$', 'Kya aap abhi $1 submit karna chahte hain?'],
                ['^Do you want to (.+)\\?$', 'Kya aap $1 karna chahte hain?'],
                ['^Discard unsaved (.+?) changes\\?$', 'Kya aap $1 ki baghair save ki gayi tabdeeliyan chhorna chahte hain?'],
                ['^Clear all rows in (.+)\\?$', 'Kya $1 ki tamam rows saaf kar den?'],
                ['^Duplicate token found on Sheet-1 rows:$', 'Sheet-1 ki rows par duplicate token paya gaya hai:'],
                ['^Duplicate Item Detected \\((.+?)\\)\\.\\s*Please remove or merge duplicate item rows before submitting\\.?$', 'Duplicate item pakra gaya ($1). Submit karne se pehle duplicate rows hata den ya aik kar den.'],
                ['^Invoice (.+?) has been created successfully\\.?$', 'Invoice $1 kamyabi se tayyar ho gayi hai.'],
                ['^Bill #?(.+?) has been updated successfully!?$', 'Bill #$1 kamyabi se update ho gaya hai!'],
                ['^Bill #?(.+?) updated successfully\\s*[—-]\\s*ready to print!?$', 'Bill #$1 kamyabi se update ho gaya — print ke liye tayyar hai!'],
                ['^Bill #?(.+?) dispatch & remarks updated successfully\\.?$', 'Bill #$1 ki dispatch aur remarks kamyabi se update ho gaye hain.'],
                ['^Bill #?(.+?) deleted successfully\\.?$', 'Bill #$1 kamyabi se delete ho gaya hai.'],
                ['^Batch (.+?) saved successfully!? Ready for next batch\\.?$', 'Batch $1 kamyabi se save ho gaya hai! Agle batch ke liye tayyar hai.'],
                ['^Batch (.+?) updated! Ready to create a new batch\\.?$', 'Batch $1 update ho gaya! Naya batch banane ke liye tayyar hai.'],
                ['^Batch (.+?) saved successfully\\.?$', 'Batch $1 kamyabi se save ho gaya hai.'],
                ['^Batch (.+?) updated successfully\\.?$', 'Batch $1 kamyabi se update ho gaya hai.'],
                ['^Batch (.+?) deleted successfully\\.?$', 'Batch $1 kamyabi se delete ho gaya hai.'],
                ['^Advance entry \\[(.+?)\\] saved successfully\\.?$', 'Advance entry [$1] kamyabi se save ho gayi hai.'],
                ['^Advance entry \\[(.+?)\\] updated successfully\\.?$', 'Advance entry [$1] kamyabi se update ho gayi hai.'],
                ['^Advance entry \\[(.+?)\\] deleted successfully\\.?$', 'Advance entry [$1] kamyabi se delete ho gayi hai.'],
                ['^Bank account \\[(.+?)\\] added successfully\\.?$', 'Bank account [$1] kamyabi se shamil kar diya gaya hai.'],
                ['^Bank account \\[(.+?)\\] updated successfully\\.?$', 'Bank account [$1] kamyabi se update ho gaya hai.'],
                ['^Cash Vault \\[(.+?)\\] created successfully\\.?$', 'Cash Vault [$1] kamyabi se ban gaya hai.'],
                ['^Cash Vault \\[(.+?)\\] updated successfully\\.?$', 'Cash Vault [$1] kamyabi se update ho gaya hai.'],
                ['^Account \\/ Vault \\[(.+?)\\] deleted successfully\\.?$', 'Account / Vault [$1] kamyabi se delete ho gaya hai.'],
                ['^Expense category \\[(.+?)\\] created successfully\\.?$', 'Expense category [$1] kamyabi se ban gayi hai.'],
                ['^Expense voucher \\[(.+?)\\] recorded successfully\\.?$', 'Expense voucher [$1] kamyabi se darj ho gaya hai.'],
                ['^Expense voucher \\[(.+?)\\] deleted successfully\\.?$', 'Expense voucher [$1] kamyabi se delete ho gaya hai.'],
                ['^Category \\[(.+?)\\] deleted successfully\\.?$', 'Category [$1] kamyabi se delete ho gayi hai.'],
                ['^Cannot delete category \\[(.+?)\\] because it is currently assigned to existing expenses\\.?$', 'Category [$1] delete nahi ho sakti kyunki yeh maujooda expenses ke sath juri hui hai.'],
                ['^Cannot delete (.+?) while customer receipts exist\\. Edit and remove receipts first\\.?$', 'Customer receipts maujood hone ki wajah se $1 delete nahi ho sakta. Pehle receipts hataen.'],
                ['^Funds transfer \\[(.+?)\\] completed between (.+?) and (.+?)\\.?$', 'Funds transfer [$1] ($2 aur $3 ke darmiyan) mukammal ho gaya hai.'],
                ['^Budget Head "(.+?)" has been created successfully\\.?$', 'Budget Head "$1" kamyabi se ban gaya hai.'],
                ['^Company \\/ Vendor "(.+?)" has been created successfully\\.?$', 'Company / Vendor "$1" kamyabi se shamil ho gayi hai.'],
                ['^Vendor "(.+?)" created successfully\\.?$', 'Vendor "$1" kamyabi se ban gaya hai.'],
                ['^Invoice status updated to "(.+?)"\\.?$', 'Invoice ka status "$1" par update ho gaya hai.'],
                ['^Letterhead & inner body settings for (.+?) saved successfully!?$', '$1 ke liye letterhead aur inner body settings kamyabi se save ho gayi hain!'],
                ['^Tender reminder snoozed \\((.+?)\\)\\.?$', 'Tender ki yaad-dahani baad ke liye set kar di gayi hai ($1).'],
                ['^Account Head Budget Exceeded \\((.+?)\\): Bill payable \\((.+?)\\) exceeds available Released Budget Balance \\((.+?)\\)\\.?$', 'Account Head ka Budget zyada ho gaya ($1): Bill ki raqam ($2) dastiyab Released Budget Balance ($3) se zyada hai.'],
                ['^Bill No\\. "(.+?)" is not an available stocked Bill Number for "(.+?)"\\. Next available Bill No: (.+?)\\.?$', 'Bill No. "$1" company "$2" ke stock mein dastiyab nahi hai. Agla dastiyab Bill No: $3.'],
                ['^Cannot create(?: POL)? bill: No available Bill & Serial Numbers exist for "(.+?)"\\. Please add Bill & Serial Numbers first in Master Data > Bill & Serial Number Management\\.?$', '$1 ke liye koi Bill aur Serial Number dastiyab nahi hai, is liye bill nahi ban sakta. Pehle Master Data > Bill & Serial Number Management mein numbers shamil karen.'],
                ['^Are you sure you want to delete (\\d+) selected bill\\(s\\)\\?$', 'Kya aap waqai chune gaye $1 bill(s) delete karna chahte hain?'],
                ['^(\\d+) selected bill\\(s\\) deleted successfully\\.?$', 'Chune gaye $1 bill(s) kamyabi se delete ho gaye hain.'],
                ['^Are you sure you want to delete (\\d+) selected (.+?)\\?$', 'Kya aap waqai chune gaye $1 $2 ko delete karna chahte hain?'],
                ['^(\\d+) selected (.+?) (?:deleted|moved to archive) successfully\\.?$', 'Chune gaye $1 $2 kamyabi se delete ho gaye hain.'],
                ['^(\\d+) selected backup archive\\(s\\) deleted cleanly\\.?$', 'Chuni gayi $1 backup files kamyabi se delete ho gayi hain.'],
                ['^(\\d+) selected fuel rate record\\(s\\) removed\\.?$', 'Chune gaye $1 fuel rate records hata diye gaye hain.'],
                ['^Deleted (\\d+) selected billing ledger record\\(s\\)\\.?$', 'Chune gaye $1 billing ledger records delete ho gaye hain.'],
                ['^Ledger updated for \\[(.+?)\\]\\.?$', '[$1] ka ledger update ho gaya hai.'],
                ['^Holiday saved for (.+?)\\.?$', '$1 ke liye chutti save ho gayi hai.'],
                ['^Holiday removed for (.+?)\\.?$', '$1 ki chutti hata di gayi hai.'],
                ['^Fuel rate record for (.+?) removed\\.?$', '$1 ka fuel rate record hata diya gaya hai.'],
                ['^Failed to load bill preview: (.+)$', 'Bill preview load karne mein masla aaya: $1'],
                ['^Reset failed: (.+)$', 'Reset karne mein masla aaya: $1'],
                ['^Save failed: (.+)$', 'Save karne mein masla aaya: $1'],
                ['^Backup failed: (.+)$', 'Backup banane mein masla aaya: $1'],
                ['^Import blocked due to column mismatch: (.+)$', 'Columns match na hone ki wajah se import ruk gaya: $1'],
                ['^Bulk import failed: (.+)$', 'Bulk import fail ho gaya: $1'],
                ['^Submit (.+)$', '$1 Submit Karen'],
                ['^(.+?) has been created successfully!?$', '$1 kamyabi se tayyar ho gaya hai!'],
                ['^(.+?) has been updated successfully!?$', '$1 kamyabi se update ho gaya hai!'],
                ['^(.+?) has been saved successfully!?$', '$1 kamyabi se save ho gaya hai!'],
                ['^(.+?) has been deleted successfully!?$', '$1 kamyabi se delete ho gaya hai!'],
                ['^(.+?) created successfully!?$', '$1 kamyabi se tayyar ho gaya hai!'],
                ['^(.+?) updated successfully!?$', '$1 kamyabi se update ho gaya hai!'],
                ['^(.+?) deleted successfully!?$', '$1 kamyabi se delete ho gaya hai!'],
                ['^(.+?) saved successfully!?$', '$1 kamyabi se save ho gaya hai!'],
                ['^(.+?) removed cleanly\\.?$', '$1 kamyabi se hata diya gaya hai.'],
                ['^(.+?) removed successfully\\.?$', '$1 kamyabi se hata diya gaya hai.'],
            ],
            // Ordered clause/phrase fallbacks for compound/dynamic alert strings
            'phraseSubstitutions' => [
                ['Are you sure you want to delete', 'Kya aap waqai delete karna chahte hain'],
                ['Are you sure you want to remove', 'Kya aap waqai hatana chahte hain'],
                ['Are you sure you want to', 'Kya aap waqai'],
                ['Do you want to update it?', 'Kya aap isay update karna chahte hain?'],
                ['Do you want to', 'Kya aap'],
                ['This record already exists.', 'Yeh record pehle se maujood hai.'],
                ['Please fix the following errors:', 'Meharbani karke darj-zail ghaltiyan theek karen:'],
                ['Access Denied:', 'Ijazat Nahi Hai:'],
                ['has been created successfully', 'kamyabi se tayyar ho gaya hai'],
                ['has been updated successfully', 'kamyabi se update ho gaya hai'],
                ['has been saved successfully', 'kamyabi se save ho gaya hai'],
                ['has been deleted successfully', 'kamyabi se delete ho gaya hai'],
                ['saved successfully', 'kamyabi se save ho gaya'],
                ['updated successfully', 'kamyabi se update ho gaya'],
                ['created successfully', 'kamyabi se tayyar ho gaya'],
                ['deleted successfully', 'kamyabi se delete ho gaya'],
                ['removed successfully', 'kamyabi se hata diya gaya'],
                ['already exists', 'pehle se maujood hai'],
                ['could not be found', 'nahi mila'],
                ['not found', 'nahi mila'],
                ['is required', 'zaroori hai'],
                ['Please select', 'Meharbani karke select karen'],
                ['Please enter', 'Meharbani karke darj karen'],
                ['Please try again', 'Meharbani karke dobara koshish karen'],
                ['Due Date:', 'Akhri Tareekh:'],
            ],
        ];
    }

    /**
     * All 6+1 popup cards for the live Settings showcase preview.
     */
    public static function previewSamples(): array
    {
        return [
            [
                'variant' => 'info',
                'en_title' => 'Information',
                'en_message' => 'Record has been saved successfully.',
                'en_confirm' => 'OK',
                'en_cancel' => null,
                'icon_bg' => '#0866D9',
            ],
            [
                'variant' => 'success',
                'en_title' => 'Success',
                'en_message' => 'Invoice INV-0487 has been created successfully.',
                'en_confirm' => 'OK',
                'en_cancel' => 'View Invoice',
                'secondary_icon' => 'fa-solid fa-eye',
                'icon_bg' => '#16A34A',
            ],
            [
                'variant' => 'warning',
                'en_title' => 'Warning',
                'en_message' => 'This record already exists. Do you want to update it?',
                'en_confirm' => 'Update',
                'en_cancel' => 'Cancel',
                'icon_bg' => '#EA580C',
            ],
            [
                'variant' => 'delete',
                'en_title' => 'Confirm Delete',
                'en_message' => 'Are you sure you want to delete this record?',
                'en_confirm' => 'Delete',
                'en_cancel' => 'Cancel',
                'icon_bg' => '#DC2626',
            ],
            [
                'variant' => 'confirm',
                'en_title' => 'Confirmation',
                'en_message' => 'Do you want to submit this tender now?',
                'en_confirm' => 'Yes, Submit',
                'en_cancel' => 'No',
                'icon_bg' => '#7C3AED',
            ],
            [
                'variant' => 'reminder',
                'en_title' => 'Reminder',
                'en_heading' => 'Upcoming Task',
                'en_message' => 'Submit Technical Proposal – P71270',
                'en_due' => 'Due Date: 12 Dec 2026',
                'en_confirm' => 'View Task',
                'en_cancel' => 'Snooze',
                'secondary_icon' => 'fa-solid fa-clock',
                'icon_bg' => '#0284C7',
            ],
            [
                'variant' => 'error',
                'en_title' => 'Error',
                'en_message' => 'Failed to load bill preview: Invalid number.',
                'en_confirm' => 'OK',
                'en_cancel' => null,
                'icon_bg' => '#DC2626',
            ],
        ];
    }
}
