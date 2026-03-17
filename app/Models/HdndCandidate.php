<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class HdndCandidate extends Model
{
    protected $table = 'hdnd_candidates';

    protected $fillable = [
        'name',
        'province',
        'party',
        'constituency',
        'description',
        'detail_url',
        'candidate_id',
        'candidate_uuid',
        'position',
        'birthdate',
        'hometown',
    ];

    public $timestamps = true;

    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    /**
     * Chi tiết ứng viên HĐND cấp tỉnh
     */
    public function detailInfo(): HasOne
    {
        return $this->hasOne(HdndDetailInfo::class, 'candidate_uuid', 'candidate_uuid');
    }
}
