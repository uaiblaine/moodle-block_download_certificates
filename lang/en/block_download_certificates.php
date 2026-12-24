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
 * English language strings for block_download_certificates plugin.
 *
 * @package   block_download_certificates
 * @copyright 2015 Manieer Chhettri
 * @copyright 2025 E-learning Touch <contact@elearningtouch.com>
 * @copyright 2026 Anderson Blaine
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['accessdenied'] = 'Access denied.';
$string['all_groups'] = 'All groups';
$string['async_can_close'] = 'You can close this window and continue browsing. The archive will keep generating and will be ready when you return to this page.';
$string['async_download'] = 'Download';
$string['async_expired'] = 'This download has expired. Request it again.';
$string['async_generating'] = 'Generating ZIP archive';
$string['async_handed_over'] = 'Your ZIP archive was sent to your browser.';
$string['async_polling_stopped'] = 'The progress of this download can no longer be followed here; the archive keeps being prepared. Reload the page later to check on it.';
$string['async_preparing'] = 'Preparing your download...';
$string['async_processing'] = 'Processing certificates...';
$string['async_ready'] = 'Your ZIP is ready! Download will start automatically.';
$string['async_zip_ready'] = 'A certificate ZIP archive is ready for download.';
$string['async_zip_ready_label_all'] = 'Your ZIP archive of all certificates is ready for download.';
$string['async_zip_ready_label_cohort'] = 'Your ZIP archive of cohort certificates is ready for download.';
$string['async_zip_ready_label_course'] = 'Your ZIP archive of course certificates is ready for download.';
$string['async_zip_ready_label_range'] = 'Your ZIP archive of certificates (date range) is ready for download.';
$string['async_zip_ready_label_user'] = 'Your ZIP archive of user certificates is ready for download.';
$string['cachedef_managersummary'] = 'Numbers of the managers\' certificate summary';
$string['cannotcreatezipfile'] = 'Cannot create ZIP file.';
$string['certificate_list'] = 'Certificates';
$string['certificate_management'] = 'Certificate Management';
$string['certificate_summary'] = 'Certificate Summary';
$string['certificatenotfound'] = 'Certificate not found.';
$string['certificates'] = 'certificates';
$string['choose_cohort'] = 'Choose a cohort...';
$string['choose_course'] = '-- Choose a course --';
$string['choose_group'] = 'Choose a group';
$string['choose_user'] = 'Choose a user...';
$string['clear_search'] = 'Clear search';
$string['cohort_download_help'] = 'Select a cohort to download all certificates for its members.';
$string['cohortnotselected'] = 'No cohort selected.';
$string['confirm_download_all'] = 'Are you sure you want to download all certificates? This may take some time.';
$string['course_certificate_summary'] = 'Certificates of this course';
$string['course_download_help'] = 'Select a course to download all certificates issued for that course.';
$string['coursenotselected'] = 'Please select a course.';
$string['courses'] = 'Courses';
$string['date_created'] = 'Date Created';
$string['date_range_help'] = 'Select a date range to download all certificates issued within that period.';
$string['download_all_certificates'] = 'Download All Certificates';
$string['download_all_quick'] = 'Download All';
$string['download_certificate'] = 'Download Certificate';
$string['download_certificate_of'] = 'Download {$a->certificate} of {$a->user}';
$string['download_certificates:addinstance'] = 'Add a new download certificate block';
$string['download_certificates:downloadcourse'] = 'Download the certificates of course participants';
$string['download_certificates:manage'] = 'Manage download certificate';
$string['download_certificates:myaddinstance'] = 'Add a new download certificate block to Dashboard';
$string['download_cohort_certificates'] = 'Download Cohort Certificates';
$string['download_course_certificates'] = 'Download Course Certificates';
$string['download_my_certificates'] = 'Download My Certificates';
$string['download_named'] = 'Download {$a}';
$string['download_range'] = 'Download Range';
$string['download_user_certificates'] = 'Download Certificates';
$string['end_date'] = 'End Date';
$string['error_loading_block'] = 'Error loading certificate data';
$string['event_zip_requested'] = 'Certificate ZIP download requested';
$string['filenotfound'] = 'File not found.';
$string['invalidaction'] = 'Invalid action.';
$string['invalidaterange'] = 'Invalid date range selected. Please ensure the start date is before the end date.';
$string['invalidparameters'] = 'Invalid parameters.';
$string['invalidtype'] = 'Invalid download type.';
$string['loginas_nobackground'] = 'Background downloads are not available while you are logged in as another user inside a course.';
$string['manage_certificates'] = 'Manage Certificates';
$string['more_certificates'] = 'And {$a} more';
$string['my_certificates'] = 'My Certificates';
$string['my_certificates_count'] = 'My certificates';
$string['my_course_certificates_count'] = 'My certificates in this course';
$string['no_certificates_course'] = 'You don\'t have any certificates in this course yet.';
$string['no_certificates_description'] = 'There are no certificates available for download at this time.';
$string['no_certificates_found'] = 'No certificates found';
$string['no_certificates_profile'] = 'This user has no certificates yet.';
$string['no_certificates_user'] = 'You don\'t have any certificates yet.';
$string['no_search_results'] = 'No certificates found matching your search.';
$string['nocertificates'] = 'No certificates found to download.';
$string['nopdf'] = 'This certificate has no PDF file.';
$string['pluginname'] = 'Download Certificate';
$string['privacy:metadata:block_download_certificates_tasks'] = 'Records of the certificate ZIP downloads that a user requested.';
$string['privacy:metadata:block_download_certificates_tasks:error'] = 'The error message recorded when the download failed.';
$string['privacy:metadata:block_download_certificates_tasks:filepath'] = 'A column of upstream releases, the location of a generated ZIP archive on the server; this plugin leaves it empty and the upgrade clears it.';
$string['privacy:metadata:block_download_certificates_tasks:params'] = 'The filter chosen for the download, such as the course, user, cohort or date range.';
$string['privacy:metadata:block_download_certificates_tasks:status'] = 'The state of the download request.';
$string['privacy:metadata:block_download_certificates_tasks:timecreated'] = 'The time the download was requested.';
$string['privacy:metadata:block_download_certificates_tasks:timemodified'] = 'The time the download request was last updated.';
$string['privacy:metadata:block_download_certificates_tasks:type'] = 'The kind of download requested (all, course, user, cohort or date range).';
$string['privacy:metadata:block_download_certificates_tasks:userid'] = 'The ID of the user who requested the download.';
$string['privacy:path:requestsabout'] = 'Requests for your certificates made by somebody else';
$string['privacy:path:tasks'] = 'Certificate download requests';
$string['profile_certificates_count'] = 'Certificates of this user';
$string['recent_7days'] = 'Last 7 days';
$string['requestfailed'] = 'The request could not be completed. Please try again later.';
$string['result_count'] = '{$a->first}-{$a->last} of {$a->total} certificates';
$string['rows_per_page'] = 'Certificates per page';
$string['search_certificates'] = 'Search certificates';
$string['sourceunavailable'] = 'The certificate plugin {$a} is not available.';
$string['start_date'] = 'Start Date';
$string['tab_cohort'] = 'By cohort';
$string['tab_course'] = 'By course';
$string['tab_date_range'] = 'By date range';
$string['tab_user'] = 'By user';
$string['task_cleanup_expired'] = 'Clean up expired certificate download tasks';
$string['task_generate_zip'] = 'Generate certificate ZIP archive';
$string['taskerror_erased'] = 'The personal data of the owner of these certificates was erased, so the download was removed.';
$string['taskerror_inactiveuser'] = 'The account that requested this download is deleted or suspended.';
$string['taskerror_noaccess'] = 'The certificates of this download are no longer available to the account that requested it.';
$string['taskerror_timeout'] = 'The download took too long to prepare and was stopped.';
$string['taskerror_unexpected'] = 'The download could not be prepared because of an unexpected error.';
$string['tasknotfound'] = 'Download task not found.';
$string['tasknotready'] = 'Download task is not ready yet.';
$string['taskrefsunreadable'] = 'The list of certificates for this download could not be read.';
$string['teacher_certificates'] = 'Certificates from your students';
$string['teacher_no_certificates'] = 'No certificates found within your scope.';
$string['teacher_panel'] = 'Teacher Panel';
$string['template'] = 'Certificate template';
$string['toomanyforsync'] = 'This selection has {$a->count} certificates, more than the {$a->limit} that can be downloaded at once. Use the background download instead.';
$string['toomanytasks'] = 'You already have {$a} background downloads being prepared or waiting for you. Download them, or wait until they expire, before you ask for another.';
$string['total'] = 'Total';
$string['total_certificates'] = 'Total certificates';
$string['type'] = 'Type';
$string['unknown'] = 'Unknown';
$string['user_download_help'] = 'Select a user to download all their certificates as a ZIP file.';
$string['zip_error_line'] = '{$a->type} certificate {$a->issueid}: {$a->reason}';
$string['zip_error_outofscope'] = 'no longer available to the account that requested the download';
$string['zip_error_unexpected'] = 'unexpected error while adding the certificate';
