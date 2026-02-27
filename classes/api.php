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

namespace local_phpstan;

use stdClass;

/**
 * Class api
 *
 * @package    local_phpstan
 * @copyright  2026 Southampton Solent University {@link https://www.solent.ac.uk}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class api {
    private stdClass $thing;
    private ?entity $entity;
    /**
     * Undocumented function
     *
     * @param string $name
     * @param array<string> $properties
     * @return stdClass
     */
    public function create_instance(string $name, array $properties): stdClass {
        $this->thing = new stdClass();
        $this->thing->name = $name;
        $this->thing->properties = $properties;
        return $this->thing;
    }

    public function update_instance(stdClass $instance): void {
        global $DB;
        $DB->update_record('mytable', $instance);
    }

    /**
     * Gets some sql bits
     *
     * @return array<object, string[]>
     */
    public function get_search_user_fields() {
        global $CFG;
        $context = \core\context\system::instance();
        $extrasearchfields = [];
        if ($CFG->version < 2021050700) {
            // Moodle 3.9-3.10.
            $fields = get_all_user_name_fields(true, 'u');
            $extrasearchfields = [];
            if (!empty($CFG->showuseridentity) && has_capability('moodle/site:viewuseridentity', $context)) {
                $extrasearchfields = explode(',', $CFG->showuseridentity);
            }
        } else {
            // Moodle 3.11 and above.
            $fields = \core_user\fields::for_name()->get_sql('u', false, '', '', false)->selects;
            $extrasearchfields = \core_user\fields::get_identity_fields($context, false);
        }
        return [$fields, $extrasearchfields];
    }

    public function enrol_instance(int $courseid): void {
        global $DB;
        $instance = $DB->get_record('enrol', ['enrol' => 'self', 'courseid' => $courseid]);
        /** @var \enrol_self_plugin $enrol */
        $enrol = enrol_get_plugin('self');
        $enrol->can_self_enrol($instance);
        $enrol->get_welcome_email_contact(ENROL_SEND_EMAIL_FROM_COURSE_CONTACT, \context_course::instance($courseid));
    }

    public function create_entity(?entity $entity = null): ?entity {
        $this->entity = $entity;
        return $this->entity;
    }
} 