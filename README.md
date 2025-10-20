# Shipping Rate Calculator

## 🎯 Introduction
The project calculates shipping rates based on weight, distance, carrier selection, and shipping type, applying geographical zone-based pricing.

## 🚀 Key Features

### Technical Highlights
- **Test-Driven Development (TDD)**: Every feature built with tests first
- **PHP 8.1+** with strict types and modern language features
- **Clean Architecture** with Repository Pattern, Strategy Pattern, and Value Objects
- **Type Safety** using PHP 8.1 Enums
- **Comprehensive Testing** with 84+ tests covering all scenarios
- **Zero External Dependencies** (except PHPUnit for testing)

### Business Features
- Multiple carrier support (FedEx, UPS, Standard)
- Flexible shipping types (Express, Standard, Economy)
- Zone-based pricing (Domestic, National, International)
- Automatic zone detection from zip codes
- Comprehensive validation with meaningful error messages

## 🏗️ Architecture

### Design Patterns Applied

#### 1. Repository Pattern
Abstracts data source implementation, making it easy to switch between carriers or add new ones.

```php
interface RateRepositoryInterface {
    public function getBaseRatePerKg(): int;
    public function getRatePerKm(): int;
    public function getCarrierName(): string;
    public function getEstimatedDeliveryDays(): int;
}
```

#### 2. Shipping Type Pattern
Encapsulates different pricing algorithms for shipping types.

```php
interface ShippingTypeInterface {
    public function apply(int $baseRateCents): int;
    public function name(): string;
}
```

#### 3. Value Objects
Encapsulates domain logic and validation.

```php
final readonly class ZipCode {
    public function __construct(private string $value) {
        // Validation and state detection logic
    }
}
```

### Project Structure

```
shipping-rate-calculator/
├── src/
│   ├── Enums/              # Type-safe constants with business logic
│   │   ├── Carrier.php     # FEDEX, UPS, STANDARD
│   │   └── ShippingType.php # EXPRESS, STANDARD, ECONOMY
│   ├── Exceptions/         # Domain-specific exceptions
│   │   ├── InvalidWeightException.php
│   │   ├── InvalidDistanceException.php
│   │   ├── InvalidZipCodeException.php
│   │   ├── UnsupportedCarrierException.php
│   │   └── UnsupportedShippingTypeException.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── ShippingRateController.php      # Single carrier calculation
│   │   │   └── RateComparisonController.php    # Multiple carrier comparison
│   │   ├── Requests/
│   │   │   └── CalculateShippingRequest.php    # Input validation
│   │   └── Resources/
│   │       ├── ShippingRateResource.php        # Response formatting
│   │       └── RateComparisonResource.php
│   ├── Models/
│   │   ├── ShippingRate.php    # Domain model
│   │   └── CarrierRate.php     # Carrier-specific rate model
│   ├── Repositories/
│   │   ├── RateRepositoryInterface.php
│   │   ├── StandardCarrierRepository.php  # Generic carrier rates
│   │   ├── FedExRateRepository.php        # FedEx-specific rates
│   │   └── UPSRateRepository.php          # UPS-specific rates
│   ├── Services/
│   │   ├── ShippingRateService.php        # Core calculation logic
│   │   ├── ZonePricingService.php         # Geographic pricing
│   │   └── ShippingTypes/
│   │       ├── ShippingTypeInterface.php
│   │       ├── StandardShippingType.php   # 1.0x multiplier
│   │       ├── ExpressShippingType.php    # 2.0x multiplier
│   │       └── EconomyShippingType.php    # 0.7x multiplier
│   ├── Traits/
│   │   └── HasMoneyAmount.php             # Shared money formatting
│   └── ValueObjects/
│       └── ZipCode.php                    # Zip code with state detection
└── tests/
    ├── Integration/                       # Feature tests
    └── Unit/                             # Unit tests
```

## 📐 Architecture Decisions

### Why Two Separate Controllers?

