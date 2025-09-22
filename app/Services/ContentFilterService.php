<?php

namespace App\Services;

class ContentFilterService
{
    /**
     * Check if message contains phone numbers
     */
    public static function containsPhoneNumber(string $message): bool
    {
        // Remove common separators and spaces
        $cleanMessage = preg_replace('/[\s\-\(\)\.]/', '', $message);
        
        // Patterns for different phone number formats
        $patterns = [
            // Bangladeshi phone numbers (11 digits starting with 01)
            '/01[3-9]\d{8}/',
            // International format with +880
            '/\+8801[3-9]\d{8}/',
            // International format with 880
            '/8801[3-9]\d{8}/',
            // Generic phone patterns (10-15 digits)
            '/\b\d{10,15}\b/',
            // Phone numbers with common separators
            '/\b\d{3}[\s\-\.]?\d{3}[\s\-\.]?\d{4}\b/',
            '/\b\d{4}[\s\-\.]?\d{3}[\s\-\.]?\d{3}\b/',
            // Phone numbers with country codes
            '/\+\d{1,3}[\s\-\.]?\d{3,4}[\s\-\.]?\d{3,4}[\s\-\.]?\d{3,4}/',
        ];
        
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $cleanMessage)) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Check if message contains email addresses
     */
    public static function containsEmail(string $message): bool
    {
        $pattern = '/\b[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Z|a-z]{2,}\b/';
        return preg_match($pattern, $message);
    }
    
    /**
     * Check if message contains social media handles
     */
    public static function containsSocialMedia(string $message): bool
    {
        $patterns = [
            '/@\w+/', // Twitter/Instagram handles
            '/facebook\.com\/\w+/',
            '/instagram\.com\/\w+/',
            '/twitter\.com\/\w+/',
            '/linkedin\.com\/in\/\w+/',
            '/t\.me\/\w+/', // Telegram
            '/wa\.me\/\d+/', // WhatsApp
        ];
        
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $message)) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Check if message contains external links
     */
    public static function containsExternalLinks(string $message): bool
    {
        $patterns = [
            '/https?:\/\/[^\s]+/',
            '/www\.[^\s]+/',
            '/[a-zA-Z0-9-]+\.[a-zA-Z]{2,}\/[^\s]*/',
        ];
        
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $message)) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Sanitize message by removing sensitive information
     */
    public static function sanitizeMessage(string $message): string
    {
        // Remove phone numbers
        $message = preg_replace('/01[3-9]\d{8}/', '[Phone Number Removed]', $message);
        $message = preg_replace('/\+8801[3-9]\d{8}/', '[Phone Number Removed]', $message);
        $message = preg_replace('/8801[3-9]\d{8}/', '[Phone Number Removed]', $message);
        $message = preg_replace('/\b\d{10,15}\b/', '[Phone Number Removed]', $message);
        
        // Remove email addresses
        $message = preg_replace('/\b[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Z|a-z]{2,}\b/', '[Email Removed]', $message);
        
        // Remove social media handles
        $message = preg_replace('/@\w+/', '[Social Media Handle Removed]', $message);
        
        // Remove external links
        $message = preg_replace('/https?:\/\/[^\s]+/', '[Link Removed]', $message);
        $message = preg_replace('/www\.[^\s]+/', '[Link Removed]', $message);
        
        return $message;
    }
    
    /**
     * Get validation rules for message content
     */
    public static function getValidationRules(): array
    {
        return [
            'message' => [
                'required',
                'string',
                'max:1000',
                function ($attribute, $value, $fail) {
                    if (self::containsPhoneNumber($value)) {
                        $fail('Phone numbers are not allowed in messages. Please remove any phone numbers and try again.');
                    }
                    
                    if (self::containsEmail($value)) {
                        $fail('Email addresses are not allowed in messages. Please remove any email addresses and try again.');
                    }
                    
                    if (self::containsSocialMedia($value)) {
                        $fail('Social media handles are not allowed in messages. Please remove any social media references and try again.');
                    }
                    
                    if (self::containsExternalLinks($value)) {
                        $fail('External links are not allowed in messages. Please remove any links and try again.');
                    }
                }
            ]
        ];
    }
}
