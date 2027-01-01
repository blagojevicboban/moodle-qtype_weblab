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
 * WebLab question renderer class.
 *
 * @package    qtype_weblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Renders the WebLab editors and the sandboxed preview in a quiz attempt and in the review, and the results of the
 * checks as feedback.
 *
 * @package    qtype_weblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_weblab_renderer extends qtype_renderer {
    /**
     * The question text, hidden inputs that hold the files and the measurements, and the WebLab widget.
     *
     * @param question_attempt $qa
     * @param question_display_options $options
     * @return string
     */
    public function formulation_and_controls(question_attempt $qa, question_display_options $options): string {
        if (class_exists('\\local_labtutor\\local\\question')) {
            \local_labtutor\local\question::mount($this->page, $qa, $options, 'weblab', ['lang' => 'HTML, CSS and JavaScript']);
        }
        $question = $qa->get_question();
        $start = $question->get_start_files();
        $containerid = 'qtype-weblab-' . $qa->get_outer_question_div_unique_id();
        $output = html_writer::tag('div', $question->format_questiontext($qa), ['class' => 'qtext']);
        $inputs = [];
        $names = qtype_weblab_question::FILES;
        if ($question->is_site()) {
            $names = [qtype_weblab_question::SITE_VAR];
            $start = [qtype_weblab_question::SITE_VAR => json_encode($start)];
        }
        foreach (array_merge($names, ['observations']) as $name) {
            $current = $qa->get_last_qt_var($name);
            $inputs[$name] = $containerid . '-' . $name;
            $output .= html_writer::empty_tag('input', [
                'type' => 'hidden',
                'name' => $qa->get_qt_field_name($name),
                'id' => $inputs[$name],
                'value' => $current ?? ($start[$name] ?? ''),
            ]);
        }
        $output .= html_writer::tag('div', '', ['id' => $containerid, 'class' => 'qtype-weblab-mount']);
        $criteria = $question->get_rubric();
        if ($criteria) {
            $output .= $this->render_from_template('qtype_weblab/rubric', \qtype_weblab\local\rubric::context($criteria));
        }
        $this->page->requires->js_call_amd('qtype_weblab/attempt', 'init', [[
            'containerId' => $containerid,
            'inputIds' => $inputs,
            'config' => $question->get_client_config(),
            'probes' => (object) $question->get_probes(),
            'readOnly' => !empty($options->readonly),
            'allowedLibs' => \filter_weblab\text_filter::allowed_libs(),
            'allowedHosts' => \filter_weblab\text_filter::allowed_hosts(),
        ]]);
        if ($qa->get_state() == question_state::$invalid) {
            $output .= html_writer::div(
                $question->get_validation_error($qa->get_last_qt_data()),
                'validationerror'
            );
        }
        return $output;
    }

    /**
     * The result of every check of the last graded response.
     *
     * @param question_attempt $qa
     * @return string
     */
    public function specific_feedback(question_attempt $qa): string {
        $question = $qa->get_question();
        if (!$question->get_assertions()) {
            return '';
        }
        $step = $qa->get_last_step_with_qt_var(qtype_weblab_question::SITE_VAR);
        if (!$question->is_site() || !$step->has_qt_var(qtype_weblab_question::SITE_VAR)) {
            $step = $qa->get_last_step_with_qt_var('html');
            if (!$step->has_qt_var('html') && !$step->has_qt_var('css')) {
                return '';
            }
        }
        $context = \qtype_weblab\local\feedback::context(
            $question->get_assertions(),
            $question->evaluate($step->get_qt_data()),
            $question->grades_browser_checks()
        );
        return $context ? $this->render_from_template('qtype_weblab/feedback', $context) : '';
    }

    /**
     * The rubric of the question as tick boxes next to the mark field of the teacher: ticking fills in the mark.
     *
     * @param question_attempt $qa
     * @param question_display_options $options
     * @return string
     */
    public function manual_comment(question_attempt $qa, question_display_options $options): string {
        $criteria = $qa->get_question()->get_rubric();
        if (!$criteria || $options->manualcomment != \question_display_options::EDITABLE) {
            return '';
        }
        $id = 'qtype-weblab-rubric-' . $qa->get_outer_question_div_unique_id();
        $context = \qtype_weblab\local\rubric::context($criteria) + [
            'id' => $id,
            'maxmark' => format_float($qa->get_max_mark(), -1),
            'maxmarkvalue' => $qa->get_max_mark(),
        ];
        $this->page->requires->js_call_amd('qtype_weblab/rubric', 'init', [[
            'containerId' => $id,
            'markName' => $qa->get_behaviour_field_name('mark'),
            'maxMark' => (float) $qa->get_max_mark(),
        ]]);
        return $this->render_from_template('qtype_weblab/rubric_grader', $context);
    }

    /**
     * A sentence that describes a check, for checks without a teacher message.
     *
     * @param array $a the check
     * @return string
     */
    public static function describe(array $a): string {
        return \qtype_weblab\local\feedback::describe($a);
    }
}
