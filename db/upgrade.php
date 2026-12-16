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
 * Upgrade steps for local_oc_calendarcleanup.
 *
 * @package     local_oc_calendarcleanup
 * @copyright   2025 oncampus GmbH <support@oncampus.de>
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Run the upgrade steps from the given version.
 *
 * @param int $oldversion Version installed before the upgrade
 * @return bool
 */
function xmldb_local_oc_calendarcleanup_upgrade($oldversion): bool {
    if ($oldversion < 2026110201) {
        // The retention period used to be stored in days and is now a duration in seconds.
        $retentiondays = get_config('local_oc_calendarcleanup', 'retention_days');
        if ($retentiondays !== false && is_numeric($retentiondays)) {
            set_config('retention_days', (int) $retentiondays * DAYSECS, 'local_oc_calendarcleanup');
        }

        upgrade_plugin_savepoint(true, 2026110201, 'local', 'oc_calendarcleanup');
    }

    return true;
}
