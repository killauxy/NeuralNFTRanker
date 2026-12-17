<?php
/**
 * Tests for NeuralNFTRanker
 */

use PHPUnit\Framework\TestCase;
use Neuralnftranker\Neuralnftranker;

class NeuralnftrankerTest extends TestCase {
    private Neuralnftranker $instance;

    protected function setUp(): void {
        $this->instance = new Neuralnftranker(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Neuralnftranker::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
