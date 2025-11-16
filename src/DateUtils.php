<?php

namespace RobertoCemeri\DateUtils;

class DateUtils
{
    private $timezone;

    public function __construct($timezone = 'local')
    {
        $this->timezone = $timezone;
    }

    // Set timezone
    public function setTimezone($timezone)
    {
        $this->timezone = $timezone;
        return $this;
    }

    // Get current date
    public function currentDate($format = 'Y-m-d')
    {
        $date = $this->getDateInTimezone();
        return $this->formatDate($date, $format);
    }

    // Get current year
    public function currentYear()
    {
        $date = $this->getDateInTimezone();
        return (int)$date->format('Y');
    }

    // Get current time
    public function currentTime($format = 'H:i:s')
    {
        $date = $this->getDateInTimezone();
        return $date->format($format);
    }

    // Get current date and time
    public function currentDateTime($format = 'Y-m-d H:i:s')
    {
        $date = $this->getDateInTimezone();
        return $date->format($format);
    }

    // Get timestamp
    public function timestamp()
    {
        $date = $this->getDateInTimezone();
        return $date->getTimestamp();
    }

    // Add days to current date
    public function addDays($days)
    {
        $date = $this->getDateInTimezone();
        $date->modify("+$days days");
        return new self($this->timezone);
    }

    // Subtract days from current date
    public function subtractDays($days)
    {
        return $this->addDays(-$days);
    }

    // Get available timezones
    public static function getAvailableTimezones()
    {
        return \DateTimeZone::listIdentifiers();
    }

    // Private method to get date in specified timezone
    private function getDateInTimezone()
    {
        if ($this->timezone === 'local' || $this->timezone === '') {
            return new \DateTime('now');
        }

        if ($this->timezone === 'utc') {
            return new \DateTime('now', new \DateTimeZone('UTC'));
        }

        try {
            return new \DateTime('now', new \DateTimeZone($this->timezone));
        } catch (\Exception $e) {
            error_log("Invalid timezone: {$this->timezone}. Using local time.");
            return new \DateTime('now');
        }
    }

    // Private method to format date with custom format tokens
    private function formatDate($date, $format)
    {
        // Convert custom format tokens to PHP date format
        $phpFormat = $this->convertToPhpDateFormat($format);
        return $date->format($phpFormat);
    }

    // Convert custom format tokens to PHP date format
    private function convertToPhpDateFormat($format)
    {
        $replacements = [
            'YYYY' => 'Y', // 4-digit year
            'YY' => 'y',   // 2-digit year
            'MM' => 'm',   // 2-digit month
            'M' => 'n',    // month without leading zeros
            'DD' => 'd',   // 2-digit day
            'D' => 'j',    // day without leading zeros
            'HH' => 'H',   // 24-hour with leading zeros
            'H' => 'G',    // 24-hour without leading zeros
            'mm' => 'i',   // minutes with leading zeros
            'm' => 'i',    // minutes (same as with leading zeros in PHP)
            'ss' => 's',   // seconds with leading zeros
            's' => 's',    // seconds (same as with leading zeros in PHP)
            'SSS' => 'v'   // milliseconds
        ];

        return str_replace(array_keys($replacements), array_values($replacements), $format);
    }
}

// Factory function
function createDateUtils($timezone = 'local')
{
    return new DateUtils($timezone);
}

// Convenience functions
function currentDate($format = 'Y-m-d')
{
    return createDateUtils()->currentDate($format);
}

function currentYear()
{
    return createDateUtils()->currentYear();
}

function currentTime($format = 'H:i:s')
{
    return createDateUtils()->currentTime($format);
}

function currentDateTime($format = 'Y-m-d H:i:s')
{
    return createDateUtils()->currentDateTime($format);
}

function timestamp()
{
    return createDateUtils()->timestamp();
}