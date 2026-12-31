<?php
declare(strict_types=1);
require_once __DIR__ . '/ComposerDependencies.php';
\Ksfraser\FrontAccounting\HRM\PayGrades\Utils\ComposerDependencies::ensure(__DIR__);
$autoload_path = dirname(__FILE__) . '/vendor/autoload.php';
if (file_exists($autoload_path)) { require_once $autoload_path; }
require_once __DIR__ . '/includes/common.inc';
require_once __DIR__ . '/includes/events.inc';
use ksfraser\RelatedTo\DTO\RelatedRecordDto;
if (!defined('SS_KSF_HRM')) {
    define('SS_KSF_HRM', 117 << 8);
}
if (!defined('SA_KSF_HRM_PAYGRADE_VIEW')) {
    define('SA_KSF_HRM_PAYGRADE_VIEW', SS_KSF_HRM | 23);
    define('SA_KSF_HRM_PAYGRADE_MANAGE', SS_KSF_HRM | 24);
}
/**
 * @BABOK Related: BR-PG-001
 */
class hooks_ksf_FA_HRM_PayGrades extends hooks {
    const RESPONDERS = array('RELATED_TO_FIELDS', 'PAYGRADE_RESOLVE', 'PAYGRADE_FIELDS');
    var $module_name = 'ksf_FA_HRM_PayGrades';
    var $version = '1.0.0';
    /**
     * @BABOK Related: BR-PG-001
     */
    function install_tabs($app) { }
    /**
     * @BABOK Related: BR-PG-001
     */
    function install_options($app) { }
    /**
     * @BABOK Related: BR-PG-001
     */
    function install_access() {
        $security_sections[SS_KSF_HRM] = _("Pay Grade Management");
        $security_areas['SA_KSF_HRM_PAYGRADE_VIEW'] = array(SA_KSF_HRM_PAYGRADE_VIEW, _("View pay grades"));
        $security_areas['SA_KSF_HRM_PAYGRADE_MANAGE'] = array(SA_KSF_HRM_PAYGRADE_MANAGE, _("Manage pay grades"));
        return array($security_areas, $security_sections);
    }
    /**
     * @BABOK Related: BR-PG-001
     */
    function activate_extension($company, $check_only = true) {
        if ($check_only) { return true; }
        \Ksfraser\FrontAccounting\HRM\PayGrades\Utils\ComposerDependencies::ensure(__DIR__);
        $this->update_databases($company, array('0_hrm_pay_grades.sql' => array('hrm_pay_grades')), false);
        return true;
    }
    private function ensure_composer_dependencies() {
        \Ksfraser\FrontAccounting\HRM\PayGrades\Utils\ComposerDependencies::ensure(__DIR__);
    }
    /**
     * @BABOK Related: BR-PG-001
     */
    public function getModuleConstants(&$data, $opts = null) {
        $data['constants'] = array('SS_KSF_HRM' => SS_KSF_HRM, 'SA_KSF_HRM_PAYGRADE_VIEW' => SA_KSF_HRM_PAYGRADE_VIEW, 'SA_KSF_HRM_PAYGRADE_MANAGE' => SA_KSF_HRM_PAYGRADE_MANAGE);
        return true;
    }
    /**
     * @BABOK Related: BR-PG-001
     */
    public function getModuleCapabilities(&$data, $opts = null) {
        $data['capabilities'] = self::RESPONDERS;
        return true;
    }
    /**
     * @BABOK Related: BR-PG-001
     */
    public function hasCapability(&$data, $opts) {
        $capability = is_array($opts) && isset($opts['capability']) ? $opts['capability'] : null;
        if ($capability === null && isset($data['capability'])) { $capability = $data['capability']; }
        $data['has_capability'] = in_array($capability, self::RESPONDERS, true);
        return $data['has_capability'];
    }
    /**
     * @BABOK Related: BR-PG-001
     */
    public function respondToCapabilityRequest(&$data, $opts = null) {
        $request = is_array($opts) && isset($opts['request']) ? $opts['request'] : (isset($data['request']) ? $data['request'] : 'capabilities');
        $data['request'] = $request;
        $data['module'] = $this->module_name;
        if (strpos($request, 'has:') === 0) { return $this->hasCapability($data, array('capability' => substr($request, 4))); }
        switch ($request) {
            case 'capabilities': return $this->getModuleCapabilities($data, $opts);
            case 'constants': return $this->getModuleConstants($data, $opts);
            default: $data['error'] = 'Unknown request type: ' . $request; return null;
        }
    }
    /**
     * @BABOK Related: BR-PG-002
     */
    public function RELATED_TO_FIELDS(&$data, $opts = null) {
        if (!isset($data['module']) || !is_string($data['module'])) { $data['error'] = 'RELATED_TO_FIELDS requires data[module]'; return null; }
        if (!isset($data['type']) || !is_string($data['type'])) { $data['error'] = 'RELATED_TO_FIELDS requires data[type]'; return null; }
        if ($data['type'] !== 'pay_grade') { return null; }
        if (!isset($data['fields']) || !is_array($data['fields'])) { $data['fields'] = array(); }
        // Pay grade fields come from CodeMaster (code, name, description, usage_instructions)
        // plus salary band fields from this module
        $data['fields'] = array_merge($data['fields'], array(
            'code' => _('Grade Code'),
            'name' => _('Grade Name'),
            'description' => _('Description'),
            'usage_instructions' => _('Usage Instructions'),
            'minSalary' => _('Min Salary'),
            'maxSalary' => _('Max Salary'),
            'payFrequency' => _('Pay Frequency'),
        ));
        return null;
    }
    /**
     * @BABOK Related: BR-PG-001
     * @BABOK Related: BR-PG-002
     * @BABOK Related: BR-PG-003
     */
    public function PAYGRADE_RESOLVE(&$data, $opts = null) {
        if (!isset($data['grade_id']) || !is_numeric($data['grade_id'])) { $data['error'] = 'PAYGRADE_RESOLVE requires data[grade_id]'; return null; }
        if (!isset($data['dto']) || !$data['dto'] instanceof RelatedRecordDto) { $data['error'] = 'PAYGRADE_RESOLVE requires data[dto] as RelatedRecordDto'; return null; }
        // Resolve grade code through CodeMaster first
        $codePayload = array(
            'code_type' => 'hrm.pay_grade',
            'code_value' => (string) $data['grade_id'],
            'dto' => new RelatedRecordDto('code_master', '0', 'code_master', '0', null),
        );
        if (function_exists('hook_invoke_all')) {
            hook_invoke_all('ksf_FA_CodeMaster', 'CODEMASTER_RESOLVE', $codePayload);
        }
        $codeResult = $codePayload['result'] ?? null;
        $service = new \Ksfraser\FrontAccounting\HRM\PayGrades\Service\PayGradeService();
        $data['result'] = $service->resolveByGradeCode($data['grade_id'], $codeResult, $data['dto']);
        return null;
    }
    /**
     * @BABOK Related: BR-PG-002
     */
    public function PAYGRADE_FIELDS(&$data, $opts = null) {
        $data['fields'] = array(
            'code' => _('Grade Code'),
            'name' => _('Grade Name'),
            'description' => _('Description'),
            'usage_instructions' => _('Usage Instructions'),
            'minSalary' => _('Min Salary'),
            'maxSalary' => _('Max Salary'),
            'payFrequency' => _('Pay Frequency'),
        );
        return null;
    }
}

/**
 * hrm_register_tabs - allows other modules to register their tabs with CRM.
 *
 * @param array &$data Modified by reference; 'tabs' array is appended to.
 */
function hrm_register_tabs(&$data)
{
    if (!isset($data['tabs']) || !is_array($data['tabs'])) {
        $data['tabs'] = [];
    }
    // Pay Grades module registers its tab here
    // This is a placeholder - actual tab registration happens via CrmAppShell
}
