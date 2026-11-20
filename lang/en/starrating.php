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
 * English strings for the star rating activity.
 *
 * @package    mod_starrating
 * @copyright  2026 Think Modular
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['activityname'] = 'Name';
$string['activityname_help'] = 'The name of this activity is what people rate. It is shown next to the stars on the course page, so write it as the thing being judged, for example "Teaching quality".';
$string['allactivities'] = 'All activities';
$string['allcourses'] = 'All courses';
$string['allowclear'] = 'Allow withdrawing a rating';
$string['allowclear_desc'] = 'Default for new activities: show a link that lets people remove the rating they gave.';
$string['allowclear_help'] = 'Shows a link next to the stars with which people can remove the rating they gave.';
$string['allowfeedback'] = 'Ask for text feedback';
$string['allowfeedback_desc'] = 'Default for new activities: show a short text field below the stars, in which people can say why they rated the way they did.';
$string['allowfeedback_help'] = 'Shows a short text field below the stars, in which people can add a few lines of feedback to their rating, up to 255 characters. The text is sent together with the stars and is only stored while there is a rating: withdrawing the rating removes the text too.

Teachers see the feedback next to each rating in the course report.';
$string['appearance'] = 'Appearance';
$string['applyfilter'] = 'Apply filter';
$string['averagemixed'] = 'Average {$a->percent}% of the scale from {$a->count} ratings, on scales of different lengths';
$string['averages'] = 'Averages';
$string['averagescaption'] = 'Average rating per selected grouping';
$string['averagetext'] = 'Average {$a->average} of {$a->max} from {$a->count} ratings';
$string['clearrating'] = 'Withdraw';
$string['clearratingaria'] = 'Withdraw your rating for {$a}';
$string['colaverage'] = 'Average';
$string['colcourse'] = 'Course';
$string['colcriterion'] = 'Activity';
$string['colfeedback'] = 'Feedback';
$string['colouricon'] = 'Also colour the activity icon';
$string['colouricon_desc'] = 'Draw the activity icon in the star colour, on the course page, on the activity page and in the Moodle app. The activity chooser keeps the standard icon.';
$string['colouroutline'] = 'Also colour the outline of empty stars';
$string['colouroutline_desc'] = 'Draw the outline of stars that are not rated in the star colour too, instead of grey.';
$string['colrating'] = 'Rating';
$string['colratings'] = 'Ratings';
$string['colscale'] = 'Stars';
$string['coltimemodified'] = 'Last changed';
$string['coluser'] = 'User';
$string['confirmclearrating'] = 'Do you want to withdraw your rating for "{$a}"?';
$string['confirmrating'] = 'Do you want to rate "{$a->criterion}" with {$a->stars} of {$a->max} stars?';
$string['coursereport'] = 'Star ratings';
$string['coursesummarycaption'] = 'Average rating per star rating activity of this course';
$string['details'] = 'Individual ratings';
$string['displaysettings'] = 'Display';
$string['eventratingsubmitted'] = 'Star rating submitted';
$string['feedbacklabel'] = 'Your feedback (optional)';
$string['filteractivity'] = 'Activity';
$string['filtercourse'] = 'Course';
$string['filtergroupby'] = 'Group by';
$string['filterheading'] = 'Filter';
$string['groupbycourse'] = 'Course';
$string['groupbycoursecriterion'] = 'Course and activity';
$string['groupbycriterion'] = 'Activity';
$string['guestcannotrate'] = 'Guests cannot rate. Please log in to submit a rating.';
$string['invalidrating'] = 'The rating must be a number of stars between 0 and {$a}.';
$string['maxstars'] = 'Number of stars';
$string['maxstars_desc'] = 'Default for new activities: how many stars people choose from.';
$string['maxstars_help'] = 'How many stars people choose from, between 2 and 10. A longer scale lets people be more precise, a shorter one is quicker to judge.

The scale of an activity that has already been rated can be lengthened at any time, but it can only be shortened down to the highest rating anybody has given, because ratings above the new maximum could no longer be shown.';
$string['maxstarstoolow'] = 'This activity has already been rated with {$a} stars, so the scale cannot be made shorter than that.';
$string['modulename'] = 'Star rating';
$string['modulename_help'] = 'The star rating activity puts a row of stars on the course page. Everyone with the right permission can give one rating, and change or withdraw it later.

The name of the activity is what is being rated, so add one activity per thing you want feedback on. How many stars people choose from is set per activity, between 2 and 10. The stars appear directly on the course page, like a label, and work in the Moodle app as well.

Teachers see the ratings of their own course under *Star ratings* in the course menu; site administration reports the averages across all courses.';
$string['modulenameplural'] = 'Star ratings';
$string['noratingsyet'] = 'No ratings yet';
$string['noresults'] = 'No ratings match the current filter.';
$string['notratedyet'] = 'You have not rated {$a} yet.';
$string['overallaverage'] = 'Overall';
$string['pluginadministration'] = 'Star rating administration';
$string['pluginname'] = 'Star rating';
$string['privacy:metadata:starrating_rating'] = 'The star ratings that users submitted.';
$string['privacy:metadata:starrating_rating:feedback'] = 'The text feedback the user gave with the rating.';
$string['privacy:metadata:starrating_rating:rating'] = 'The number of stars the user gave.';
$string['privacy:metadata:starrating_rating:starratingid'] = 'The activity that was rated.';
$string['privacy:metadata:starrating_rating:timecreated'] = 'The time the rating was first submitted.';
$string['privacy:metadata:starrating_rating:timemodified'] = 'The time the rating was last changed.';
$string['privacy:metadata:starrating_rating:userid'] = 'The user who submitted the rating.';
$string['ratestars'] = 'Rate {$a->criterion} with {$a->stars} of {$a->max} stars';
$string['ratingcleared'] = 'Your rating was withdrawn.';
$string['ratinggroup'] = 'Star rating for {$a}';
$string['ratingsaved'] = 'Your rating was saved.';
$string['reportaverages'] = 'Star rating averages';
$string['reportdetails'] = 'Star ratings by user';
$string['resetratings'] = 'Delete all star ratings';
$string['savefeedback'] = 'Save feedback';
$string['showaverage'] = 'Show the average';
$string['showaverage_desc'] = 'Default for new activities: show the average rating and the number of ratings next to the stars.';
$string['showaverage_help'] = 'Shows the average rating and the number of ratings next to the stars.';
$string['starcolour'] = 'Star colour';
$string['starcolour_desc'] = 'Colour of rated stars, as a hex code such as #0f6cbf. Leave empty for the standard gold. Choose a colour with a contrast of at least 3:1 against the page background.';
$string['starrating:addinstance'] = 'Add a new star rating';
$string['starrating:rate'] = 'Submit a star rating';
$string['starrating:viewcoursereport'] = 'View the star ratings of a course, including who rated what';
$string['starrating:viewreports'] = 'View the star rating report, including who rated what';
$string['starsofmax'] = '{$a->stars} of {$a->max}';
$string['viewaverages'] = 'View the averages';
$string['viewdetails'] = 'View the individual ratings';
$string['yourrating'] = 'Your rating for {$a->criterion}: {$a->stars} of {$a->max} stars';
