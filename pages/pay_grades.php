<?php
declare(strict_types=1);
use Ksfraser\FrontAccounting\HRM\PayGrades\Service\PayGradeService;
$path_to_root = '../../..';
include_once($path_to_root . '/includes/session.inc');
add_access_extensions();
$autoload = __DIR__ . '/../vendor/autoload.php';
if (!file_exists($autoload)) { display_error(_('Pay Grades module dependencies are not installed')); exit; }
require_once $autoload;
$service = new PayGradeService();
$action = isset($_GET['action']) ? (string) $_GET['action'] : 'list';
if ($action === 'list') {
    page(_('Pay Grades'));
    $grades = $service->listAll();
    echo '<p>' . _('Pay Grades') . '</p>';
    echo '<table class="selection">';
    echo '<thead><tr>' . '<th>' . _('Grade Code') . '</th>' . '<th>' . _('Grade Name') . '</th>' . '<th>' . _('Min Salary') . '</th>' . '<th>' . _('Max Salary') . '</th>' . '<th>' . _('Pay Frequency') . '</th>' . '<th>' . _('Actions') . '</th>' . '</tr></thead><tbody>';
    foreach ($grades as $g) {
        echo '<tr>' . '<td>' . htmlspecialchars($g['fields']['gradeCode'], ENT_QUOTES, 'UTF-8') . '</td>' . '<td>' . htmlspecialchars($g['fields']['gradeName'], ENT_QUOTES, 'UTF-8') . '</td>' . '<td>' . htmlspecialchars($g['fields']['minSalary'], ENT_QUOTES, 'UTF-8') . '</td>' . '<td>' . htmlspecialchars($g['fields']['maxSalary'], ENT_QUOTES, 'UTF-8') . '</td>' . '<td>' . htmlspecialchars($g['fields']['payFrequency'], ENT_QUOTES, 'UTF-8') . '</td>' . '<td><a href="' . htmlspecialchars($g['url'], ENT_QUOTES, 'UTF-8') . '" target="_blank">' . _('Edit') . '</a></td>' . '</tr>';
    }
    echo '</tbody></table>';
    end_page();
    exit;
}
display_error(_('Unknown action'));
exit;
