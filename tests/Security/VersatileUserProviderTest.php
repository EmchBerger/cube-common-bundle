<?php

namespace Tests\CubeTools\CubeCommonBundle\Security;

use CubeTools\CubeCommonBundle\Security\VersatileUserProvider;
use FOS\UserBundle\Model\UserInterface;
use FOS\UserBundle\Model\UserManagerInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Security\Core\Exception\UsernameNotFoundException;

class VersatileUserProviderTest extends TestCase
{
    public function testLoadUserByUsernamePrefersUsernameLookup()
    {
        $user = $this->createMock(UserInterface::class);
        $userManager = $this->createMock(UserManagerInterface::class);
        $userManager->expects($this->once())
            ->method('findUserByUsername')
            ->with('alice')
            ->willReturn($user);
        $userManager->expects($this->never())
            ->method('findUserByEmail');

        $provider = new VersatileUserProvider($userManager);

        $this->assertSame($user, $provider->loadUserByUsername('alice'));
    }

    public function testLoadUserByUsernameFallsBackToEmailLookup()
    {
        $user = $this->createMock(UserInterface::class);
        $userManager = $this->createMock(UserManagerInterface::class);
        $userManager->expects($this->once())
            ->method('findUserByUsername')
            ->with('alice@example.com')
            ->willReturn(null);
        $userManager->expects($this->once())
            ->method('findUserByEmail')
            ->with('alice@example.com')
            ->willReturn($user);

        $provider = new VersatileUserProvider($userManager);

        $this->assertSame($user, $provider->loadUserByUsername('alice@example.com'));
    }

    public function testLoadUserByUsernameThrowsWhenNoUserIsFound()
    {
        $userManager = $this->createMock(UserManagerInterface::class);
        $userManager->expects($this->once())
            ->method('findUserByUsername')
            ->with('missing@example.com')
            ->willReturn(null);
        $userManager->expects($this->once())
            ->method('findUserByEmail')
            ->with('missing@example.com')
            ->willReturn(null);

        $provider = new VersatileUserProvider($userManager);

        $this->expectException(UsernameNotFoundException::class);
        $provider->loadUserByUsername('missing@example.com');
    }
}