**ShippingRateController**: Calculates rates for a single carrier
- Clear single responsibility
- Simpler request/response structure
- Optimized for the most common use case

**RateComparisonController**: Compares rates across multiple carriers
- Different use case and response structure
- Allows for comparison-specific features
- Follows Interface Segregation Principle

### Why Repository Pattern?

- **Abstraction**: Hides implementation details of rate retrieval
- **Testability**: Easy to mock for testing
- **Extensibility**: Simple to add new carriers
- **Flexibility**: Could easily switch to API calls or database

### Why Shipping Type Pattern?

- **Open/Closed Principle**: Add new shipping types without modifying existing code
- **Business Logic Encapsulation**: Each shipping type contains its own multiplier logic
- **Testability**: Each shipping type can be tested in isolation

### Why Enums?

PHP 8.1 Enums provide:
- **Type Safety**: Can't pass invalid values
- **Business Logic**: Methods like `multiplier()` and `displayName()`
- **Single Source of Truth**: All valid values in one place
- **IDE Support**: Autocomplete and refactoring tools work better

### Why Custom Exceptions?

- **Domain Clarity**: `InvalidWeightException` vs generic `InvalidArgumentException`
- **Specific Error Messages**: "Weight cannot exceed 1000 kg, got: 1500 kg"
- **Easier Debugging**: Know exactly what went wrong
- **Better API Responses**: Can map to appropriate HTTP status codes

## 🔧 Installation & Usage

### Installation

```bash
composer install
```

### Running Tests

```bash
./vendor/bin/phpunit
```

### Basic Usage Examples

#### Example 1: Calculate Single Carrier Rate

```php
use App\Http\Controllers\ShippingRateController;
use App\Services\ZonePricingService;

$controller = new ShippingRateController(new ZonePricingService());

$result = $controller->calculate([
    'weight_kg' => 10,
    'distance_km' => 100,
    'origin_zip' => '90001',      // Los Angeles, CA
    'destination_zip' => '10001',  // New York, NY
    'carrier' => 'fedex',
    'shipping_type' => 'express'
]);

// Result:
// [
//     'amount_cents' => 31500,
//     'amount_dollars' => 315.00,
//     'currency' => 'USD',
//     'weight_kg' => 10,
//     'distance_km' => 100,
//     'shipping_type' => 'express',
//     'zone' => 'national'
// ]
```

#### Example 2: Compare Multiple Carriers

```php
use App\Http\Controllers\RateComparisonController;
use App\Services\ZonePricingService;

$controller = new RateComparisonController(new ZonePricingService());

$result = $controller->compare([
    'weight_kg' => 5,
    'distance_km' => 50,
    'origin_zip' => '90001',      // Los Angeles, CA
    'destination_zip' => '94102'   // San Francisco, CA (same state)
]);

// Result:
// [
//     'rates' => [
//         ['carrier' => 'FedEx', 'amount_cents' => 4250, 'estimated_days' => 2],
//         ['carrier' => 'UPS', 'amount_cents' => 3850, 'estimated_days' => 3],
//         ['carrier' => 'Standard', 'amount_cents' => 3500, 'estimated_days' => 4]
//     ],
//     'cheapest' => ['carrier' => 'Standard', 'amount_cents' => 3500],
//     'fastest' => ['carrier' => 'FedEx', 'estimated_days' => 2]
// ]
```

## 💰 Pricing Calculation

### Formula

```
Final Price = Base Rate × Shipping Type Multiplier × Zone Multiplier

Where:
- Base Rate = (weight_kg × carrier_rate_per_kg) + (distance_km × carrier_rate_per_km)
- Shipping Type Multiplier = 1.0 (standard), 2.0 (express), 0.7 (economy)
- Zone Multiplier = 1.0 (domestic), 1.2 (regional), 1.5 (national), 2.5 (international)
```

### Current Carrier Rates

