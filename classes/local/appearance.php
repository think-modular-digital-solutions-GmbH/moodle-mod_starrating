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

namespace mod_starrating\local;

use moodle_url;

/**
 * The site wide colour of the stars and of the activity icon.
 *
 * The colour reaches the stars as a CSS custom property on the widget rather
 * than through a stylesheet, because the stylesheet is static and cached, and
 * because the Moodle app takes its markup and styles.css but nothing else.
 *
 * @package    mod_starrating
 * @copyright  2026 Think Modular
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class appearance {
    /** @var string Stroke of the activity icon when it is not coloured. */
    const DEFAULT_ICON_COLOUR = '#212529';

    /**
     * The configured star colour, or an empty string for the built in gold.
     *
     * The colour picker already validates what it stores. This check repeats
     * it narrowly, because the value ends up in a style attribute and in an
     * SVG: anything that could close either is refused.
     *
     * @return string
     */
    public static function get_colour(): string {
        $colour = trim((string) get_config('mod_starrating', 'starcolour'));

        return self::is_safe_colour($colour) ? $colour : '';
    }

    /**
     * Whether a colour value can be written into CSS and SVG as it is.
     *
     * Allows hex codes and the rgb(), hsl() and named forms the core colour
     * picker accepts, and nothing that could end a declaration or attribute.
     *
     * @param string $colour The value to check.
     * @return bool
     */
    public static function is_safe_colour(string $colour): bool {
        return $colour !== '' && (bool) preg_match('/^[#a-zA-Z0-9(),.%\s]{1,64}$/', $colour);
    }

    /**
     * Template variables that colour a row of stars.
     *
     * @return array colourstyle, the style attribute value or an empty string,
     *     and colourclasses, extra classes for the widget.
     */
    public static function template_context(): array {
        $colour = self::get_colour();
        if ($colour === '') {
            return ['colourstyle' => '', 'colourclasses' => ''];
        }

        $classes = 'starrating-coloured';
        if (get_config('mod_starrating', 'colouroutline')) {
            $classes .= ' starrating-coloured-outline';
        }

        return [
            'colourstyle' => '--starrating-colour: ' . $colour . ';',
            'colourclasses' => $classes,
        ];
    }

    /**
     * The colour of the activity icon, or an empty string when it keeps its own.
     *
     * @return string
     */
    public static function get_icon_colour(): string {
        return get_config('mod_starrating', 'colouricon') ? self::get_colour() : '';
    }

    /**
     * Where the coloured activity icon is served, or null when it is not coloured.
     *
     * The colour is part of the URL, so a browser that cached the icon fetches
     * it again as soon as the colour changes.
     *
     * @return moodle_url|null
     */
    public static function get_icon_url(): ?moodle_url {
        $colour = self::get_icon_colour();
        if ($colour === '') {
            return null;
        }

        return new moodle_url('/mod/starrating/icon.php', ['rev' => self::get_icon_revision($colour)]);
    }

    /**
     * A short fingerprint of an icon colour, for the icon URL.
     *
     * @param string $colour The icon colour.
     * @return string
     */
    public static function get_icon_revision(string $colour): string {
        return substr(sha1($colour), 0, 8);
    }

    /**
     * The activity icon, drawn in the given colour.
     *
     * @param string $colour A colour that passed is_safe_colour(), or an empty
     *     string for the icon's own colour.
     * @return string SVG markup.
     */
    public static function get_icon_svg(string $colour): string {
        global $CFG;

        $svg = (string) file_get_contents($CFG->dirroot . '/mod/starrating/pix/monologo.svg');
        if ($colour === '' || !self::is_safe_colour($colour)) {
            return $svg;
        }

        return str_replace(
            'stroke="' . self::DEFAULT_ICON_COLOUR . '"',
            'stroke="' . s($colour) . '"',
            $svg
        );
    }
}
