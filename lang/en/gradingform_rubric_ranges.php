<?php
// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Language file for plugin gradingform_rubric_ranges
 *
 * @package    gradingform_rubric_ranges
 * @copyright  2022 Heena Agheda <heenaagheda@catalyst-au.net>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Ranged rubric';
$string['criteria'] = 'Criteria';
$string['ratings'] = 'Ratings';
$string['points'] = 'Points';
$string['pts'] = 'pts';
$string['range'] = 'Ranged';
$string['downloadpdf'] = 'Download PDF';

$string['addcriterion'] = 'Add criterion';
$string['additionalfeedback'] = 'Additional feedback';
$string['alwaysshowdefinition'] = 'Allow users to preview rubric (otherwise it will only be displayed after grading)';
$string['backtoediting'] = 'Back to editing';
$string['confirmdeletecriterion'] = 'Are you sure you want to delete this criterion?';
$string['confirmdeletelevel'] = 'Are you sure you want to delete this level?';
$string['criterion'] = 'Criterion {$a}';
$string['criterionaddlevel'] = 'Add level';
$string['criteriondelete'] = 'Delete criterion';
$string['criterionduplicate'] = 'Duplicate criterion';
$string['criterionempty'] = 'Click to edit criterion';
$string['criterionmovedown'] = 'Move down';
$string['criterionmoveup'] = 'Move up';
$string['criterionremark'] = 'Remark for criterion {$a->description}: {$a->remark}';
$string['definerubric'] = 'Define rubric';
$string['description'] = 'Description';
$string['enableremarks'] = 'Allow grader to add text remarks for each criterion';
$string['err_mintwolevels'] = 'Each criterion must have at least two levels';
$string['err_nocriteria'] = 'Rubric must contain at least one criterion';
$string['err_nodefinition'] = 'Level definition can not be empty';
$string['err_nodescription'] = 'Criterion description can not be empty';
$string['err_novariations'] = 'Criterion levels cannot all be worth the same number of points';
$string['err_scoreformat'] = 'Number of points for each level must be a valid number';
$string['err_duplicatescore'] = 'Number of points for each level must be a unique number';
$string['err_totalscore'] = 'Maximum number of points possible when graded by the rubric must be more than zero';
$string['gradingof'] = '{$a} grading';
$string['level'] = 'Level {$a->definition}, {$a->score} points.';
$string['leveldelete'] = 'Delete level {$a}';
$string['leveldefinition'] = 'Level {$a} definition';
$string['levelempty'] = 'Click to edit level';
$string['levelrange'] = '{$a->rangestart} to {$a->rangeend}';
$string['levelsgroup'] = 'Levels group';
$string['lockzeropoints'] = 'Calculate grade having a minimum score of the minimum achievable grade for the rubric';
$string['lockzeropoints_help'] = 'This setting only applies if the sum of the minimum number of points for each criterion is greater than 0. If ticked, the minimum score of the activity will be the minimum achievable grade for the rubric. If unticked, the minimum possible score for the rubric will be mapped to the minimum grade available for the activity (which is 0 unless a scale is used).';
$string['name'] = 'Name';
$string['needregrademessage'] = 'The rubric definition was changed after this student had been graded. The student can not see this rubric until you check the rubric and update the grade.';
$string['notset'] = 'Not set';


$string['pointsvalue'] = '{$a} points';
$string['previewrubric'] = 'Preview rubric';
$string['privacy:metadata:criterionid'] = 'An identifier for a specific criterion being graded.';
$string['privacy:metadata:fillingssummary'] = 'Stores information about the user\'s grade created by the rubric.';
$string['privacy:metadata:instanceid'] = 'An identifier relating to a grade in an activity.';
$string['privacy:metadata:levelid'] = 'The level obtained in the rubric.';
$string['privacy:metadata:remark'] = 'Remarks related to the rubric criterion being assessed.';
$string['regrademessage1'] = 'You are about to save changes to a rubric that has already been used for grading. Please indicate if existing grades need to be reviewed. If you set this then the rubric will be hidden from students until their item is regraded.';
$string['regrademessage5'] = 'You are about to save significant changes to a rubric that has already been used for grading. The gradebook value will be unchanged, but the rubric will be hidden from students until their item is regraded.';
$string['regradeoption0'] = 'Do not mark for regrade';
$string['regradeoption1'] = 'Mark for regrade';
$string['restoredfromdraft'] = 'NOTE: The last attempt to grade this person was not saved properly so draft grades have been restored. If you want to cancel these changes use the \'Cancel\' button below.';
$string['rubric'] = 'Rubric';
$string['rubricmapping'] = 'Score to grade mapping rules';
$string['rubricmappingexplained'] = 'The minimum possible score for this rubric is <b>{$a->minscore} points</b>. It will be converted to the minimum grade available for the activity (which is 0 unless a scale is used). The maximum score of <b>{$a->maxscore} points</b> will be converted to the maximum grade. Intermediate scores will be converted respectively.

If a scale is used for grading, the score will be rounded and converted to the scale elements as if they were consecutive integers.

