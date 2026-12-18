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
 * Behat steps for accessibility review reports.
 *
 * @package    local_accessibilityreview
 * @copyright  2026 TAG Digital Solutions Ltd <https://tandreig.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use Behat\Mink\Exception\ExpectationException;

/**
 * Steps for synthetic licence and report navigation.
 */
class behat_local_accessibilityreview extends behat_base {
    /**
     * Set a synthetic licence only in the isolated Behat test database.
     *
     * @Given /^a synthetic accessibility review licence exists$/
     */
    public function synthetic_licence(): void {
        global $CFG;
        set_config('license_token', json_encode([
            'key' => 'BEHAT-TEST',
            'domain' => strtolower((string) parse_url($CFG->wwwroot, PHP_URL_HOST)),
            'plan' => 'perpetual',
        ]), 'local_accessibilityreview');
    }

    /**
     * Visit the report for a course.
     *
     * @When /^I visit the accessibility review for "([^"]*)"$/
     * @param string $shortname Course short name.
     */
    public function visit_course_report(string $shortname): void {
        global $DB, $CFG;
        $id = $DB->get_field('course', 'id', ['shortname' => $shortname], MUST_EXIST);
        $this->getSession()->visit($CFG->wwwroot . '/local/accessibilityreview/index.php?id=' . $id);
    }

    /**
     * Visit the site report.
     *
     * @When /^I visit the accessibility review site report$/
     */
    public function visit_site_report(): void {
        global $CFG;
        $this->getSession()->visit($CFG->wwwroot . '/local/accessibilityreview/site.php');
    }

    /**
     * Check a permission error and leave the error page in the same step.
     *
     * @Then /^visiting the accessibility review for "([^"]*)" reports a permission error$/
     * @param string $shortname Course short name.
     */
    public function course_report_permission_error(string $shortname): void {
        global $CFG;
        $this->visit_course_report($shortname);
        $page = $this->getSession()->getPage();
        $message = get_string('nopermissions', 'error', get_string('accessibilityreview:view', 'local_accessibilityreview'));
        if (!$page->find('css', '[data-rel="fatalerror"]') || strpos($page->getText(), $message) === false) {
            throw new ExpectationException('Expected permission error was not displayed', $this->getSession());
        }
        $this->getSession()->visit($CFG->wwwroot . '/');
    }
}
