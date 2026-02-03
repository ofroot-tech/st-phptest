# st-phptest

Small PHP workspace with solutions for three coding questions.

## Quick start

Run everything:

```bash
php run-all.php
```

Run individually:

```bash
php question1.php
php question2.php
php question3-demo.php
```

## Files

- `question1.php` - print nested arrays (recursive)
- `question2.php` - sort arrays by nested keys
- `Address.php`, `Customer.php`, `Item.php`, `Cart.php`, `ShippingAPI.php` - cart domain model
- `question3-demo.php` - cart demo
- `run-all.php` - runs all demos

**Functions:**
- `findValueByKey()` - Recursively locate values
- `sortByNestedKeys()` - Multi-key sorting

---

### ✅ Question 3: Shopping Cart System

**Files:** `Cart.php`, `Customer.php`, `Item.php`, `Address.php`, `ShippingAPI.php`

**Challenge:** Build a cart system with customers, items, addresses, and total calculations (including tax and shipping).

**Architecture:**

#### Models

**`Customer`**
- First name, last name
- Multiple addresses
- Full name formatting

**`Address`**
- Line 1, Line 2 (optional)
- City, State, ZIP
- Full address formatting

**`Item`**
- ID, name, quantity, price
- Per-item total calculation

**`Cart`**
- Customer association
- Multiple items
- Shipping address
- Subtotal, tax (7%), shipping, total calculations
- Formatted summary output

**`ShippingAPI`**
- Mock shipping rate calculator
- Extensible for real API integration

#### Calculations

```
Subtotal = Sum of (item.quantity × item.price)
Tax = Subtotal × 0.07
Shipping = ShippingAPI.getRate(address, items)
Total = Subtotal + Tax + Shipping
```

#### Extensibility

The design supports:
- Multiple tax rates/rules
- Discount codes/promotions
- Different shipping carriers
- Currency conversion
- Inventory management
- Order history

---

## 🧪 Testing

All files include self-contained examples. When run directly, they demonstrate their functionality with sample data.

```bash
# Each file can be tested independently
php question1.php
php question2.php
php question3-demo.php

# Or run everything
php run-all.php
```

## 🎯 Design Principles

### Clean Code
- Single Responsibility Principle
- Clear separation of concerns
- Descriptive naming

### Production Ready
- Type declarations (PHP 8+)
- Null safety
- Proper encapsulation
- Extensible architecture

### Testable
- Pure functions where possible
- Dependency injection ready
- Mock-friendly design

## 📦 Requirements

- PHP 8.0 or higher (uses constructor property promotion)
- No external dependencies

## Notes

- Requires PHP 8+ (constructor property promotion, `mixed`, strict types).
