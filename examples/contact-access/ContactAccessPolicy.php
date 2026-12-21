<?php
declare(strict_types=1);

namespace ShipItEasyExample;

/**
 * Independent portfolio illustration. Not copied from the original marketplace.
 * All records must come from trusted server-side storage, never request parameters.
 */
enum CommissionStatus: string
{
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case Failed = 'failed';
    case Refunded = 'refunded';
}

final readonly class Shipment
{
    public function __construct(
        public int $id,
        public int $shipperId,
        public ?int $winningCarrierId,
    ) {}
}

final readonly class Commission
{
    public function __construct(
        public int $shipmentId,
        public int $payerId,
        public CommissionStatus $status,
    ) {}
}

final class ContactAccessPolicy
{
    /**
     * Access rule for the winning carrier viewing the shipper's contact details.
     * The canonical commission records are the current states for both parties.
     */
    public function canView(
        ?int $authenticatedUserId,
        Shipment $shipment,
        ?Commission $shipperCommission,
        ?Commission $carrierCommission,
    ): bool {
        if (
            $authenticatedUserId === null
            || $authenticatedUserId <= 0
            || $shipment->id <= 0
            || $shipment->shipperId <= 0
            || $shipment->winningCarrierId === null
            || $shipment->winningCarrierId <= 0
            || $shipment->shipperId === $shipment->winningCarrierId
            || $authenticatedUserId !== $shipment->winningCarrierId
        ) {
            return false;
        }

        return $this->isConfirmedFor($shipperCommission, $shipment->id, $shipment->shipperId)
            && $this->isConfirmedFor($carrierCommission, $shipment->id, $authenticatedUserId);
    }

    private function isConfirmedFor(?Commission $commission, int $shipmentId, int $payerId): bool
    {
        return $commission !== null
            && $commission->shipmentId === $shipmentId
            && $commission->payerId === $payerId
            && $commission->status === CommissionStatus::Confirmed;
    }
}
