# Inventory Management Policy

## Stock Calculation

Available stock is calculated as total incoming
quantity minus total outgoing quantity.

## Low Stock

A product is considered low stock when its available
stock is less than or equal to its reorder level.

## Out of Stock

A product is considered out of stock when its
available stock equals zero.

## Stock Movements

Stock movements are classified as incoming or outgoing.

Movement quantities must be positive integers.

Stock movements should not result in negative inventory.

## Product Status

Inactive products are excluded from low-stock alerts.
