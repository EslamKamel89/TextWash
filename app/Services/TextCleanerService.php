<?php

namespace App\Services;

class TextCleanerService {
    public function clean(string $text): array {
        $removedCount = 0;

        // Remove UTF-8 BOM
        $text = preg_replace_callback(
            '/^\xEF\xBB\xBF/',
            function () use (&$removedCount) {
                $removedCount++;

                return '';
            },
            $text
        );

        // Remove invisible Unicode characters
        $text = preg_replace_callback(
            '/[\x{200B}-\x{200F}\x{202A}-\x{202E}\x{2060}-\x{206F}\x{FEFF}]/u',
            function ($matches) use (&$removedCount) {
                $removedCount += mb_strlen(
                    $matches[0],
                    'UTF-8'
                );

                return '';
            },
            $text
        );

        // Remove ASCII control characters
        $text = preg_replace_callback(
            '/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u',
            function ($matches) use (&$removedCount) {
                $removedCount += strlen(
                    $matches[0]
                );

                return '';
            },
            $text
        );

        // Normalize spaces
        $text = preg_replace(
            '/[ ]{2,}/',
            ' ',
            $text
        );

        return [
            'clean_text' => trim($text),
            'removed_count' => $removedCount,
        ];
    }
}
