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
 * The activity icon in the colour set for the stars.
 *
 * An icon is a public asset, like the static one in pix/, and the colour is a
 * site setting, so this needs no login and sets no cookies. The Moodle app
 * fetches it the same way.
 *
 * @package    mod_starrating
 * @copyright  2026 Think Modular
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// phpcs:disable moodle.Files.RequireLogin.Missing
define('NO_MOODLE_COOKIES', true);
define('NO_DEBUG_DISPLAY', true);

require_once(__DIR__ . '/../../config.php');

use mod_starrating\local\appearance;

$rev = optional_param('rev', '', PARAM_ALPHANUM);
$colour = appearance::get_icon_colour();

header('Content-Type: image/svg+xml');
header('X-Content-Type-Options: nosniff');

// The URL carries a fingerprint of the colour, so a matching one never changes.
if ($colour !== '' && $rev === appearance::get_icon_revision($colour)) {
    header('Cache-Control: public, max-age=31536000, immutable');
} else {
    header('Cache-Control: public, max-age=300');
}

echo appearance::get_icon_svg($colour);
