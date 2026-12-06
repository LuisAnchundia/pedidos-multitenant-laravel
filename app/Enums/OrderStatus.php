<?php

namespace App\Enums;

enum OrderStatus: string
{
    case PENDIENTE = 'pendiente';
    case PAGADO = 'pagado';
    case PROCESANDO = 'procesando';
    case ENVIADO = 'enviado';
    case CANCELADO = 'cancelado';

    /**
     * Transiciones permitidas según la máquina de estados del pedido.
     *
     * @return list<self>
     */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::PENDIENTE => [self::PAGADO, self::CANCELADO],
            self::PAGADO => [self::PROCESANDO, self::CANCELADO],
            self::PROCESANDO => [self::ENVIADO, self::CANCELADO],
            self::ENVIADO => [],
            self::CANCELADO => [],
        };
    }

    public function canTransitionTo(self $next): bool
    {
        return in_array($next, $this->allowedTransitions(), true);
    }

    public function isTerminal(): bool
    {
        return $this === self::ENVIADO || $this === self::CANCELADO;
    }

    public function label(): string
    {
        return match ($this) {
            self::PENDIENTE => 'Pendiente',
            self::PAGADO => 'Pagado',
            self::PROCESANDO => 'Procesando',
            self::ENVIADO => 'Enviado',
            self::CANCELADO => 'Cancelado',
        };
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_map(static fn (self $status) => $status->value, self::cases());
    }
}
