<?php

namespace Tests\CubeTools\CubeCommonBundle\DataHandling\Logs\DataDogAudit;

use CubeTools\CubeCommonBundle\DataHandling\Logs\DataDogAudit\AuditCustomFields;
use PHPUnit\Framework\TestCase;

class AuditCustomFieldsTest extends TestCase
{
    public function testSetCustomFieldLabelPrefix()
    {
        $cfSrv = $this->getMockBuilder(AuditCustomFields::class)->disableOriginalConstructor()->setMethods(null)->getMock();

        $cfSrv->setCustomFieldLabelPrefix('');
        $cfSrv->setCustomFieldLabelPrefix('1 jie ä');
        $cfSrv->setCustomFieldLabelPrefix(7);

        $warning = null;
        set_error_handler(function ($severity, $message) use (&$warning) {
            $warning = array($severity, $message);

            return true;
        }, E_WARNING);
        try {
            $cfSrv->setCustomFieldLabelPrefix(array());
        } finally {
            restore_error_handler();
        }

        $this->assertSame(array(E_WARNING, 'Array to string conversion'), $warning);
    }
}
