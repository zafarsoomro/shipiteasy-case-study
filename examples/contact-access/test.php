<?php
declare(strict_types=1);

require __DIR__ . '/ContactAccessPolicy.php';

use ShipItEasyExample\{Commission, CommissionStatus as Status, ContactAccessPolicy, Shipment};

$policy = new ContactAccessPolicy();
$shipment = new Shipment(42, 10, 20);
$shipper = new Commission(42, 10, Status::Confirmed);
$carrier = new Commission(42, 20, Status::Confirmed);

$cases = [
    ['winning carrier, both payments confirmed', true, 20, $shipment, $shipper, $carrier],
    ['guest', false, null, $shipment, $shipper, $carrier],
    ['different carrier', false, 30, $shipment, $shipper, $carrier],
    ['shipper using carrier endpoint', false, 10, $shipment, $shipper, $carrier],
    ['no accepted bid', false, 20, new Shipment(42, 10, null), $shipper, $carrier],
    ['missing shipper payment', false, 20, $shipment, null, $carrier],
    ['missing carrier payment', false, 20, $shipment, $shipper, null],
    ['carrier payment pending', false, 20, $shipment, $shipper, new Commission(42, 20, Status::Pending)],
    ['carrier payment failed', false, 20, $shipment, $shipper, new Commission(42, 20, Status::Failed)],
    ['carrier payment refunded', false, 20, $shipment, $shipper, new Commission(42, 20, Status::Refunded)],
    ['shipper payment pending', false, 20, $shipment, new Commission(42, 10, Status::Pending), $carrier],
    ['shipper payment refunded', false, 20, $shipment, new Commission(42, 10, Status::Refunded), $carrier],
    ['carrier paid for different shipment', false, 20, $shipment, $shipper, new Commission(43, 20, Status::Confirmed)],
    ['shipper paid for different shipment', false, 20, $shipment, new Commission(43, 10, Status::Confirmed), $carrier],
    ['wrong payer', false, 20, $shipment, $shipper, new Commission(42, 30, Status::Confirmed)],
    ['invalid shipment ID', false, 20, new Shipment(0, 10, 20), new Commission(0, 10, Status::Confirmed), new Commission(0, 20, Status::Confirmed)],
    ['invalid authenticated user', false, 0, $shipment, $shipper, $carrier],
    ['same shipper and carrier', false, 10, new Shipment(42, 10, 10), $shipper, $shipper],
];

$failed = 0;
foreach ($cases as [$name, $expected, $user, $item, $shipperPayment, $carrierPayment]) {
    $actual = $policy->canView($user, $item, $shipperPayment, $carrierPayment);
    if ($actual !== $expected) {
        fwrite(STDERR, "FAIL: $name\n");
        $failed++;
        continue;
    }
    echo "PASS: $name\n";
}
printf("%d/%d tests passed\n", count($cases) - $failed, count($cases));
exit($failed === 0 ? 0 : 1);
