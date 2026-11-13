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
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle. If not, see <https://www.gnu.org/licenses/>.

namespace mod_aigradedassign\ai;

/**
 * Immutable result returned by an evaluation provider.
 *
 * @package    mod_aigradedassign
 * @copyright  2026 Alvaro Gregori
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class evaluation_result {
    /**
     * Constructor.
     *
     * @param string $feedback Plain-text feedback.
     * @param string $provider Provider identifier.
     * @param string $model Model identifier.
     * @param float|null $score Numeric grade from 0 to 10, when available.
     */
    public function __construct(
        public readonly string $feedback,
        public readonly string $provider,
        public readonly string $model,
        public readonly ?float $score = null,
    ) {
    }
}
