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

namespace mod_starrating\output;

use cm_info;
use context_module;
use mod_starrating\local\appearance;
use mod_starrating\local\rating_manager;
use mod_starrating\local\rating_token;
use moodle_url;
use renderable;
use renderer_base;
use templatable;

/**
 * The stars of one star rating activity.
 *
 * How many there are is a per activity setting, two to ten. Rendered inline on
 * the course page, the way a label renders its text, and again on the activity
 * page itself. Every star is a plain link to rate.php, which stores the rating
 * and returns to the page it was given on.
 *
 * An activity that asks for text feedback turns the stars into the submit
 * buttons of one form instead, so that a click on a star sends the text along
 * with it. Rating still takes a single click and still needs no JavaScript.
 *
 * @package    mod_starrating
 * @copyright  2026 Think Modular
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class rating_widget implements renderable, templatable {
    /**
     * Constructor.
     *
     * @param cm_info $cm The course module the stars belong to.
     * @param moodle_url|null $returnurl Page to return to after rating.
     * @param bool $showname Whether to show the activity name above the stars.
     */
    public function __construct(
        /** @var cm_info The course module the stars belong to. */
        protected cm_info $cm,
        /** @var moodle_url|null Page to return to after rating. */
        protected ?moodle_url $returnurl = null,
        /** @var bool Whether to show the activity name above the stars. */
        protected bool $showname = true
    ) {
    }

    /**
     * Build the template context.
     *
     * @param renderer_base $output Renderer.
     * @return array Template context.
     */
    public function export_for_template(renderer_base $output): array {
        $context = context_module::instance($this->cm->id);
        $name = format_string($this->cm->name, true, ['context' => $context]);
        $customdata = (array) $this->cm->customdata;

        $userrating = rating_manager::get_user_rating($this->cm->instance);
        $stats = rating_manager::get_stats($this->cm->instance);
        $canrate = rating_manager::can_rate($context);
        $showaverage = !empty($customdata['showaverage']);
        $allowclear = !empty($customdata['allowclear']);
        $feedbackform = $canrate && !empty($customdata['allowfeedback']);

        // The scale travels in the course cache, so the course page needs no
        // extra query, but a cache built before the setting existed has none.
        $maxstars = isset($customdata['maxstars'])
            ? rating_manager::normalise_max_stars($customdata['maxstars'])
            : rating_manager::get_max_stars($this->cm->instance);

        $stars = [];
        for ($value = 1; $value <= $maxstars; $value++) {
            $stars[] = [
                'value' => $value,
                'on' => $value <= $userrating,
                'url' => $canrate && !$feedbackform ? $this->build_rate_url($value)->out(false) : null,
                'label' => get_string('ratestars', 'mod_starrating', (object) [
                    'stars' => $value,
                    'max' => $maxstars,
                    'criterion' => $name,
                ]),
            ];
        }

        $userfeedback = $feedbackform ? rating_manager::get_user_feedback($this->cm->instance) : '';

        return [
            'cmid' => $this->cm->id,
            'instanceid' => $this->cm->instance,
            'name' => $name,
            'showname' => $this->showname,
            'userrating' => $userrating,
            'maxstars' => $maxstars,
            'count' => $stats->count,
            'average' => $stats->average,
            'canrate' => $canrate,
            'stars' => $stars,
            'grouplabel' => get_string('ratinggroup', 'mod_starrating', $name),
            'statustext' => rating_manager::get_status_text($name, $userrating, $maxstars),
            'showaverage' => $showaverage,
            'averagetext' => rating_manager::get_average_text($stats, $maxstars),
            'canclear' => $canrate && $allowclear && $userrating > 0,
            'clearurl' => $canrate ? $this->build_rate_url(0)->out(false) : null,
            'clearlabel' => get_string('clearrating', 'mod_starrating'),
            'clearaltlabel' => get_string('clearratingaria', 'mod_starrating', $name),
            'feedbackform' => $feedbackform,
            'formaction' => (new moodle_url('/mod/starrating/rate.php'))->out(false),
            'formparams' => $feedbackform ? $this->build_form_params() : [],
            'feedback' => $userfeedback,
            'feedbackmaxlength' => rating_manager::MAX_FEEDBACK_LENGTH,
            'feedbacklabel' => get_string('feedbacklabel', 'mod_starrating'),
            'savefeedbacklabel' => get_string('savefeedback', 'mod_starrating'),
        ] + appearance::template_context();
    }

    /**
     * The hidden fields of the feedback form.
     *
     * @return array List of name and value.
     */
    protected function build_form_params(): array {
        global $USER;

        $params = [
            ['name' => 'id', 'value' => $this->cm->id],
            ['name' => 'token', 'value' => rating_token::generate_for_form((int) $USER->id, (int) $this->cm->id)],
        ];

        if ($this->returnurl) {
            $params[] = ['name' => 'returnurl', 'value' => $this->returnurl->out_as_local_url(false)];
        }

        return $params;
    }

    /**
     * Link to the endpoint that stores a rating.
     *
     * @param int $rating Number of stars, 0 to withdraw the rating.
     * @return moodle_url
     */
    protected function build_rate_url(int $rating): moodle_url {
        global $USER;

        $params = [
            'id' => $this->cm->id,
            'rating' => $rating,
            'token' => rating_token::generate((int) $USER->id, (int) $this->cm->id, $rating),
        ];

        if ($this->returnurl) {
            $params['returnurl'] = $this->returnurl->out_as_local_url(false);
        }

        return new moodle_url('/mod/starrating/rate.php', $params);
    }
}
