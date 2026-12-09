<?php
declare(strict_types=1);

namespace Nexora\Services;

use Nexora\DAO\AddressDAO;
use Nexora\DAO\OrderDAO;
use Nexora\DAO\ProductDAO;
use PDO;
use RuntimeException;
use Throwable;

final class CheckoutService
{
    public function __construct(
        private readonly PDO $connection,
        private readonly AddressDAO $addresses,
        private readonly ProductDAO $products,
        private readonly OrderDAO $orders
    ) {
    }

    public function placeOrder(int $userId, array $quantities, ?int $addressId, ?array $newAddress, string $paymentMethod): array
    {
        if (!in_array($paymentMethod, ['mercado_pago_demo', 'transfer_demo', 'delivery_demo'], true)) {
            throw new RuntimeException('Elegí uno de los métodos de pago disponibles.');
        }

        try {
            $this->connection->beginTransaction();
            if ($addressId !== null) {
                $address = $this->addresses->findActiveForUserForUpdate($addressId, $userId);
                if ($address === null) {
                    throw new RuntimeException('La dirección seleccionada ya no está disponible.');
                }
            } else {
                if ($newAddress === null) {
                    throw new RuntimeException('Completá una dirección de entrega.');
                }
                $makeDefault = $this->addresses->countActiveByUser($userId) === 0;
                $addressId = $this->addresses->create($userId, $newAddress, $makeDefault);
                $address = $newAddress;
            }

            $products = $this->products->findInventoryForUpdate(array_keys($quantities));
            if (count($products) !== count($quantities)) {
                throw new RuntimeException('Uno de los productos dejó de estar disponible. Volvé al carrito para revisarlo.');
            }

            $subtotal = 0.0;
            foreach ($quantities as $productId => $quantity) {
                $quantity = (int) $quantity;
                if ($quantity < 1 || $quantity > 10) {
                    throw new RuntimeException('Revisá las cantidades del carrito e intentá nuevamente.');
                }
                $product = $products[$productId];
                if ((int) $product['stock_quantity'] < $quantity) {
                    throw new RuntimeException('No hay stock suficiente de “' . $product['name'] . '”. Reducí la cantidad y volvé a intentar.');
                }
                $subtotal += (float) $product['price'] * $quantity;
            }
            $shipping = $subtotal === 0.0 || $subtotal >= 250000 ? 0.0 : 8900.0;
            $total = $subtotal + $shipping;
            $orderId = $this->orders->create([
                'order_number' => 'NX-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(4))),
                'user_id' => $userId,
                'address_id' => $addressId,
                'recipient_name' => $address['recipient_name'],
                'recipient_phone' => $address['phone'],
                'street' => $address['street'],
                'street_number' => $address['street_number'],
                'floor' => $address['floor'] ?: null,
                'apartment' => $address['apartment'] ?: null,
                'neighborhood' => $address['neighborhood'] ?: null,
                'city' => $address['city'],
                'province' => $address['province'],
                'postal_code' => $address['postal_code'],
                'delivery_notes' => $address['delivery_notes'] ?: null,
                'payment_method' => $paymentMethod,
                'payment_status' => 'simulated',
                'order_status' => 'demo_created',
                'subtotal' => $subtotal,
                'shipping' => $shipping,
                'total' => $total,
                'currency' => 'ARS',
            ]);

            foreach ($quantities as $productId => $quantity) {
                $quantity = (int) $quantity;
                $product = $products[$productId];
                $lineTotal = (float) $product['price'] * $quantity;
                $this->orders->addItem([
                    'order_id' => $orderId,
                    'product_id' => $productId,
                    'product_name' => $product['name'],
                    'product_slug' => $product['slug'],
                    'quantity' => $quantity,
                    'unit_price' => $product['price'],
                    'line_total' => $lineTotal,
                ]);
                if (!$this->products->decrementStock((string) $productId, $quantity)) {
                    throw new RuntimeException('Cambió la disponibilidad de un producto. Volvé al carrito e intentá otra vez.');
                }
            }

            $this->connection->commit();
            return ['order_id' => $orderId, 'subtotal' => $subtotal, 'shipping' => $shipping, 'total' => $total];
        } catch (Throwable $exception) {
            if ($this->connection->inTransaction()) {
                $this->connection->rollBack();
            }
            throw $exception;
        }
    }
}
