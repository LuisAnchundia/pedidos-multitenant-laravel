<?php

namespace Tests\Unit;

use App\Enums\OrderStatus;
use PHPUnit\Framework\TestCase;

class OrderStatusTest extends TestCase
{
    public function test_valid_transitions_follow_order_state_machine(): void
    {
        $this->assertTrue(OrderStatus::PENDIENTE->canTransitionTo(OrderStatus::PAGADO));
        $this->assertTrue(OrderStatus::PENDIENTE->canTransitionTo(OrderStatus::CANCELADO));
        $this->assertTrue(OrderStatus::PAGADO->canTransitionTo(OrderStatus::PROCESANDO));
        $this->assertTrue(OrderStatus::PAGADO->canTransitionTo(OrderStatus::CANCELADO));
        $this->assertTrue(OrderStatus::PROCESANDO->canTransitionTo(OrderStatus::ENVIADO));
        $this->assertTrue(OrderStatus::PROCESANDO->canTransitionTo(OrderStatus::CANCELADO));
    }

    public function test_invalid_or_terminal_transitions_are_rejected(): void
    {
        $this->assertFalse(OrderStatus::PENDIENTE->canTransitionTo(OrderStatus::PROCESANDO));
        $this->assertFalse(OrderStatus::PENDIENTE->canTransitionTo(OrderStatus::ENVIADO));
        $this->assertFalse(OrderStatus::PAGADO->canTransitionTo(OrderStatus::PENDIENTE));
        $this->assertFalse(OrderStatus::ENVIADO->canTransitionTo(OrderStatus::CANCELADO));
        $this->assertFalse(OrderStatus::CANCELADO->canTransitionTo(OrderStatus::PAGADO));
        $this->assertTrue(OrderStatus::ENVIADO->isTerminal());
        $this->assertTrue(OrderStatus::CANCELADO->isTerminal());
    }
}
