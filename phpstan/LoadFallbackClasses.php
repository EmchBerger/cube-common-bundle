<?php

namespace CubeTools\CubeCommonBundle\PhpStanFallbacks {
    trait TestCaseAssertions
    {
        public static function assertArrayHasKey($key, $array, $msg = '') {}
        public static function assertArrayNotHasKey($key, $array, $msg = '') {}
        public static function assertCount($nr, $iter, $msg = '') {}
        public static function assertContains($el, $container, $msg = '') {}
        public static function assertEmpty($val, $msg = '') {}
        public static function assertEquals($val1, $val2, $msg = '') {}
        public static function assertFalse($val, $msg = '') {}
        public static function assertGreaterThan($val, $msg = '') {}
        public static function assertGreaterThanOrEqual($val, $msg = '') {}
        public static function assertInstanceOf($cls, $val, $msg = '') {}
        public static function assertInternalType($val, $msg = '') {}
        public static function assertNotContains($val, $msg = '') {}
        public static function assertNotEmpty($val, $msg = '') {}
        public static function assertNotEquals($val1, $val2, $msg = '') {}
        public static function assertNotSame($val1, $val2, $msg = '') {}
        public static function assertNull($val, $msg = '') {}
        public static function assertSame($val1, $val2, $msg = '') {}
        public static function assertRegExp($reg, $sgr, $msg = '') {}
        public static function assertTrue($val, $msg = '') {}
        public static function fail($msg = '') {}
        public function expectException($cls) {}
        public function expectExceptionCode($c) {}
        public function expectExceptionMessage($m) {}
        public function expectExceptionObject(\Exception $o) {}
    }

    abstract class PHPUnitTestCase
    {
        use TestCaseAssertions;

        public function any() {}
        public static function exactly() {}
        public function getCount() {}
        public function getDataSetAsString($includeData = true) {}
        public function getMockBuilder($className) {}
        public function getName($withDataSet = true) {}
        public static function markTestIncomplete($msg = '') {}
        public static function markTestSkipped($msg = '') {}
        public static function once() {}
        protected function setUp() {}
        public static function setUpBeforeClass() {}
        protected function runTest() {}
        protected function tearDown() {}
        public static function tearDownAfterClass() {}
    }

    class KernelTestCase extends PHPUnitTestCase
    {
        public static $kernel;

        public static function bootKernel() {}
    }

    class WebTestCase extends KernelTestCase
    {
        public static function createClient() {}
    }
}

namespace {
    spl_autoload_register(function ($class) {
        $fallbacks = array(
            'PHPUnit\\Framework\\TestCase' => 'CubeTools\\CubeCommonBundle\\PhpStanFallbacks\\PHPUnitTestCase',
            'Symfony\\Bundle\\FrameworkBundle\\Test\\KernelTestCase' => 'CubeTools\\CubeCommonBundle\\PhpStanFallbacks\\KernelTestCase',
            'Symfony\\Bundle\\FrameworkBundle\\Test\\WebTestCase' => 'CubeTools\\CubeCommonBundle\\PhpStanFallbacks\\WebTestCase',
        );

        if (isset($fallbacks[$class])) {
            class_alias($fallbacks[$class], $class);
        }
    });
}