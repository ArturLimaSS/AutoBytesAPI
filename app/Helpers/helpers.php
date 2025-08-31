<?php

declare(strict_types = 1);

use App\Models\OficinaModel;
use Illuminate\Support\Facades\Cache;

if (! function_exists("oficina")) {
    function oficina()
    {
        $oficina = OficinaModel::find(1);

        return $oficina;
        // $obj = Cache::get('oficina_' . auth()->user()->id);
        // return $obj["oficina"];
    }
}
