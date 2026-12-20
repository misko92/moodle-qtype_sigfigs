<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

namespace qtype_sigfigs\local;

/**
 * One sig fig problem, read from a line of the key, and the marking of a typed answer.
 *
 * Key lines:
 *   12.52 + 349.0 + 8.24      adding and subtracting (+ and -): round to the least precise decimal place
 *   45.6 / 12.3               multiplying and dividing (* and /): keep the fewest significant figures
 *   2.2E4 * 5.1E-6            numbers may be in scientific notation
 *   round 3.8471 to 3         round one number to that many significant figures
 *
 * Trailing zeros without a decimal point do not count: 4700 has 2 significant figures, 4700. has 4.
 * All arithmetic is exact (bcmath), and rounding is half up.
 *
 * @package    qtype_sigfigs
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class problem {
    /** @var string Adding and subtracting. */
    const ADD = 'add';
    /** @var string Multiplying and dividing. */
    const MULTIPLY = 'multiply';
    /** @var string Rounding one number. */
    const ROUND = 'round';
    /** @var int Decimal places kept in the exact arithmetic. */
    const SCALE = 60;
    /** @var string[] Marks that give part of the credit: the value is right. */
    const HALF = ['toomany', 'toofew', 'nopoint', 'notation'];

    /** @var string ADD, MULTIPLY or ROUND. */
    public $kind;
    /** @var string[] The numbers as written in the key. */
    public $numbers = [];
    /** @var string[] The operators between them (+ - * /). */
    public $ops = [];
    /** @var array[] Each number read, see read(). */
    public $read = [];
    /** @var int ROUND: how many significant figures to keep. */
    public $keep = 0;
    /** @var int Which number limits the answer (fewest significant figures, or least precise place). */
    public $weakest = 0;
    /** @var string The exact result. */
    public $exact;
    /** @var string The correct answer's value. */
    public $answer;
    /** @var int Place of the answer's last significant digit (power of ten: -1 = tenths). */
    public $place;
    /** @var int Significant figures in the answer. */
    public $sigfigs;
    /** @var bool Must the answer be written in scientific notation? */
    public $scientific;

    /**
     * Reads a key line and works out the answer.
     *
     * @param string $key one line of the key
     * @param bool $scientific must students write the answer in scientific notation?
     * @throws problem_exception if the line cannot be used
     */
    public function __construct(string $key, bool $scientific = false) {
        $this->scientific = $scientific;
        $key = trim(str_replace(['×', '÷', '−'], ['*', '/', '-'], $key));
        if (preg_match('/^round\s+(\S+)\s+to\s+(\d+)$/i', $key, $m)) {
            $this->kind = self::ROUND;
            $this->numbers = [$m[1]];
            $this->keep = (int)$m[2];
        } else {
            $this->parse($key);
        }
        foreach ($this->numbers as $n) {
            $r = self::read($n, false);
            if ($r === null || bccomp($r['value'], '0', self::SCALE) === 0) {
                throw new problem_exception('number', $n);
            }
            $this->read[] = $r;
        }
        $this->work_out();
    }

    /**
     * Splits a calculation into numbers and operators.
     *
     * @param string $key
     * @throws problem_exception
     */
    protected function parse(string $key): void {
        $num = '(?:\d+\.?\d*|\.\d+)(?:[eE][-+]?\d+)?';
        $flat = preg_replace('/\s+/', '', $key);
        if (!preg_match_all("/$num|[-+*\\/]/", $flat, $m) || implode('', $m[0]) !== $flat) {
            throw new problem_exception('line', $key);
        }
        foreach ($m[0] as $i => $token) {
            $isnumber = (bool)preg_match("/^$num$/", $token);
            if ($isnumber !== ($i % 2 === 0)) {
                throw new problem_exception('line', $key);
            }
            if ($isnumber) {
                $this->numbers[] = $token;
            } else {
                $this->ops[] = $token;
            }
        }
        if (count($this->numbers) < 2 || count($this->numbers) !== count($this->ops) + 1) {
            throw new problem_exception('line', $key);
        }
        $add = array_intersect($this->ops, ['+', '-']);
        if ($add && count($add) !== count($this->ops)) {
            throw new problem_exception('mixed', $key);
        }
        $this->kind = $add ? self::ADD : self::MULTIPLY;
    }

    /**
     * Calculates the exact result and the correct answer.
     *
     * @throws problem_exception
     */
    protected function work_out(): void {
        $x = $this->read[0]['value'];
        foreach ($this->ops as $i => $op) {
            $y = $this->read[$i + 1]['value'];
            $x = match ($op) {
                '+' => bcadd($x, $y, self::SCALE),
                '-' => bcsub($x, $y, self::SCALE),
                '*' => bcmul($x, $y, self::SCALE),
                '/' => bcdiv($x, $y, self::SCALE),
            };
        }
        $this->exact = $x;
        if (bccomp(self::abs($x), '0', self::SCALE) === 0) {
            throw new problem_exception('zero', '');
        }
        if ($this->kind === self::ADD) {
            $places = array_column($this->read, 'place');
            $this->place = max($places);
            $this->weakest = array_search($this->place, $places);
        } else {
            $figures = array_column($this->read, 'sigfigs');
            $keep = $this->kind === self::ROUND ? $this->keep : min($figures);
            $this->weakest = $this->kind === self::ROUND ? 0 : array_search($keep, $figures);
            if ($keep < 1 || ($this->kind === self::ROUND && $keep >= $this->read[0]['sigfigs'])) {
                throw new problem_exception('keep', (string)$keep);
            }
            $this->place = self::magnitude($x) - $keep + 1;
            if (self::magnitude(self::round($x, $this->place)) > self::magnitude($x)) {
                $this->place++; // 9.96 to 2 significant figures is 10.
            }
        }
        if (self::is_tie($x, $this->place)) {
            throw new problem_exception('tie', self::plain($x));
        }
        $this->answer = self::round($x, $this->place);
        if (bccomp(self::abs($this->answer), '0', self::SCALE) === 0) {
            throw new problem_exception('zero', '');
        }
        $this->sigfigs = self::magnitude($this->answer) - $this->place + 1;
        if (!$this->scientific && $this->place > 0 && self::digit($this->answer, $this->place) === '0') {
            // 300 to 2 significant figures: only scientific notation can show it (300. would be 3). 370 to 3 is written 370.
            throw new problem_exception('ambiguous', $this->format());
        }
    }

    /**
     * Reads a typed number. Accepts 2.50, -2.5, ,5 (comma for the decimal point), 2.5E-3, 2.5e-3, 2.5x10^-3, 2.5*10^-3,
     * 2.5×10^(-3) and 2.5·10-3, with spaces anywhere, and ignores a unit typed after the number.
     *
     * @param string $text
     * @param bool $allowunit ignore anything after the number that starts with a letter
     * @return array|null ['value' => exact decimal, 'place' => int, 'sigfigs' => int, 'sci' => bool], or null if not a number
     */
    public static function read(string $text, bool $allowunit = true): ?array {
        $from = ['−', '–', '×', '·', '*', 'X', '⁻', ' ', "\u{00a0}"];
        $t = str_replace($from, ['-', '-', 'x', 'x', 'x', 'x', '-', '', ''], trim($text));
        if (substr_count($t, ',') === 1 && !str_contains($t, '.')) {
            $t = str_replace(',', '.', $t);
        }
        if (!preg_match('/^([-+]?)(\d+\.?\d*|\.\d+)(?:(?:[eE]|x10\^?)\(?([-+]?\d+)\)?)?(.*)$/u', $t, $m)) {
            return null;
        }
        [, $sign, $mantissa, $exp, $rest] = $m + [3 => '', 4 => ''];
        $unit = $allowunit && preg_match('/^[\p{L}°%µ\/]/u', $rest) && !preg_match('/^[xe](\d|\^|\(|-|\+|$|10)/i', $rest);
        if ($rest !== '' && !$unit) {
            return null;
        }
        $e = (int)($exp === '' ? 0 : $exp);
        if (abs($e) > 40) {
            return null;
        }
        $hasdot = str_contains($mantissa, '.');
        [$whole, $frac] = explode('.', $mantissa . ($hasdot ? '' : '.'));
        $digits = ltrim($whole . $frac, '0');
        if ($hasdot) {
            $place = -strlen($frac) + $e;
        } else {
            $zeros = $digits === '' ? 0 : strlen($digits) - strlen(rtrim($digits, '0'));
            $place = $zeros + $e;
            $digits = rtrim($digits, '0');
        }
        $value = bcmul(($sign === '-' ? '-' : '') . ($mantissa[0] === '.' ? '0' : '') . $mantissa, self::pow10($e), self::SCALE);
        return ['value' => $value, 'place' => $place, 'sigfigs' => strlen($digits), 'sci' => $exp !== ''];
    }

    /**
     * Marks a typed answer.
     *
     * @param string $text
     * @return array ['fraction' => float, 'code' => string, 'typed' => array|null]: code is right, toomany,
     *     toofew, nopoint, notation, truncated, rounding, value or invalid
     */
    public function grade(string $text): array {
        $r = self::read($text);
        if ($r === null) {
            return ['fraction' => 0.0, 'code' => 'invalid', 'typed' => null];
        }
        $v = $r['value'];
        $same = fn($a, $b) => bccomp($a, $b, self::SCALE) === 0;
        $offbyone = $same(self::abs(bcsub($v, $this->answer, self::SCALE)), self::pow10($this->place));
        if ($same($v, $this->answer) && $r['place'] === $this->place) {
            $code = 'right';
        } else if (
            $r['place'] < $this->place
                && ($same($v, $this->answer) || $same(self::round($this->exact, $r['place']), $v)
                    || $same(self::truncate($this->exact, $r['place']), $v))
        ) {
            // The answer padded with zeros, or the exact result rounded (or cut off) to more places than the answer allows.
            // Not "their number rounds to the answer": 109.458 written 109.5 would round again to 110.
            $code = 'toomany';
        } else if ($r['place'] > $this->place && $same(self::round($this->exact, $r['place']), $v)) {
            $code = 'toofew';
        } else if ($r['place'] === $this->place && $same(self::truncate($this->exact, $this->place), $v)) {
            $code = 'truncated';
        } else if ($r['place'] === $this->place && $offbyone) {
            $code = 'rounding';
        } else {
            $code = 'value';
        }
        if ($code === 'toofew' && $same($v, $this->answer) && $this->place === 0 && !$r['sci']) {
            $code = 'nopoint'; // 370 for 370.: the zero needs the decimal point to count.
        }
        if (
            $code === 'right' && $this->scientific && !$r['sci']
                && (bccomp(self::abs($v), '1', self::SCALE) < 0 || bccomp(self::abs($v), '10', self::SCALE) >= 0)
        ) {
            $code = 'notation';
        }
        $fraction = $code === 'right' ? 1.0 : (in_array($code, self::HALF, true) ? 0.5 : 0.0);
        return ['fraction' => $fraction, 'code' => $code, 'typed' => $r];
    }

    /**
     * The correct answer as students would type it.
     *
     * @return string like 2.50, 4.52x10^-11 or 2.0x10^4
     */
    public function format(): string {
        $mag = self::magnitude($this->answer);
        if ($this->scientific || $mag >= 6 || $mag < -4 || ($this->place > 0 && self::digit($this->answer, $this->place) === '0')) {
            return self::scientific($this->answer, $this->place);
        }
        // 370 to 3 significant figures: the decimal point makes the trailing zero count.
        return self::fixed($this->answer, $this->place) . ($this->place === 0 && self::digit($this->answer, 0) === '0' ? '.' : '');
    }

    /**
     * A number of the key as it is shown to students (2.2E4 becomes 2.2x10^4 for the chemistry formatter).
     *
     * @param int $i which number, from 0
     * @return string
     */
    public function shown(int $i): string {
        return preg_replace('/[eE]([-+]?)(\d+)/', 'x10^$1$2', $this->numbers[$i] ?? '');
    }

    /**
     * The place of a digit as a word code for the language strings: thousands, hundreds, tens, ones, tenths, hundredths,
     * thousandths, tenthousandths, or power (then use the power of ten).
     *
     * @param int $place
     * @return string
     */
    public static function place_name(int $place): string {
        $names = [3 => 'thousands', 2 => 'hundreds', 1 => 'tens', 0 => 'ones', -1 => 'tenths', -2 => 'hundredths',
            -3 => 'thousandths', -4 => 'tenthousandths'];
        return $names[$place] ?? 'power';
    }

    /**
     * Rounds half up to a place.
     *
     * @param string $x
     * @param int $place
     * @return string
     */
    public static function round(string $x, int $place): string {
        $shifted = self::abs(bcmul($x, self::pow10(-$place), self::SCALE));
        $n = bcadd($shifted, '0.5', 0);
        return bcmul((self::negative($x) ? '-' : '') . $n, self::pow10($place), self::SCALE);
    }

    /**
     * Cuts off the digits after a place.
     *
     * @param string $x
     * @param int $place
     * @return string
     */
    public static function truncate(string $x, int $place): string {
        $n = bcadd(self::abs(bcmul($x, self::pow10(-$place), self::SCALE)), '0', 0);
        return bcmul((self::negative($x) ? '-' : '') . $n, self::pow10($place), self::SCALE);
    }

    /**
     * Is the part dropped when rounding exactly one half (so the rounding direction is a matter of convention)?
     *
     * @param string $x
     * @param int $place
     * @return bool
     */
    public static function is_tie(string $x, int $place): bool {
        $shifted = self::abs(bcmul($x, self::pow10(-$place), self::SCALE));
        return bccomp(bcsub($shifted, bcadd($shifted, '0', 0), self::SCALE), '0.5', self::SCALE) === 0;
    }

    /**
     * The power of ten of the first non-zero digit.
     *
     * @param string $x not zero
     * @return int
     */
    public static function magnitude(string $x): int {
        [$whole, $frac] = explode('.', self::abs($x) . '.');
        $whole = ltrim($whole, '0');
        if ($whole !== '') {
            return strlen($whole) - 1;
        }
        return -(strlen($frac) - strlen(ltrim($frac, '0'))) - 1;
    }

    /**
     * The digit of a number at a place.
     *
     * @param string $x
     * @param int $place
     * @return string
     */
    public static function digit(string $x, int $place): string {
        return substr(bcadd(self::abs(bcmul($x, self::pow10(-$place), self::SCALE)), '0', 0), -1);
    }

    /**
     * A rounded number written out with its last significant digit at a place: 2.50, 4700, 0.0047.
     *
     * @param string $x
     * @param int $place
     * @return string
     */
    public static function fixed(string $x, int $place): string {
        return bcadd($x, '0', max(0, -$place));
    }

    /**
     * A rounded number in scientific notation: 4.52x10^-11, 2.0x10^4.
     *
     * @param string $x
     * @param int $place
     * @return string
     */
    public static function scientific(string $x, int $place): string {
        $mag = self::magnitude($x);
        return bcmul($x, self::pow10(-$mag), max(0, $mag - $place)) . 'x10^' . $mag;
    }

    /**
     * An exact value without trailing zeros, for messages.
     *
     * @param string $x
     * @return string
     */
    public static function plain(string $x): string {
        return str_contains($x, '.') ? rtrim(rtrim($x, '0'), '.') : $x;
    }

    /**
     * Ten to a whole power, exactly.
     *
     * @param int $e
     * @return string
     */
    public static function pow10(int $e): string {
        return $e >= 0 ? '1' . str_repeat('0', $e) : '0.' . str_repeat('0', -$e - 1) . '1';
    }

    /**
     * Absolute value.
     *
     * @param string $x
     * @return string
     */
    protected static function abs(string $x): string {
        return ltrim($x, '-');
    }

    /**
     * Is a number below zero?
     *
     * @param string $x
     * @return bool
     */
    protected static function negative(string $x): bool {
        return str_starts_with($x, '-') && bccomp($x, '0', self::SCALE) !== 0;
    }
}
