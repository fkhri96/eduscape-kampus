<?php

namespace App\Models\Concerns;

use Closure;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Carbon;

// Batas waktu di kolom due_at. Disimpan dalam UTC, diisi dan ditampilkan dalam WIB.
trait HasDeadline
{
    private static string $dueFormat = 'Y-m-d\TH:i';

    public static function parseDue(string $value): Carbon
    {
        return Carbon::createFromFormat(self::$dueFormat, $value, 'Asia/Jakarta')->startOfMinute()->utc();
    }

    public static function wib(Carbon $time): string
    {
        return $time->copy()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('j M Y, H.i') . ' WIB';
    }

    public function isPastDue(): bool
    {
        return $this->due_at->isPast();
    }

    // Batas baru harus di masa depan. Batas lama yang tidak diubah tetap boleh disimpan.
    public function dueRules(): array
    {
        return ['bail', 'required', 'date_format:' . self::$dueFormat, function (string $attribute, mixed $value, Closure $fail) {
            if ($value !== $this->due_input && self::parseDue($value)->isPast()) {
                $fail('Batas waktu harus setelah sekarang.');
            }
        }];
    }

    protected function dueText(): Attribute
    {
        return Attribute::get(fn () => self::wib($this->due_at));
    }

    protected function dueInput(): Attribute
    {
        return Attribute::get(fn () => $this->due_at?->copy()->timezone('Asia/Jakarta')->format(self::$dueFormat));
    }
}
