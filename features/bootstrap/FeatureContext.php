<?php

use Behat\MinkExtension\Context\MinkContext;
use Behat\Step\Given;

/**
 * Defines application features from the specific context.
 */
class FeatureContext extends MinkContext
{
    #[Given('I see :arg1 in the :arg2 element')]
    public function iSeeInTheElement($arg1, $arg2): void
    {
        $this->getSession()->getDriver()->start();
        try {
            $this->assertElementContainsText($arg2, $arg1);
        } finally {
            $this->getSession()->getDriver()->stop();
        }
    }
}
