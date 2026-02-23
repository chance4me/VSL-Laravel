<?php

namespace App\Utils;

class TextChunker
{
    private const MAX_CHUNK_SIZE = 2000;
    
    private const PERSONALIZED_PATTERNS = [
        '/\[NAME\]/',
        '/\[DOB\]/',
        '/\[TOB\]/',
        '/\[COB\]/',
        '/\[SUN SIGN\]/',
        '/\[RISING SIGN\]/',
        '/\[MOON SIGN\]/',
        '/\[CONCERN\]/',
    ];

    /**
     * Check if text contains personalized data patterns
     */
    private static function containsPersonalizedData(string $text): bool
    {
        foreach (self::PERSONALIZED_PATTERNS as $pattern) {
            if (preg_match($pattern, $text)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Find boundaries of personalized data in text
     */
    private static function findPersonalizedDataBoundaries(string $text): array
    {
        $boundaries = [];
        
        foreach (self::PERSONALIZED_PATTERNS as $pattern) {
            preg_match_all($pattern, $text, $matches, PREG_OFFSET_CAPTURE);
            
            foreach ($matches[0] as $match) {
                $boundaries[] = [
                    'index' => $match[1],
                    'length' => strlen($match[0]),
                    'endIndex' => $match[1] + strlen($match[0]),
                ];
            }
        }
        
        usort($boundaries, function($a, $b) {
            return $a['index'] <=> $b['index'];
        });
        
        return $boundaries;
    }

    /**
     * Find the best split point in text
     */
    private static function findBestSplitPoint(string $text, int $startIndex, int $maxLength): int
    {
        $endIndex = min($startIndex + $maxLength, strlen($text));
        $chunk = substr($text, $startIndex, $endIndex - $startIndex);
        
        if ($endIndex >= strlen($text)) {
            return $endIndex;
        }

        $personalizedBoundaries = self::findPersonalizedDataBoundaries($chunk);
        
        $bestSplit = $endIndex;
        
        // Look for newlines first
        for ($i = $endIndex - 1; $i >= $startIndex; $i--) {
            $char = $text[$i];
            
            if ($char === "\n") {
                $nextChar = $i + 1 < strlen($text) ? $text[$i + 1] : null;
                if ($nextChar === "\n" || $nextChar === null) {
                    $bestSplit = $i + 1;
                    break;
                }
                if (($i - $startIndex) >= ($maxLength * 0.7)) {
                    $bestSplit = $i + 1;
                    break;
                }
            }
            
            // Look for sentence endings
            if (in_array($char, ['.', '!', '?'])) {
                $nextChar = $i + 1 < strlen($text) ? $text[$i + 1] : null;
                if (in_array($nextChar, [' ', "\n", null])) {
                    $personalizedNearby = false;
                    foreach ($personalizedBoundaries as $boundary) {
                        if (abs($boundary['endIndex'] - ($i - $startIndex)) < 50) {
                            $personalizedNearby = true;
                            break;
                        }
                    }
                    
                    if (!$personalizedNearby && ($i - $startIndex) >= ($maxLength * 0.7)) {
                        $bestSplit = $i + 1;
                        break;
                    }
                }
            }
        }
        
        // If personalized data exists, prefer space splits
        if ($bestSplit === $endIndex && self::containsPersonalizedData($chunk)) {
            for ($i = $endIndex - 1; $i >= $startIndex; $i--) {
                $char = $text[$i];
                if ($char === ' ' && ($i - $startIndex) >= ($maxLength * 0.8)) {
                    $bestSplit = $i + 1;
                    break;
                }
            }
        }
        
        // Final fallback: space at 90% of max length
        if ($bestSplit === $endIndex) {
            for ($i = $endIndex - 1; $i >= $startIndex; $i--) {
                $char = $text[$i];
                if ($char === ' ' && ($i - $startIndex) >= ($maxLength * 0.9)) {
                    $bestSplit = $i + 1;
                    break;
                }
            }
        }
        
        return $bestSplit;
    }

    /**
     * Chunk text into pieces of maximum size
     */
    public static function chunkText(?string $text, int $maxChars = self::MAX_CHUNK_SIZE): array
    {
        if (empty($text) || trim($text) === '') {
            return [];
        }

        $trimmedText = trim($text);
        
        if (strlen($trimmedText) <= $maxChars) {
            return [$trimmedText];
        }

        $chunks = [];
        $currentIndex = 0;

        while ($currentIndex < strlen($trimmedText)) {
            $remainingLength = strlen($trimmedText) - $currentIndex;
            
            if ($remainingLength <= $maxChars) {
                $chunks[] = trim(substr($trimmedText, $currentIndex));
                break;
            }

            $splitPoint = self::findBestSplitPoint($trimmedText, $currentIndex, $maxChars);
            $chunk = trim(substr($trimmedText, $currentIndex, $splitPoint - $currentIndex));
            
            if (strlen($chunk) === 0) {
                $chunks[] = trim(substr($trimmedText, $currentIndex, $maxChars));
                $currentIndex += $maxChars;
            } else {
                $chunks[] = $chunk;
                $currentIndex = $splitPoint;
                
                // Skip whitespace
                while ($currentIndex < strlen($trimmedText) && 
                       in_array($trimmedText[$currentIndex], [' ', "\n"])) {
                    $currentIndex++;
                }
            }
        }

        return array_filter($chunks, function($chunk) {
            return strlen($chunk) > 0;
        });
    }

    /**
     * Validate that all chunks are within max size
     */
    public static function validateChunks(array $chunks, int $maxChars = self::MAX_CHUNK_SIZE): array
    {
        foreach ($chunks as $index => $chunk) {
            if (strlen($chunk) > $maxChars) {
                return [
                    'valid' => false,
                    'index' => $index,
                    'length' => strlen($chunk),
                ];
            }
        }
        
        return ['valid' => true];
    }
}
