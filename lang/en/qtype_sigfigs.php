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
 * Strings for the sig figs question type (English).
 *
 * @package    qtype_sigfigs
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['answer'] = 'Answer';
$string['class_nopoint'] = 'Right value, no decimal point';
$string['class_notation'] = 'Right value, not in scientific notation';
$string['class_right'] = 'Right';
$string['class_rounding'] = 'Last digit rounded the wrong way';
$string['class_toofew'] = 'Right value, rounded too far';
$string['class_toomany'] = 'Right value, too many significant figures';
$string['class_truncated'] = 'Cut off instead of rounded';
$string['class_value'] = 'Wrong value';
$string['correctansweris'] = 'The correct answer is {$a}.';
$string['count_many'] = '{$a} significant figures';
$string['count_one'] = '1 significant figure';
$string['howto'] = 'How sig figs work';
$string['howto_add_1'] = '<strong>Find</strong> the last decimal place of each measurement (tenths, hundredths …).';
$string['howto_add_2'] = '<strong>Calculate</strong>, keeping all the digits for now.';
$string['howto_add_3'] = '<strong>Round</strong> the answer to the last decimal place of the least precise measurement.';
$string['howto_multiply_1'] = '<strong>Count</strong> the significant figures in each measurement.';
$string['howto_multiply_2'] = '<strong>Calculate</strong>, keeping all the digits for now.';
$string['howto_multiply_3'] = '<strong>Round</strong> the answer to as many significant figures as the measurement with the fewest.';
$string['howto_round_1'] = '<strong>Count</strong> the significant figures you need, starting at the first non-zero digit.';
$string['howto_round_2'] = '<strong>Look</strong> at the next digit: 5 or more rounds up, less than 5 keeps the last digit.';
$string['howto_round_3'] = '<strong>Drop</strong> the extra digits. In front of the decimal point, they become zeros.';
$string['howto_typing'] = '<strong>Typing:</strong> type only the number; the unit is next to the box. For scientific notation type <code>2.5E-3</code> or <code>2.5x10^-3</code>.';
$string['howto_typing_sci'] = '<strong>Typing:</strong> write the answer in scientific notation: <code>2.5E-3</code> or <code>2.5x10^-3</code>. The unit is next to the box.';
$string['howto_zeros'] = '<strong>Zeros:</strong> zeros between digits count (305 has 3). Leading zeros never count (0.0047 has 2). Trailing zeros count only with a decimal point (4700 has 2, 4.700 has 4).';
$string['key_ambiguous'] = 'the answer {$a} would need trailing zeros that no decimal point can show. Use other numbers, or set "Scientific notation" to Yes.';
$string['key_keep'] = 'cannot round to {$a} significant figures.';
$string['key_line'] = 'Line {$a->line}: {$a->problem}';
$string['key_mixed'] = 'use either + and − or × and ÷ in one line, not both: {$a}';
$string['key_number'] = '"{$a}" is not a number that can be used.';
$string['key_tie'] = 'the result {$a} is exactly halfway, so how to round it depends on the rule taught. Change a number.';
$string['key_zero'] = 'the answer is zero.';
$string['keyheader'] = 'The problems';
$string['msg_nopoint'] = 'Right value, but {$a->typed} has only {$a->n}: a trailing zero counts only with a decimal point. Write {$a->typed}. to show it is significant.';
$string['msg_notation'] = 'Right value and significant figures, but write it in scientific notation, like <code>5.2E4</code> or <code>5.2x10^4</code>.';
$string['msg_right_place'] = 'Correct! The answer goes to the {$a->place}.';
$string['msg_right_sf'] = 'Correct! The answer has {$a->k}.';
$string['msg_rounding'] = 'Close, but the last digit is off by one. Check your rounding: if the first digit you drop is 5 or more, round up; otherwise keep the last digit.';
$string['msg_toofew_place'] = 'Right value, but rounded too far: {$a->typed} stops at the {$a->theirplace}, and the answer should go to the {$a->place}.';
$string['msg_toofew_sf'] = 'Right value, but rounded too far: {$a->typed} has only {$a->n}, and the answer should have {$a->k}.';
$string['msg_toomany_place'] = 'Right value, but too many decimal places: {$a->typed} goes to the {$a->theirplace}, and the answer should stop at the {$a->place}.';
$string['msg_toomany_sf'] = 'Right value, but too many significant figures: {$a->typed} has {$a->n}, and the answer should have {$a->k}.';
$string['msg_truncated'] = 'Close: you cut off the extra digits. Round instead: if the first digit you drop is 5 or more, round the last digit up.';
$string['msg_value'] = 'This is not the right value. Check your calculation.';
$string['notanumber'] = 'Type a number, like 2.50 or 2.5E-3.';
$string['partialcredit'] = 'Half marks for the right value';
$string['partialcredit_help'] = 'Yes: an answer with the right value but too many or too few significant figures (or not in scientific notation when that is required) gets half marks. No: only a fully correct answer gets marks.';
$string['place_hundreds'] = 'hundreds place';
$string['place_hundredths'] = 'hundredths place';
$string['place_ones'] = 'ones place';
$string['place_power'] = '10^{$a} place';
$string['place_tens'] = 'tens place';
$string['place_tenthousandths'] = 'ten-thousandths place';
$string['place_tenths'] = 'tenths place';
$string['place_thousands'] = 'thousands place';
$string['place_thousandths'] = 'thousandths place';
$string['pleaseanswer'] = 'Please type an answer.';
$string['pluginname'] = 'Sig figs';
$string['pluginname_help'] = 'Students type a calculated or rounded number. It is marked for its value and for its significant figures, and the feedback says what to fix.';
$string['pluginnameadding'] = 'Adding a sig figs question';
$string['pluginnameediting'] = 'Editing a sig figs question';
$string['pluginnamesummary'] = 'Students type a calculated or rounded number, marked for its value and its significant figures.';
$string['privacy:metadata'] = 'The sig figs question type does not store any personal data of its own. Answers are stored by the question engine.';
$string['problems'] = 'Problems';
$string['problems_help'] = 'One version per line; each attempt gets one at random.

