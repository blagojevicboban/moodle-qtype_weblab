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
 * Admin settings for qtype_weblab (optional headless browser runner for server-verified dynamic checks).
 *
 * @package    qtype_weblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($ADMIN->fulltree) {
    $settings->add(new admin_setting_configtext(
        'qtype_weblab/runnerurl',
        new lang_string('runnerurl', 'qtype_weblab'),
        new lang_string('runnerurl_desc', 'qtype_weblab'),
        '',
        PARAM_URL
    ));
    $settings->add(new admin_setting_configpasswordunmask(
        'qtype_weblab/runnersecret',
        new lang_string('runnersecret', 'qtype_weblab'),
        new lang_string('runnersecret_desc', 'qtype_weblab'),
        ''
    ));
    $settings->add(new admin_setting_configtext(
        'qtype_weblab/runnertimeout',
        new lang_string('runnertimeout', 'qtype_weblab'),
        new lang_string('runnertimeout_desc', 'qtype_weblab'),
        '15',
        PARAM_INT
    ));
    $settings->add(new admin_setting_configcheckbox(
        'qtype_weblab/usecodelabkey',
        new lang_string('usecodelabkey', 'qtype_weblab'),
        new lang_string('usecodelabkey_desc', 'qtype_weblab'),
        0
    ));
}
