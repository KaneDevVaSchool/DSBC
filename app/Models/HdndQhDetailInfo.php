<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HdndQhDetailInfo extends Model
{
    protected $table = 'hdnd_qh_detail_info';

    protected $fillable = [
        'candidate_uuid',
        'detail_url',
        'province',
        'constituency',
        'name',
        'birthdate',
        'position',
        'hometown',
        'gender',
        'nationality',
        'ethnic',
        'religion',
        'current_address',
        'education',
        'foreign_lang',
        'degree',
        'party_theory',
        'professional',
        'work_place',
        'party_join_date',
        'qh_rep',
        'hdnd_rep',
        'image_url',
    ];

    public $timestamps = true;

    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    /**
     * Ứng cử viên Quốc hội
     */
    public function candidate(): BelongsTo
    {
        return $this->belongsTo(HdndQhCandidate::class, 'candidate_uuid', 'candidate_uuid');
    }
}