| Carrier  | Rate per kg | Rate per km | Estimated Days |
|----------|-------------|-------------|----------------|
| Standard | $2.00       | $0.50       | 4 days         |
| FedEx    | $2.50       | $0.60       | 2 days         |
| UPS      | $2.20       | $0.55       | 3 days         |

### Zone Detection

Zones are determined by comparing origin and destination zip codes:
- **Domestic**: Same state (e.g., CA to CA)
- **Regional**: Nearby states within region (e.g., CA to NV)
- **National**: Cross-country (e.g., CA to NY)
- **International**: Mexico zip codes (06xxx)

## 🧪 Testing Strategy

### Test Organization

Tests are organized by **context and behavior** for maximum maintainability:

```
tests/
├── Unit/                              # Fast, isolated tests
│   ├── ZipCodeTest.php               # Value object behavior
│   ├── HasMoneyAmountTraitTest.php   # Shared behavior
│   └── CalculateShippingRequestTest.php # Input validation
└── Integration/                       # Full workflow tests
    ├── RateStrategyTest.php          # Business logic integration
    ├── RateComparisonControllerTest.php # Multi-carrier comparison
    └── ShippingRateController/       # Organized by feature
        ├── BasicCalculationTest.php      # Core functionality
        ├── ShippingTypeSelectionTest.php # Express/Economy/Standard
        ├── CarrierSelectionTest.php      # FedEx/UPS/Standard
        ├── ZonePricingTest.php          # Geographic pricing
        ├── ValidationTest.php           # Edge cases & errors
        └── CombinationTest.php          # Complex scenarios
```

### Test Coverage

- **84+ tests** with 161+ assertions
- Unit tests for Value Objects, Traits, and Requests
- Integration tests for complete workflows
- Validation tests for all edge cases
- TDD approach for major refactoring (e.g., strategy → shipping_type)

## 🔌 Extending the System

### Adding a New Carrier

1. Create a new repository:
```php
final class DHLRateRepository implements RateRepositoryInterface {
    // Implementation
}
```

2. Add to Carrier enum:
```php
enum Carrier: string {
    // ...
    case DHL = 'dhl';
}
```

3. Register in controller constructor:
```php
$this->carriers = [
    // ...
    Carrier::DHL->value => new DHLRateRepository(),
];
```

### Adding a New Shipping Type

1. Add to ShippingType enum:
```php
enum ShippingType: string {
    // ...
    case OVERNIGHT = 'overnight';
    
    public function multiplier(): float {
        return match($this) {
            // ...
            self::OVERNIGHT => 3.0,
        };
    }
}
```

2. Create shipping type class:
```php
final class OvernightShippingType implements ShippingTypeInterface {
    // Implementation
}
```

3. Update controller's getShippingType method.

## ⚖️ Trade-offs and Limitations

### Design Trade-offs

✅ **Chose**: Repository pattern with in-memory implementation  
❌ **Over**: Direct database queries  
**Rationale**: Demonstrates abstraction without infrastructure complexity

✅ **Chose**: Separate controllers for single vs comparison  
❌ **Over**: Single controller with multiple actions  
**Rationale**: Clearer responsibilities, different response structures

✅ **Chose**: Enums with business logic  
❌ **Over**: Separate configuration classes  
**Rationale**: Balance between simplicity and encapsulation

✅ **Chose**: Throwing exceptions for validation  
❌ **Over**: Returning error objects  
**Rationale**: Simpler for demo, frameworks handle exception responses

### Known Limitations

1. **Simplified zip code validation** (only 5-digit format)
2. **Zone detection based on prefixes** (not 100% accurate)
3. **No data persistence**
4. **No authentication/authorization**
5. **No rate limiting**
6. **No caching mechanism**


This project was created as a technical demonstration showcasing:
- Modern PHP development practices
- Clean architecture principles
- Test-driven development

For questions or discussions about the implementation choices, please feel free to reach out.

---

*Built with ❤️ using PHP 8.1+ and clean architecture principles*