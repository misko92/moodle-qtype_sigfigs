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
 * A line of the key that cannot be used. The language string is key_<errorcode>.
 *
 * @package    qtype_sigfigs
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class problem_exception extends \Exception {
    /**
     * Constructor.
     *
     * @param string $errorcode line, mixed, number, keep, tie, zero or ambiguous
     * @param string $detail the part of the line that is wrong
     */
    public function __construct(
        /** @var string */
        public string $errorcode,
        /** @var string */
        public string $detail = ''
    ) {
        parent::__construct("$errorcode: $detail");
    }
}
