<?php

namespace Tests\CubeTools\CubeCommonBundle\DevelopmentSupport;

use PHPUnit\Framework\TestCase;
use Twig\Environment;
use Twig\Extension\CoreExtension;
use Twig\Loader\ArrayLoader;
use Twig\Loader\FilesystemLoader;
use Twig\TwigFunction;

class BugLinkTemplateTest extends TestCase
{
    public function testTemplateRendersLikeThePreviousSpacelessBehaviorWithoutDeprecation()
    {
        $templatePath = __DIR__.'/../../src/Resources/views/DevelopmentSupport/bugLink.inc.html.twig';
        $templateSource = file_get_contents($templatePath);
        $context = array();
        $deprecations = array();

        set_error_handler(function ($severity, $message) use (&$deprecations) {
            if (E_USER_DEPRECATED === $severity) {
                $deprecations[] = $message;

                return true;
            }

            return false;
        }, E_USER_DEPRECATED);

        try {
            $loader = new FilesystemLoader(__DIR__.'/../../src/Resources/views');
            $rendered = $this->createEnvironment($loader)->render('DevelopmentSupport/bugLink.inc.html.twig', $context);

            $baselineLoader = new ArrayLoader(array(
                'baseline' => str_replace('{#- -#}', '', $templateSource),
            ));
            $baseline = $this->createEnvironment($baselineLoader)->render('baseline', $context);
            $baseline = CoreExtension::spaceless($baseline)."\n";
        } finally {
            restore_error_handler();
        }

        $this->assertSame($baseline, $rendered);
        $this->assertSame(array(), $deprecations);
        $this->assertStringContainsString('<a href="/report-bug"', $rendered);
        $this->assertStringContainsString('</a><script>', $rendered);
    }

    public function testTemplatePreservesCustomClassAndLinkText()
    {
        $loader = new FilesystemLoader(__DIR__.'/../../src/Resources/views');
        $rendered = $this->createEnvironment($loader)->render('DevelopmentSupport/bugLink.inc.html.twig', array(
            'report_bug_class' => 'custom-bug-link',
            'report_bug_text' => 'Open a bug report',
        ));

        $this->assertStringContainsString('class="custom-bug-link"', $rendered);
        $this->assertStringContainsString('>Open a bug report</a>', $rendered);
    }

    private function createEnvironment($loader)
    {
        $twig = new Environment($loader);
        $twig->addFunction(new TwigFunction('path', function ($route) {
            return '/report-bug';
        }));

        return $twig;
    }
}