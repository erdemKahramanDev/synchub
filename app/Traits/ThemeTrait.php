<?php

namespace App\Traits;

use Illuminate\Support\Facades\Validator;
use App\Models\ThemeType;

trait ThemeTrait
{
    protected function validator(array $data) {
        return Validator::make($data, [
            'theme' => 'required|string|max:50|unique:theme_types,theme',
        ]);
    }

    // Tema oluşturma fonksiyonu
    protected function create(array $data) {
        return ThemeType::create([
            'theme' => $data['theme'],
        ]);
    }

    protected function themeExists($theme) {
        return ThemeType::where('theme', $theme)->exists();
    }
    
}
