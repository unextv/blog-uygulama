<?php


if (!function_exists('truncateText')) {

    function truncateText(string $text, int $limit = 200, string $end = '...'): string
    {
        if (mb_strlen($text) <= $limit) {
            return $text;
        }

        return mb_substr($text, 0, $limit) . $end;
    }
}

if (!function_exists('get_image')) {
        function get_image(?string $imagePath): string
    {
        if (empty($imagePath)) {
            return 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZGRkIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxNCIgZmlsbD0iIzk5OSIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPkdvcnNlbCBZb2s8L3RleHQ+PC9zdmc+';
        }
        $storagePath = storage_path('app/public/' . $imagePath);
        if (file_exists($storagePath)) {
            return asset('storage/' . $imagePath);
        }
        $publicPath = public_path($imagePath);
        if (file_exists($publicPath)) {
            return asset($imagePath);
        }
        return 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZGRkIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxNCIgZmlsbD0iIzk5OSIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPkdvcnNlbCBZb2s8L3RleHQ+PC9zdmc+';
    }
}

if (!function_exists('date_tr')) {
        function date_tr($datetime = 'now', $format = "d F Y H:i"): string
    {
        $locale = app()->getLocale();

        if ($locale !== 'tr') {
            return date($format, strtotime($datetime));
        }

        $turkish_months = [
            'January' => 'Ocak', 'February' => 'Şubat', 'March' => 'Mart',
            'April' => 'Nisan', 'May' => 'Mayıs', 'June' => 'Haziran',
            'July' => 'Temmuz', 'August' => 'Ağustos', 'September' => 'Eylül',
            'October' => 'Ekim', 'November' => 'Kasım', 'December' => 'Aralık'
        ];

        $date = date($format, strtotime($datetime));

        foreach ($turkish_months as $english => $turkish) {
            $date = str_replace($english, $turkish, $date);
        }

        return $date;
    }
}

if (!function_exists('get_language_url')) {
        function get_language_url(string $locale): string
    {
        $request = request();
        $currentLocale = app()->getLocale();
        if ($request->is('/')) {
            return url("/{$locale}");
        }

        $path = $request->path();
        if (preg_match('/^(tr|en)\/(.*)$/', $path, $matches)) {
            $pathWithoutLocale = $matches[2];
            return url("/{$locale}/{$pathWithoutLocale}");
        }
        if (preg_match('/^(tr|en)$/', $path)) {
            return url("/{$locale}");
        }
        return url("/{$locale}/{$path}");
    }
}

if (!function_exists('current_language')) {
        function current_language(): string
    {
        return app()->getLocale();
    }
}

if (!function_exists('is_english')) {
        function is_english(): bool
    {
        return app()->getLocale() === 'en';
    }
}

if (!function_exists('is_turkish')) {
        function is_turkish(): bool
    {
        return app()->getLocale() === 'tr';
    }
}

if (!function_exists('is_admin')) {
        function is_admin(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }
}

if (!function_exists('generate_slug')) {
        function generate_slug(string $text): string
    {
        $text = strtolower($text);
        $replacements = [
            'ş' => 's', 'Ş' => 's',
            'ı' => 'i', 'I' => 'i',
            'ç' => 'c', 'Ç' => 'c',
            'ü' => 'u', 'Ü' => 'u',
            'ö' => 'o', 'Ö' => 'o',
            'ğ' => 'g', 'Ğ' => 'g',
        ];

        $text = str_replace(array_keys($replacements), array_values($replacements), $text);
        $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
        $text = preg_replace('/[\s-]+/', '-', $text);
        $text = trim($text, '-');

        return $text;
    }
}

if (!function_exists('settings')) {
        function settings(string $key)
    {
        $settings = [
            'site_title' => 'EGEGEN Blog',
            'meta_description' => 'EGEGEN Blog - Teknoloji ve yazılım dünyasından haberler',
            'meta_keywords' => 'teknoloji, yazılım, blog, egegen',
            'logo' => 'images/logo.png',
            'admin_logo' => 'images/admin-logo.png',
        ];

        return $settings[$key] ?? null;
    }
}