* <code>12.52 + 349.0 + 8.24</code>: adding and subtracting (round to the least precise decimal place)
* <code>45.6 / 12.3</code>: multiplying and dividing (keep the fewest significant figures)
* <code>2.2E4 * 5.1E-6</code>: numbers in scientific notation
* <code>round 3.8471 to 3</code>: rounding one number

Add <code>| a note</code> to use with {note}. In the question text, {1}, {2}, {3} … are the numbers of the line and {answer} is the answer, and for rounding {keep} is how many significant figures to keep. Trailing zeros without a decimal point do not count (4700 has 2 significant figures). Lines whose answer is exactly halfway, or would need trailing zeros that no decimal point can show (300 to 2 significant figures), are refused unless Scientific notation is Yes. An answer like 370 to 3 significant figures is written 370. (with the decimal point).';
$string['regradeissuenumversions'] = 'The number of versions has changed.';
$string['rule_add'] = 'Adding and subtracting: round to the last decimal place of the least precise measurement. Here that is {$a->weakest}, which goes to the {$a->place}, so the answer is {$a->answer}.';
$string['rule_multiply'] = 'Multiplying and dividing: the answer keeps as many significant figures as the measurement with the fewest. Here that is {$a->weakest}, with {$a->k}, so the answer is {$a->answer}.';
$string['rule_round'] = 'Count {$a->k} starting at the first non-zero digit, then look at the next digit: 5 or more rounds up. The answer is {$a->answer}.';
$string['scientific'] = 'Scientific notation';
$string['scientific_help'] = 'Yes: the answer must be written in scientific notation (numbers from 1 to 10 need no power of ten). The question text should say so.';
$string['showhints'] = 'Help and explanations';
$string['showhints_help'] = 'Yes (practice): a fold-out "How sig figs work" box, and the feedback explains the rule for this problem. No (tests): the feedback only says what is wrong.';
$string['unit'] = 'Unit';
$string['unit_help'] = 'Shown after the answer box, for example g/mL. It is never marked. Multilang spans work here.';
