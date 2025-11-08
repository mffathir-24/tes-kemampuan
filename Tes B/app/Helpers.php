<?php

// app/Helpers.php

if (!function_exists('calculateReadingTime')) {
    /**
     * Calculate reading time for content.
     */
    function calculateReadingTime(string $content, int $wordsPerMinute = 200): int
    {
        // Strip HTML tags and count words
        $text = strip_tags($content);
        $wordCount = str_word_count($text);
        
        return max(1, ceil($wordCount / $wordsPerMinute));
    }
}

if (!function_exists('truncateWords')) {
    /**
     * Truncate text by word count.
     */
    function truncateWords(string $text, int $words = 25): string
    {
        $wordsArray = explode(' ', $text);
        if (count($wordsArray) > $words) {
            return implode(' ', array_slice($wordsArray, 0, $words)) . '...';
        }
        return $text;
    }
}