This grade calculation may be changed by editing the form and ticking the box \'Calculate grade having a minimum score of the minimum achievable grade for the rubric\'.';
$string['rubricnotcompleted'] = 'Please choose something for each criterion';
$string['rubricoptions'] = 'Rubric options';
$string['rubricstatus'] = 'Current rubric status';
$string['save'] = 'Save';
$string['saverubric'] = 'Save rubric and make it ready';
$string['saverubricdraft'] = 'Save as draft';
$string['scoreinputforlevel'] = 'Score input for level {$a}';
$string['scorepostfix'] = '{$a} points';
$string['showdescriptionstudent'] = 'Display rubric description to those being graded';
$string['showdescriptionteacher'] = 'Display rubric description during evaluation';
$string['showremarksstudent'] = 'Show remarks to those being graded';
$string['showscorestudent'] = 'Display points for each level to those being graded';
$string['showscoreteacher'] = 'Display points for each level during evaluation';
$string['sortlevelsasc'] = 'Sort order for levels:';
$string['sortlevelsasc0'] = 'Descending by number of points';
$string['sortlevelsasc1'] = 'Ascending by number of points';
$string['zerolevelsabsent'] = 'Warning: The minimum possible score for this rubric is not 0; this can result in unexpected grades for the activity. To avoid this, each criterion should have a level with 0 points.<br>
This warning may be ignored if a scale is used for grading, and the minimum levels in the rubric correspond to the minimum value of the scale.';

// IED extension strings.
$string['enablenumericgrading'] = 'Enable numeric grading';
$string['enablenumericgrading_help'] = 'If enabled, the grader enters a numeric grade for every criterion. The matching level is selected automatically and its definition is proposed as feedback, which can be edited.';
$string['enablevalidation'] = 'Enable academic validation';
$string['enablevalidation_help'] = 'If enabled, users with the capability \'gradingform/rubric_ranges:validate\' can validate a grade once: the validator grade and feedback replace the teacher ones, which are kept in the validation history.';
$string['enableweighting'] = 'Enable criteria weighting';
$string['enableweighting_help'] = 'If enabled, every criterion has a weight from 1 to 100 and the final grade is the weighted average of the criteria. When all criteria have the same weight and maximum score the grade is the same as without weighting.';
$string['eventgradepublicationblocked'] = 'Ranged rubric grade publication blocked';
$string['eventgradevalidated'] = 'Ranged rubric grade validated';
$string['eventgradevalidationupdated'] = 'Ranged rubric validated grade corrected';
$string['gradeinput'] = 'Grade for criterion {$a}';
$string['noworkflowwarning'] = 'Academic validation is enabled but this activity does not use the marking workflow, so grades reach the students as soon as they are saved. Enable "Use marking workflow" in the assignment settings to keep them hidden until the validator publishes them.';
$string['numericnoremarks'] = 'Numeric grading is enabled but remarks are not allowed in this rubric, so the feedback of the level will not be applied automatically. Tick "Allow grader to add text remarks for each criterion" to enable it.';
$string['publicationblocked'] = 'The grade of {$a} has not been validated yet, so it cannot be released. It has been set back to "Ready for release".';
$string['privacy:metadata:grade'] = 'The numeric grade given for the criterion.';
$string['privacy:metadata:usermodified'] = 'The user who last modified the record.';
$string['privacy:metadata:validation:itemid'] = 'An identifier of the graded item in the activity.';
$string['privacy:metadata:validation:teachergrade'] = 'The grade given by the teacher before the validation.';
$string['privacy:metadata:validation:teacherid'] = 'The teacher who gave the original grade.';
$string['privacy:metadata:validation:teacherremark'] = 'The feedback given by the teacher before the validation.';
$string['privacy:metadata:validation:timevalidated'] = 'When the grade was validated.';
$string['privacy:metadata:validation:validatedgrade'] = 'The grade given by the validator.';
$string['privacy:metadata:validation:validatedremark'] = 'The feedback given by the validator.';
$string['privacy:metadata:validation:validatorid'] = 'The user who validated the grade.';
$string['privacy:metadata:validationhistory'] = 'Stores the original teacher grade and feedback of each criterion when a grade is validated.';
$string['privacy:metadata:weights'] = 'Stores the weight of each criterion of the rubric.';
$string['privacy:role:teacher'] = 'Teacher';
$string['privacy:role:validator'] = 'Validator';
$string['privacy:validation'] = 'Validation';
$string['privacy:validations'] = 'Validations';
$string['rubric_ranges:validate'] = 'Validate ranged rubric grades';
$string['settingforced'] = 'This setting is defined in config.php and cannot be changed here.';
$string['settingspage'] = 'Ranged rubric settings';
$string['settingssaved'] = 'Changes saved';
$string['validate'] = 'Validate';
$string['validatedby'] = 'Grade validated by {$a->validator} on {$a->date}. It cannot be changed.';
$string['validatededitable'] = 'Grade validated by {$a->validator} on {$a->date}. It is pending publication: you can still correct it until it is released.';
$string['validatedpending'] = 'Grade validated by {$a->validator} on {$a->date}. It is pending publication by the validator and cannot be changed.';
$string['validatedpublished'] = 'Grade validated by {$a->validator} on {$a->date} and released. It cannot be changed.';
$string['validationnojs'] = 'JavaScript is required to validate the grade.';
$string['validationnotgraded'] = 'The teacher has not graded yet, so there is nothing to validate.';
$string['validationoriginal'] = 'Original grade: {$a->grade} · {$a->level} · {$a->teacher}';
$string['validationoriginalremark'] = 'Original feedback: {$a}';
$string['validationpending'] = 'This grade is pending validation. Review it and click "Validate" to change the grade and feedback. Saving without validating keeps the teacher grade.';
$string['weight'] = 'Weight';
$string['weightnoselection'] = 'No weight selected (weighs 1)';
$string['weightpercent'] = '{$a} %';
$string['weightsearch'] = 'Search weight';
$string['weightsummary'] = 'Weight {$a->weight} · {$a->percent} %';
