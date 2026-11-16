<?php

declare(strict_types=1);

namespace Ksfraser\FrontAccounting\HRM\PayGrades\App;

use ksfraser\FrontAccounting\Common\App\AbstractAppShell;
use ksfraser\FrontAccounting\Common\Menu\FAModuleMenu;
use Ksfraser\FrontAccounting\HRM\PayGrades\Controller\PayGradeTabController;

class PayGradesAppShell extends AbstractAppShell
{
    public function __construct()
    {
        parent::__construct('pay_grade', 'index.php', 'view', 'pay_grades');

        $this->add_module(_("Pay Grade"));

        $menu = new FAModuleMenu(
            'modules/ksf_FA_HRM_PayGrades/index.php',
            'view',
            ''
        );

        $menu->addItem('pay_grades', _("Pay Grades"), MENU_INQUIRY)
             ->registerWithApp($this, 'SA_PAYGRADE_VIEW');

        $this->add_extensions();
    }
}
