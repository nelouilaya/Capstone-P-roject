<?php
    function formatTimestamp($timestamp) {
        return date("M. d, Y, h:i A", strtotime($timestamp));
    }

    function formatDate($date) {
        return date("M. d, Y", strtotime($date));
    }

    function formatTime($time) {
        return date("h:i A", strtotime($time));
    }

    function amountFormatter($amount) {
        return number_format($amount, 2, '.', ',');
    }

    function shortenText($text, $maxLength = 100) {
        if (strlen($text) <= $maxLength) {
            return $text;
        }

        return substr($text, 0, $maxLength) . "...";
    }

    function formatUnit($unit) {
        $units = [
            "g" => "Grams",
            "ml" => "Milliliters",
            "pcs" => "Pieces"
        ];

        return $units[$unit];
    }

    function convertUnit($value, $unit) {
        if (!is_numeric($value)) {
            return "Invalid input: must be a number";
        }

        switch (strtolower($unit)) {
            case 'g':
                // grams to kilograms
                $converted = $value / 1000;
                return number_format($converted, 3) . " kg";
            
            case 'ml':
                // milliliters to liters
                $converted = $value / 1000;
                return number_format($converted, 3) . " L";
            
            case 'pcs':
                // pieces, no conversion needed
                return number_format($value, 0) . " pcs";
            
            default:
                return "Unknown unit";
        }
    }
?>