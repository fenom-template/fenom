<?php

namespace Fenom;

/**
 * Public loader API must tolerate a missing template (getTag/getModifier default).
 */
class LoadersTest extends TestCase
{
    public function testGetTagWithoutTemplate()
    {
        $this->assertNull($this->fenom->getTag('unknown_tag'));
    }

    public function testGetModifierWithoutTemplate()
    {
        $this->assertNull($this->fenom->getModifier('unknown_modifier'));
    }
}
