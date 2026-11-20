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

namespace mod_starrating;

use mod_starrating\local\appearance;

/**
 * Tests for the site wide star colour.
 *
 * @package    mod_starrating
 * @copyright  2026 Think Modular
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \mod_starrating\local\appearance
 */
#[\PHPUnit\Framework\Attributes\CoversClass(\mod_starrating\local\appearance::class)]
final class appearance_test extends \advanced_testcase {
    /**
     * Without a colour the stars and the icon keep their own colours.
     *
     * @return void
     */
    public function test_no_colour_changes_nothing(): void {
        $this->resetAfterTest();

        set_config('colouroutline', 1, 'mod_starrating');
        set_config('colouricon', 1, 'mod_starrating');

        $this->assertSame(['colourstyle' => '', 'colourclasses' => ''], appearance::template_context());
        $this->assertNull(appearance::get_icon_url());
        $this->assertStringContainsString('stroke="#212529"', appearance::get_icon_svg(appearance::get_icon_colour()));
    }

    /**
     * A colour reaches the stars, and the outline only when asked for.
     *
     * @return void
     */
    public function test_colour_reaches_the_stars(): void {
        $this->resetAfterTest();

        set_config('starcolour', '#0f6cbf', 'mod_starrating');

        $context = appearance::template_context();
        $this->assertSame('--starrating-colour: #0f6cbf;', $context['colourstyle']);
        $this->assertSame('starrating-coloured', $context['colourclasses']);

        set_config('colouroutline', 1, 'mod_starrating');
        $this->assertSame('starrating-coloured starrating-coloured-outline', appearance::template_context()['colourclasses']);
    }

    /**
     * The icon is coloured only when asked for, and its URL follows the colour.
     *
     * @return void
     */
    public function test_icon_colour(): void {
        $this->resetAfterTest();

        set_config('starcolour', '#0f6cbf', 'mod_starrating');
        $this->assertNull(appearance::get_icon_url());

        set_config('colouricon', 1, 'mod_starrating');
        $url = appearance::get_icon_url();
        $this->assertNotNull($url);
        $this->assertStringContainsString('/mod/starrating/icon.php', $url->out(false));

        $svg = appearance::get_icon_svg(appearance::get_icon_colour());
        $this->assertStringContainsString('stroke="#0f6cbf"', $svg);
        $this->assertStringNotContainsString('#212529', $svg);

        set_config('starcolour', '#c00', 'mod_starrating');
        $this->assertNotEquals($url->out(false), appearance::get_icon_url()->out(false));
    }

    /**
     * A value that could break out of a style attribute or the SVG is ignored.
     *
     * @return void
     */
    public function test_unsafe_colour_is_ignored(): void {
        $this->resetAfterTest();

        foreach (['red; background: url(x)', '#fff" onload="x', '</svg>', 'a:b'] as $value) {
            set_config('starcolour', $value, 'mod_starrating');
            $this->assertSame('', appearance::get_colour(), $value);
        }

        set_config('starcolour', 'rgb(15, 108, 191)', 'mod_starrating');
        $this->assertSame('rgb(15, 108, 191)', appearance::get_colour());
    }
}
