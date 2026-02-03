# PHP Coding Test Solutions

Production-quality PHP solutions for three coding challenges.

## 📁 Project Structure

```
php-test/
├── README.md              # This file
├── run-all.php           # Run all solutions at once
│
├── question1.php         # Question 1: Nested array printing
├── question2.php         # Question 2: Sort by nested keys
│
└── Question 3 Files:
    ├── Address.php       # Address model
    ├── Customer.php      # Customer model
    ├── Item.php          # Cart item model
    ├── Cart.php          # Shopping cart with calculations
    ├── ShippingAPI.php   # Mock shipping rate API
    └── question3-demo.php # Complete demonstration
```

## 🚀 Quick Start

### Run All Solutions

```bash
cd php-test
php run-all.php
```

### Run Individual Questions

```bash
# Question 1: Print nested arrays
php question1.php

# Question 2: Sort by nested keys
php question2.php

# Question 3: Cart system demo
php question3-demo.php
```

## 📝 Solutions Overview

### ✅ Question 1: Print Nested Arrays

**File:** `question1.php`

**Challenge:** Print all nested key–value pairs at any depth with proper indentation.

**Approach:**
- Recursive traversal
- Depth tracking for indentation
- Handles unlimited nesting levels

**Features:**
- Clean, readable output
- Works with any array structure
- Type-safe display with `var_export`

---

### ✅ Question 2: Sort by Nested Keys

**File:** `question2.php`

**Challenge:** Sort arrays by multiple keys at any depth (e.g., `last_name` then `account_id`).

**Approach:**
- Recursive key finder
- Composite sort using `usort`
- Multi-level sorting support

**Features:**
- Sort by unlimited number of keys
- Works at any nesting depth
- Stable sort for equal values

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

## 🔧 Future Enhancements

Possible extensions:

### Question 1
- JSON/XML output formats
- Max depth limiting
- Custom formatters

### Question 2
- Descending sort support
- Custom comparators
- Type-aware sorting

### Question 3
- Database persistence (PDO)
- Payment processing
- Discount system
- Multiple currencies
- Email receipts
- Unit tests (PHPUnit)

## 📄 License

This code is provided as a test solution and can be used/modified as needed.

## 👤 Author

Created for coding assessment - February 2026
# st-phptest
# st-phptest
