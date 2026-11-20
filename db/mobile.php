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
 * Moodle app support for the star rating activity.
 *
 * Being an activity is what makes the app work here. The app registers a
 * content link handler for every site plugin module, so a link to
 * /mod/starrating/view.php opens the activity natively in the app instead of a
 * browser, and the activity page is a site plugin template, where a rating can
 * be submitted declaratively through core-site-plugins-call-ws.
 *
 * coursepagemethod renders the stars inline on the course page, the way they
 * appear on the web. The app pipes that content through core-format-text, where
 * its own directives cannot run, so the init handler ships the one thing that
 * cannot be declared: the tap on a course page star, which saves the rating and
 * repaints the stars without opening anything.
 *
 * @package    mod_starrating
 * @copyright  2026 Think Modular
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

global $CFG;

// The app downloads the stylesheet again only when this number changes. The
// plugin version changes only with an upgrade, so a change to styles.css alone
// never reached the app. A fingerprint of the file changes with every edit.
$stylesversion = hexdec(substr((string) sha1_file($CFG->dirroot . '/mod/starrating/styles.css'), 0, 7));

// The activity icon in the star colour, when the site asks for it.
$iconurl = \mod_starrating\local\appearance::get_icon_url();
$icon = $iconurl ? $iconurl->out(false) : $CFG->wwwroot . '/mod/starrating/pix/monologo.svg';

$addons = [
    'mod_starrating' => [
        'handlers' => [
            'starrating' => [
                'delegate' => 'CoreCourseModuleDelegate',
                'method' => 'mobile_view_activity',
                'coursepagemethod' => 'mobile_course_page',
                'init' => 'mobile_init',
                'displaydata' => [
                    'icon' => $icon,
                    // Scopes the styles that hide the app's module icon and
                    // centre the stars on the course page.
                    'class' => 'starrating-app-item',
                ],
                'styles' => [
                    'url' => $CFG->wwwroot . '/mod/starrating/styles.css',
                    'version' => (int) $stylesversion,
                ],
                'ptrenabled' => true,
            ],
        ],
        'lang' => [
            ['pluginname', 'mod_starrating'],
            ['modulename', 'mod_starrating'],
            ['ratingsaved', 'mod_starrating'],
            ['ratingcleared', 'mod_starrating'],
        ],
    ],
];
