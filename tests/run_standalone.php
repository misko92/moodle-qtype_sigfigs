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

/**
 * Tests of the marking that need no Moodle: php tests/run_standalone.php.
 *
 * @package    qtype_sigfigs
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// phpcs:disable moodle.Files.MoodleInternal.MoodleInternalGlobalState

use qtype_sigfigs\local\problem;
use qtype_sigfigs\local\problem_exception;

if (PHP_SAPI !== 'cli') {
    die();
}
require(__DIR__ . '/../classes/local/problem_exception.php');
require(__DIR__ . '/../classes/local/problem.php');

$passed = 0;
$failed = 0;
$check = function (string $what, $got, $want) use (&$passed, &$failed) {
    if ($got === $want) {
        $passed++;
        return;
    }
    $failed++;
    echo "FAILED $what: got ", json_encode($got, JSON_UNESCAPED_UNICODE);
    echo ', wanted ', json_encode($want, JSON_UNESCAPED_UNICODE), "\n";
};

// Reading numbers: [value, place, sig figs, scientific].
$read = function (string $t) {
    $r = problem::read($t);
    return $r === null ? null : [problem::plain($r['value']), $r['place'], $r['sigfigs'], $r['sci']];
};
foreach (
    [
    '2.50' => ['2.5', -2, 3, false], '4700' => ['4700', 2, 2, false], '4700.' => ['4700', 0, 4, false],
    '0.0047' => ['0.0047', -4, 2, false], '0.00470' => ['0.0047', -5, 3, false], '100.0' => ['100', -1, 4, false],
    '7' => ['7', 0, 1, false], '10' => ['10', 1, 1, false], '.5' => ['0.5', -1, 1, false], '2,5' => ['2.5', -1, 2, false],
    '-3.20' => ['-3.2', -2, 3, false], '+3.2' => ['3.2', -1, 2, false], '2.5E-3' => ['0.0025', -4, 2, true],
    '2.5e-3' => ['0.0025', -4, 2, true], '2.50x10^-3' => ['0.0025', -5, 3, true], '2.5 x 10^-3' => ['0.0025', -4, 2, true],
    '2.5×10^(-3)' => ['0.0025', -4, 2, true], '2.5*10^3' => ['2500', 2, 2, true], '2.5·10-3' => ['0.0025', -4, 2, true],
    '2.5X10^4' => ['25000', 3, 2, true], '6.02x10^23' => ['602000000000000000000000', 21, 3, true],
    '2.5 −3'  => null, '2.50 g/mL' => ['2.5', -2, 3, false], '2.5 g' => ['2.5', -1, 2, false], '2.5E3 mL' => ['2500', 2, 2, true],
    '24.6°C' => ['24.6', -1, 3, false], '9.5 cm2' => ['9.5', -1, 2, false], 'abc' => null, '' => null, '2.5.1' => null,
    '2.5x' => null, '1,2,3' => null, '2.5x10^' => null, '5e' => null, '2.5e+' => null, '2.5x10' => null,
    ] as $text => $want
) {
    $check("read '$text'", $read((string)$text), $want);
}

// The answer of key lines: [kind, answer as typed, sig figs, weakest number].
$ans = function (string $key, bool $sci = false) {
    try {
        $p = new problem($key, $sci);
        return [$p->kind, $p->format(), $p->sigfigs, $p->weakest];
    } catch (problem_exception $e) {
        return $e->errorcode;
    }
};
foreach (
    [
    // The bank's adding and subtracting questions.
    '12.52 + 349.0 + 8.24' => ['add', '369.8', 4, 1], '5.682 + 3.4' => ['add', '9.1', 2, 1], '15.3 + 4.72' => ['add', '20.0', 3, 0],
    '0.236 + 0.04' => ['add', '0.28', 2, 1], '25.340 - 1.06' => ['add', '24.28', 4, 1], '50.0 - 12.34' => ['add', '37.7', 3, 0],
    '10.00 - 3.5' => ['add', '6.5', 2, 1], '1.0034 - 0.45' => ['add', '0.55', 2, 1], '7.5 + 2.26 + 1.311 + 2' => ['add',
    '13', 2, 3],
    '5.0E4 + 2.0E3' => ['add', '52000', 2, 0], '2.4E-3 + 3.7E-2' => ['add', '0.039', 2, 1], '9.0E3 - 2.0E4' => ['add',
    '-11000', 2, 1],
    // Multiplying and dividing.
    '4.52 * 2.1' => ['multiply', '9.5', 2, 1], '45.6 / 12.3' => ['multiply', '3.71', 3, 0],
    '84.72 / 6.3' => ['multiply', '13', 2, 1],
    '7.2 * 3.75 * 1.555' => ['multiply', '42', 2, 0], '1.50 * 1.05 * 1.00' => 'tie',
    '7.99E-5 * 5.66E-7' => ['multiply', '4.52x10^-11', 3, 0], '6.41E-3 / 8.04E7' => ['multiply', '7.97x10^-11', 3, 0],
    '2E6 / 5E-2' => ['multiply', '4x10^7', 1, 0], '2.2E4 * 5.1E-6' => ['multiply', '0.11', 2, 0],
    '9.98 * 1.00' => ['multiply', '9.98', 3, 0], '3.16 * 3.16' => ['multiply', '9.99', 3, 0],
    '3.17 * 3.16' => ['multiply', '10.0', 3, 0],
    // Rounding.
    'round 3.8471 to 3' => ['round', '3.85', 3, 0], 'round 47382 to 2' => ['round', '47000', 2, 0],
    'round 0.004738 to 2' => ['round', '0.0047', 2, 0], 'round 9.97 to 2' => ['round', '10.', 2, 0],
    'round 8362400 to 3' => ['round', '8.36x10^6', 3, 0], 'round 0.0000452 to 2' => ['round', '4.5x10^-5', 2, 0],
    // Lines that cannot be used.
    '45.6 /' => 'line', '45.6' => 'line', '4.5 + 2.1 * 3' => 'mixed', '2.5 + 2.5 * ' => 'line', '0 * 4.5' => 'number',
    'round 3.8 to 2' => 'keep', 'round 3.8 to 0' => 'keep', '1.25 * 1.0' => 'tie', '2.5 - 2.5' => 'zero',
    '5.55 * 2' => ['multiply', '10', 1, 1], '18.6 + 3.42' => ['add', '22.0', 3, 0], '6.3 * 4.8' => ['multiply', '30.', 2, 0],
    '7.1 * 42.' => 'ambiguous', '346 + 24' => ['add', '370.', 3, 0], 'round 300.4 to 2' => 'ambiguous',
    'round 155 to 2' => 'tie', 'one + two' => 'line',
    ] as $key => $want
) {
    $check("answer '$key'", $ans((string)$key), $want);
}
$check('ambiguous in scientific notation', $ans('6.3 * 4.8', true), ['multiply', '3.0x10^1', 2, 0]);
$check('scientific format', $ans('45.6 / 12.3', true), ['multiply', '3.71x10^0', 3, 0]);

// Marking: 9.25 g / 3.7 mL = 2.5 g/mL.
$p = new problem('9.25 / 3.7');
foreach (
    [
    '2.5' => ['right', 1.0], '2.5 g/mL' => ['right', 1.0], '2,5' => ['right', 1.0], '2.5E0' => ['right', 1.0],
    '25x10^-1' => ['right', 1.0],
    '2.50' => ['toomany', 0.5], '2.5000' => ['toomany', 0.5], '2.4999' => ['value', 0.0], '3' => ['toofew', 0.5],
    '2.8' => ['value', 0.0],
    '-2.5' => ['value', 0.0], 'two' => ['invalid', 0.0], '2.4' => ['rounding', 0.0], '0.25' => ['value', 0.0],
    ] as $typed => $want
) {
    $g = $p->grade((string)$typed);
    $check("grade 9.25/3.7 '$typed'", [$g['code'], $g['fraction']], $want);
}
// 45.6 / 12.3 = 3.70731…: truncating and wrong rounding.
$p = new problem('45.6 / 12.3');
foreach (
    ['3.71' => 'right', '3.707' => 'toomany', '3.70731707' => 'toomany', '3.7' => 'toofew', '3.70' => 'truncated',
        '3.72' => 'rounding',
    '4' => 'toofew', '3.8' => 'value', '371' => 'value'] as $typed => $want
) {
    $check("grade 45.6/12.3 '$typed'", $p->grade((string)$typed)['code'], $want);
}
// Adding to the tenths: 15.3 + 4.72 = 20.02, answer 20.0.
$p = new problem('15.3 + 4.72');
$cases = ['20.0' => 'right', '20.02' => 'toomany', '20' => 'toofew', '20.' => 'toofew', '2.00E1' => 'right', '20.00' => 'toomany'];
foreach ($cases as $typed => $want) {
    $check("grade 15.3+4.72 '$typed'", $p->grade((string)$typed)['code'], $want);
}
// 346 + 24 = 370 to the ones place: 370. is right, 370 has the right value but no decimal point.
$p = new problem('346 + 24');
foreach (
    ['370.' => ['right', 1.0], '370' => ['nopoint', 0.5], '3.70E2' => ['right', 1.0], '370.0' => ['toomany', 0.5],
    '3.7E2' => ['toofew', 0.5], '380.' => ['value', 0.0]] as $typed => $want
) {
    $g = $p->grade((string)$typed);
    $check("grade 346+24 '$typed'", [$g['code'], $g['fraction']], $want);
}
$check('round 9.97 to 2', (new problem('round 9.97 to 2'))->grade('10')['code'], 'nopoint');
// Too many places, compared with the exact result: 109.458 written 109.5 is half credit, though 109.5 itself rounds to 110.
$p = new problem('99 + 10.458');
$cases = ['109' => 'right', '109.5' => 'toomany', '109.46' => 'toomany', '109.458' => 'toomany', '109.45' => 'toomany',
    '108.6' => 'value', '110' => 'toofew'];
foreach ($cases as $typed => $want) {
    $check("grade 99+10.458 '$typed'", $p->grade((string)$typed)['code'], $want);
}
// Scientific notation required.
$p = new problem('2.2E4 * 5.1E-6', true);
$cases = ['1.1x10^-1' => 'right', '1.1E-1' => 'right', '0.11' => 'notation', '1.10E-1' => 'toomany', '11x10^-2' => 'right'];
foreach ($cases as $typed => $want) {
    $check("grade sci '$typed'", $p->grade((string)$typed)['code'], $want);
}
$p = new problem('2.5 * 2.0', true);
$check('sci between 1 and 10 needs no exponent', $p->grade('5.0')['code'], 'right');
// Numbers shown in the question.
$p = new problem('2.2E4 * 5.1E-6');
$check('shown', [$p->shown(0), $p->shown(1)], ['2.2x10^4', '5.1x10^-6']);
$names = array_map([problem::class, 'place_name'], [2, 0, -1, -3, -6]);
$check('place names', $names, ['hundreds', 'ones', 'tenths', 'thousandths', 'power']);

// Every correct answer of many random problems gets full marks, and is not a tie.
mt_srand(7);
$made = 0;
for ($i = 0; $i < 3000; $i++) {
    $n = fn() => number_format(mt_rand(1, 99999) / 10 ** mt_rand(0, 4), mt_rand(0, 4), '.', '');
    $key = $n() . ' ' . ['+', '-', '*', '/'][mt_rand(0, 3)] . ' ' . $n();
    try {
        $p = new problem($key, (bool)mt_rand(0, 1));
    } catch (problem_exception $e) {
        continue;
    }
    $made++;
    $g = $p->grade($p->format());
    if ($g['code'] !== 'right') {
        $check("random $key -> " . $p->format(), $g['code'], 'right');
    } else {
        $passed++;
    }
}
$check('random problems made', $made > 2000, true);

echo "$passed passed, $failed failed\n";
exit($failed ? 1 : 0);
