<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['janji_temu_id', 'diagnosa', 'tindakan', 'catatan'])]
class RekamMedis extends BaseKlinikModel
{
    protected $table = 'rekam_medis';

    /**
     * @return BelongsTo<JanjiTemu, $this>
     */
    public function janjiTemu(): BelongsTo
    {
        return $this->belongsTo(JanjiTemu::class, 'janji_temu_id');
    }

    /**
     * @return HasOne<Resep, $this>
     */
    public function resep(): HasOne
    {
        return $this->hasOne(Resep::class, 'rekam_medis_id');
    }

    public function ringkasanLabel(): string
    {
        return "Rekam Medis #{$this->id} - {$this->diagnosa}";
    }
}
