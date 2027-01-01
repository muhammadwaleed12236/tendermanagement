<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class Epad extends Tender
{
    use SoftDeletes;

    protected $table = 'tenders';

    public const PROCUREMENT_CATEGORIES = [
        'Goods',
        'Works',
        'Services',
    ];

    public const PROCUREMENT_METHODS = [
        'Petty Purchase',
        'Request for Quotation',
        'Open Competitive Bidding',
        'Open Competitive Bid.',
        'Single Source / Direct Contracting',
    ];

    public function getFillable()
    {
        return array_values(array_unique(array_merge(parent::getFillable(), [
            'procurement_method',
            'award_date',
            'remarks',
            'is_draft',
            'updated_by',
            'deleted_at',
        ])));
    }

    protected function casts(): array
    {
        return array_merge(parent::casts(), [
            'award_date' => 'date',
            'is_draft' => 'boolean',
            'deleted_at' => 'datetime',
        ]);
    }

    /**
     * Boot the model with global scope for tender_type = 'epad'
     */
    protected static function booted(): void
    {
        static::addGlobalScope('epad', function (Builder $builder) {
            $builder->where('tender_type', 'epad');
        });

        static::creating(function ($model) {
            $model->tender_type = 'epad';
            if (empty($model->bidding_procedure)) {
                $model->bidding_procedure = 'single_stage_one_envelope';
            }
            if (empty($model->submission_deadline)) {
                $model->submission_deadline = $model->closing_date ?: now();
            }
            if (empty($model->opening_date)) {
                $model->opening_date = $model->closing_date ?: now();
            }
            if (empty($model->title)) {
                $model->title = $model->reference_no ? ('Draft ' . $model->reference_no) : 'e-PADS Draft Record';
            }
            if (empty($model->description)) {
                $model->description = $model->title;
            }
            if (empty($model->status)) {
                $model->status = 'Under Evaluation / Pending';
            }
        });

        static::updating(function ($model) {
            if (!empty($model->closing_date)) {
                $model->submission_deadline = $model->closing_date;
                $model->opening_date = $model->closing_date;
            }
            if (!empty($model->status)) {
                $st = strtolower($model->status);
                if (str_contains($st, 'accept') || str_contains($st, 'award')) {
                    $model->tender_outcome = 'won';
                } elseif (str_contains($st, 'reject') || str_contains($st, 'disqualif')) {
                    $model->tender_outcome = 'lost';
                } else {
                    $model->tender_outcome = 'in_progress';
                }
            }
        });
    }

    /**
     * Relationship to Vendor (Company)
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id')->withTrashed();
    }

    /**
     * Relationship to Creator User
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relationship to Updater User
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Relationship to Attached Documents
     */
    public function attachments(): HasMany
    {
        return $this->hasMany(EpadAttachment::class, 'epad_id')->orderBy('id');
    }

    /**
     * Accessor for Vendor Name
     */
    public function getVendorNameAttribute(): string
    {
        return $this->company ? ($this->company->company_name ?: $this->company->name) : '—';
    }

    /**
     * Accessor for Items / Work Description
     */
    public function getItemsDescriptionAttribute(): ?string
    {
        return $this->title ?: $this->description;
    }

    /**
     * Mutator for Items / Work Description
     */
    public function setItemsDescriptionAttribute($value): void
    {
        $this->attributes['title'] = $value;
        $this->attributes['description'] = $value;
    }

    /**
     * Accessor for Procurement Type (Category)
     */
    public function getProcurementTypeAttribute(): ?string
    {
        return $this->category;
    }

    /**
     * Mutator for Procurement Type (Category)
     */
    public function setProcurementTypeAttribute($value): void
    {
        $this->attributes['category'] = $value;
    }

    /**
     * Accessor for Bid Amount
     */
    public function getBidAmountAttribute(): ?float
    {
        return (float) ($this->budget ?? 0);
    }

    /**
     * Mutator for Bid Amount
     */
    public function setBidAmountAttribute($value): void
    {
        $this->attributes['budget'] = $value;
    }

    /**
     * Accessor for Ref #
     */
    public function getRefNoAttribute(): ?string
    {
        return $this->reference_no ?: $this->tender_no;
    }

    /**
     * Mutator for Ref #
     */
    public function setRefNoAttribute($value): void
    {
        $this->attributes['reference_no'] = $value;
        if (!empty($value)) {
            $this->attributes['tender_no'] = $value;
        }
    }

    public function displayRefNo(): string
    {
        return $this->reference_no ?: ($this->tender_no ?: ('EP-' . str_pad((string) $this->id, 4, '0', STR_PAD_LEFT)));
    }

    public function displayContractOrWorkOrder(): ?string
    {
        return $this->work_order_no ?: $this->contract_no;
    }

    public function displayAwardDate(): ?Carbon
    {
        if ($this->award_date) {
            return Carbon::parse($this->award_date)->timezone('Asia/Karachi');
        }
        if ($this->award_letter_date) {
            return Carbon::parse($this->award_letter_date)->timezone('Asia/Karachi');
        }
        return null;
    }

    public function displayClosingDate(): ?Carbon
    {
        if (!$this->closing_date) {
            return null;
        }
        return Carbon::parse($this->closing_date)->timezone('Asia/Karachi');
    }

    public function isDraft(): bool
    {
        return (bool) $this->is_draft || strtolower(trim($this->status ?? '')) === 'draft';
    }

    /**
     * Check if status is Accepted / Awarded
     */
    public function isAccepted(): bool
    {
        if ($this->isDraft()) {
            return false;
        }
        $st = strtolower(trim($this->status ?? ''));
        return str_contains($st, 'accept') || str_contains($st, 'award') || $this->tender_outcome === 'won';
    }

    /**
     * Check if status is Under Evaluation / Pending
     */
    public function isUnderEvaluation(): bool
    {
        if ($this->isDraft()) {
            return false;
        }
        $st = strtolower(trim($this->status ?? ''));
        return str_contains($st, 'evaluation') || str_contains($st, 'pending') || $this->tender_outcome === 'in_progress';
    }

    /**
     * Check if status is Rejected / Disqualified
     */
    public function isRejected(): bool
    {
        if ($this->isDraft()) {
            return false;
        }
        $st = strtolower(trim($this->status ?? ''));
        return str_contains($st, 'reject') || str_contains($st, 'disqualif') || $this->tender_outcome === 'lost';
    }

    public function canonicalStatusLabel(): string
    {
        if ($this->isDraft()) {
            return 'Draft';
        }
        if ($this->isAccepted()) {
            return 'Accepted / Awarded';
        }
        if ($this->isRejected()) {
            return 'Rejected / Disqualified';
        }
        return 'Under Evaluation / Pending';
    }

    /**
     * Check if Letter of Intent (LOI) or any required attachment exists
     */
    public function hasLoiAttachment(): bool
    {
        if ($this->relationLoaded('attachments') ? $this->attachments->isNotEmpty() : $this->attachments()->exists()) {
            return true;
        }

        return !empty($this->letter_of_intent_file) && (
            Storage::disk('public')->exists($this->letter_of_intent_file) ||
            file_exists(public_path('storage/' . $this->letter_of_intent_file))
        );
    }

    public function hasPendingDocuments(): bool
    {
        if ($this->isDraft()) {
            return false;
        }

        $attachments = $this->relationLoaded('attachments') ? $this->attachments : $this->attachments()->get();

        // Awarded records require an LOI document (either titled LOI or legacy LOI file)
        if ($this->isAccepted()) {
            $hasLoiInTable = $attachments->contains(fn ($a) => $a->isLoi());
            $hasLegacyLoi = !empty($this->letter_of_intent_file);
            return !$hasLoiInTable && !$hasLegacyLoi && $attachments->isEmpty();
        }

        return $attachments->isEmpty() && empty($this->letter_of_intent_file);
    }

    public function primaryDocument(): ?EpadAttachment
    {
        $attachments = $this->relationLoaded('attachments') ? $this->attachments : $this->attachments()->get();
        if ($attachments->isNotEmpty()) {
            $loi = $attachments->first(fn ($a) => $a->isLoi());
            return $loi ?: $attachments->first();
        }
        return null;
    }
}
