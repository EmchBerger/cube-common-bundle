<?php

namespace Tests\CubeTools\CubeCommonBundle\UserSettings;

use CubeTools\CubeCommonBundle\UserSettings\ValueEvent;
use PHPUnit\Framework\TestCase;
use Symfony\Component\EventDispatcher\EventDispatcher;
use Symfony\Component\ErrorHandler\DebugClassLoader;

class ValueEventTest extends TestCase
{
    /**
     * @runInSeparateProcess
     * @preserveGlobalState disabled
     */
    public function testLoadingDoesNotEmitDeprecatedParentClassNotice()
    {
        $deprecations = array();
        set_error_handler(function ($severity, $message) use (&$deprecations) {
            if (E_USER_DEPRECATED === $severity && false !== strpos($message, ValueEvent::class)) {
                $deprecations[] = $message;

                return true;
            }

            return false;
        }, E_USER_DEPRECATED);

        try {
            DebugClassLoader::enable();
            new ValueEvent('type', 'settingId');
        } finally {
            restore_error_handler();
        }

        $this->assertSame(array(), $deprecations);
    }

    public function testEventDataAndPropagationThroughDispatcher()
    {
        $eventName = 'cube_common.userSettingNotFound';
        $dispatcher = new EventDispatcher();
        $firstListenerCalled = false;
        $secondListenerCalled = false;
        $event = new ValueEvent('type', 'settingId', 'initial');

        $dispatcher->addListener($eventName, function (ValueEvent $event) use (&$firstListenerCalled) {
            $firstListenerCalled = true;
            $event->setValue('listener value');
            $event->stopPropagation();
        });
        $dispatcher->addListener($eventName, function () use (&$secondListenerCalled) {
            $secondListenerCalled = true;
        });

        set_error_handler(function ($severity, $message) {
            if (E_USER_DEPRECATED === $severity && false !== strpos($message, 'dispatch() method with the event name as the first argument')) {
                return true;
            }

            return false;
        }, E_USER_DEPRECATED);

        try {
            $dispatchedEvent = $dispatcher->dispatch($eventName, $event);
        } finally {
            restore_error_handler();
        }

        $this->assertSame('type', $event->getType());
        $this->assertSame('settingId', $event->getSettingId());
        $this->assertSame('listener value', $event->getValue());
        $this->assertTrue($event->isPropagationStopped());
        $this->assertTrue($firstListenerCalled);
        $this->assertFalse($secondListenerCalled);
        $this->assertSame($event, $dispatchedEvent);
    }
}