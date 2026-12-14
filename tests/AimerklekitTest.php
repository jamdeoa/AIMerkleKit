<?php
/**
 * Tests for AIMerkleKit
 */

use PHPUnit\Framework\TestCase;
use Aimerklekit\Aimerklekit;

class AimerklekitTest extends TestCase {
    private Aimerklekit $instance;

    protected function setUp(): void {
        $this->instance = new Aimerklekit(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Aimerklekit::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
