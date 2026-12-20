<?php
/**
 * Tests for acornmint
 */

use PHPUnit\Framework\TestCase;
use Acornmint\Acornmint;

class AcornmintTest extends TestCase {
    private Acornmint $instance;

    protected function setUp(): void {
        $this->instance = new Acornmint(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Acornmint::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
