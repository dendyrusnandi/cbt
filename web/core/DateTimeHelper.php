<?php

class DateTimeHelper implements JsonSerializable
{
    private DateTime $dt;

    public function __construct(?string $time = 'now')
    {
        $this->dt = new DateTime($time ?: 'now');
    }

    public static function now(): self
    {
        return new self('now');
    }

    public function format(string $format): string
    {
        return $this->dt->format($format);
    }

    public function toDateTimeString(): string
    {
        return $this->dt->format('Y-m-d H:i:s');
    }

    public function diffInMinutes(?DateTimeHelper $other = null): int
    {
        $target = $other ? $other->dt : new DateTime('now');
        $diffSeconds = abs($target->getTimestamp() - $this->dt->getTimestamp());
        return (int) floor($diffSeconds / 60);
    }

    public function diffForHumans(): string
    {
        $now = time();
        $ts = $this->dt->getTimestamp();
        $diff = $now - $ts;
        $future = $diff < 0;
        $diff = abs($diff);

        if ($diff < 60) {
            $text = $diff . ' second' . ($diff === 1 ? '' : 's');
        } elseif ($diff < 3600) {
            $m = (int) floor($diff / 60);
            $text = $m . ' minute' . ($m === 1 ? '' : 's');
        } elseif ($diff < 86400) {
            $h = (int) floor($diff / 3600);
            $text = $h . ' hour' . ($h === 1 ? '' : 's');
        } elseif ($diff < 2592000) {
            $d = (int) floor($diff / 86400);
            $text = $d . ' day' . ($d === 1 ? '' : 's');
        } elseif ($diff < 31536000) {
            $mo = (int) floor($diff / 2592000);
            $text = $mo . ' month' . ($mo === 1 ? '' : 's');
        } else {
            $y = (int) floor($diff / 31536000);
            $text = $y . ' year' . ($y === 1 ? '' : 's');
        }

        return $future ? "in {$text}" : "{$text} ago";
    }

    public function __toString(): string
    {
        return $this->toDateTimeString();
    }

    public function jsonSerialize(): mixed
    {
        return $this->toDateTimeString();
    }
}
