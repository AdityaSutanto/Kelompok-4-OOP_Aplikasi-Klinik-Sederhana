<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

abstract class BaseKlinikModel extends Model
{
    /**
     * Ringkasan label entitas untuk tampilan UI dan logging OOP (polimorfisme).
     */
    abstract public function ringkasanLabel(): string;
}
