# Lecture 11: Tomato (Food Ordering App) in PHP: Notes

## The big picture (from UML.png)

| UML box | Role | Design pattern |
|---|---|---|
| `MenuItem`, `Restaurant`, `User`, `Cart` | Plain data holders (`<<Model>>`) | none |
| `IPaymentStrategy` with UPI / CreditCard | How the user pays, swappable | **Strategy** |
| `Order` with `DeliveryOrder` / `PickupOrder` | The kind of order | Inheritance + polymorphism |
| `IOrderFactory` with Now / Scheduled | Builds the right Order object | **Factory** |
| `RestaurantManager`, `OrderManager` | One shared list each | **Singleton** |
| `Tomato` (`TomatoApp`) | One simple entry point that hides everything else | **Facade** |

We build **bottom-up**: every new class only uses classes that already exist.

---

## Step 0: Loading files (`require_once`, autoloader, namespaces)

### 1. PHP only knows the file you run
`php main.php` reads **only** `main.php`. Any class in another file is unknown until you load that file.

```php
require_once __DIR__ . '/models/MenuItem.php';   // "go read this file first"
```
- `require_once` loads a file only once, even if it's called twice.
- `__DIR__` is the folder *this* file is in. It keeps the path correct no matter which folder you run `php` from.
- Java loads classes for you. PHP doesn't, and that's the main difference.

### 2. The autoloader is automatic `require_once`
Writing one `require_once` per class is tedious and easy to forget. Instead:

```php
spl_autoload_register(function ($className) {
    // PHP calls this ONLY when it meets a class it doesn't know yet
    require_once ...path built from $className...;
});
```
- `spl_autoload_register` stores the function. It does **not** run it immediately.
- The first time a class is used (`new MenuItem(...)`), PHP calls the function with that class's name.

### 3. Namespaces are Java packages
| Java | PHP |
|---|---|
| `package models;` | `namespace Models;` |
| `import models.MenuItem;` | `use Models\MenuItem;` |
| `models.MenuItem` | `Models\MenuItem` (backslash, not dot) |

- `use` creates a **nickname only**. It does not load the file.
- Because the full name `Models\MenuItem` contains the group, the autoloader can work out the folder:

```php
$parts  = explode('\\', $className);   // "Models\MenuItem" -> ['Models', 'MenuItem']
$folder = strtolower($parts[0]);       // 'models'
$file   = $parts[1];                   // 'MenuItem'
require_once __DIR__ . '/' . $folder . '/' . $file . '.php';
```
`'\\'` is one backslash, because it has to be escaped inside a PHP string.

### Gotchas we hit
- `<?php` **must be the first line** of the file. Anything before it is printed as plain text, not run as code.
- If you delete the autoloader, you get `Class "Models\MenuItem" not found`.

---

## Step 1a: `MenuItem` (`models/MenuItem.php`)

**What:** one dish on a menu, e.g. `P2 / Samosa / ₹15`. A `<<Model>>`: data only, with getters and setters.

### Java → PHP class syntax
| Java | PHP |
|---|---|
| `private String code;` | `private string $code;` |
| `public MenuItem(String code, ...)` | `public function __construct(string $code, ...)` |
| `this.code = code;` | `$this->code = $code;` |
| `public int getPrice()` | `public function getPrice(): int` (return type after `:`) |
| `void` method | `: void` |
| `item.getName()` | `$item->getName()` |
| `"a" + "b"` | `"a" . "b"` |

**#1 beginner mistake:** inside a method you must write `$this->code`. A bare `$code` is a brand-new, empty local variable.

---

## Step 1b: `Restaurant` (`models/Restaurant.php`)

**What:** a restaurant with a name, a location and a **menu** (a list of `MenuItem`s).
**UML:** a filled diamond `Restaurant ◆── MenuItem (1..*)` means **composition**: the restaurant *owns* its menu items.

### A list becomes a PHP array
| Java | PHP |
|---|---|
| `List<MenuItem> menu = new ArrayList<>()` | `private array $menu = [];` |
| `menu.add(item)` | `$this->menu[] = $item;` |
| `menu.size()` | `count($this->menu)` |
| `menu.get(0)` | `$this->menu[0]` |
| `for (MenuItem i : menu)` | `foreach ($menu as $i)` (array comes first) |

PHP arrays can hold anything, so `/** @var MenuItem[] */` above the property records what's inside. PHP ignores it, but the editor and readers use it.

### `static` counter for automatic IDs
```php
private static int $nextRestaurantId = 0;               // ONE copy, shared by all restaurants
$this->restaurantId = ++self::$nextRestaurantId;        // in the constructor
```
- A normal property belongs to **each object**: `$this->name`.
- A static property belongs to the **class**: `self::$nextRestaurantId` (keeps its `$`).
- Result: the 1st restaurant gets id 1, the 2nd gets id 2, and so on.

### Mistakes we made (and why they break)
| Mistake | Why it breaks |
|---|---|
| Blank line before `<?php` | Prints a stray newline. With a `namespace` line in the file, it becomes a fatal error. |
| `use Models\MenuItem;` instead of `namespace Models;` | `use` = *import*, `namespace` = *package*. Without `namespace`, the class is plain `Restaurant`, not `Models\Restaurant`. |
| `namespace MenuItem;` | A namespace is the **group/folder** (`Models`), never a class name. |

Classes in the **same namespace** see each other without `use`, just like one Java package.

---

## Step 2a: `Cart` (`models/Cart.php`)

**What:** the items a user has picked, all from **one** restaurant.
**UML:** Cart holds a `Restaurant` and a list of `MenuItem`s. `addItem` refuses items until a restaurant is set, because one order can't come from two kitchens.

### New PHP ideas
| Java | PHP |
|---|---|
| `Restaurant restaurant = null;` | `private ?Restaurant $restaurant = null;` (`?` = "or null") |
| `restaurant == null` | `$this->restaurant === null` (always `===` with null) |
| `items.isEmpty()` | `empty($this->items)` |
| `items.clear()` | `$this->items = [];` |
| return type `double` | `float` (start the sum at `0.0`) |

### Encapsulation
`MenuItem::$price` is `private`, so `Cart` must call `$item->getPrice()`. Writing `$item->price` crashes with
`Cannot access private property`. Other classes go through the public methods, never the fields.

### Mistakes we fixed
- `addItems` → `addItem`: method names must match the design, because `TomatoApp` calls `addItem` later.
- `namespace models;` → `Models`. PHP namespaces are case-insensitive, but keep them consistent. Namespace = `Models`, folder = `models/`.
- `use Models\MenuItem;` inside `namespace Models` is unnecessary, since it's the same group.

---

## Step 2b: `User` (`models/User.php`)

**What:** a customer with an id, a name, an address and **their own cart**.
**UML:** `User ◆── Cart` (filled diamond) is **composition**: the user *creates and owns* the cart.

```php
$this->cart = new Cart();   // in the constructor: born with the user
```
- There's no `setCart()` on purpose. Since the user owns the cart, nobody outside should swap it.
- Each user gets a separate Cart object (`$u1->getCart() !== $u2->getCart()`).
- Method chaining works the same as in Java: `$user->getCart()->isEmpty()`.

Style note: PHP's scalar types are written in lowercase: `string`, `int`, `float`, `bool`. `String` also works because type names are case-insensitive, but lowercase is the convention.

**All 4 models are done:** MenuItem, Restaurant, Cart, User. They hold data only, with no patterns yet.

---

## Step 3: Strategy pattern (`strategies/`)

**Problem:** with `if (type == "upi") ... else if (type == "card") ...` inside `Order`, every new payment method means editing `Order`.
That breaks the **Open/Closed Principle**: *open for extension, closed for modification.*

**Solution:**
1. A contract (interface): "anything that can pay has `pay(amount)`".
2. One class per payment method, each `implements` the contract.
3. `Order` stores *some* `PaymentStrategy` and calls `pay()`. It never checks which one.
   Adding NetBanking = **one new class**, zero edits elsewhere.

**UML:** `<<Interface>> IPaymentStrategy` ◁── CreditCard / NetBanking / UPI. A hollow triangle means "implements".

```php
interface PaymentStrategy {
    public function pay(float $amount): void;   // no body: ends with ;
}
class UpiPaymentStrategy implements PaymentStrategy { ... }
```
| Java | PHP |
|---|---|
| `interface X { void pay(double a); }` | `interface X { public function pay(float $a): void; }` |
| `implements X` | `implements X` (same) |
| `@Override` | not used |

**Polymorphism demo:** a function typed `PaymentStrategy $s` accepts *any* strategy and just calls `$s->pay(...)`.

Gotcha: `echo` adds no newline by itself, so end messages with `"\n"`.

---

## Step 4: abstract `Order`, `DeliveryOrder`, `PickupOrder`

**Problem:** both order types share id, user, restaurant, items, payment, total and time. Only the address differs
(Delivery uses the *user's* address, Pickup uses the *restaurant's*). Don't write the shared part twice.

**Solution:** an **abstract class** holds the shared part. The children `extend` it and add only what's different.
- `abstract class Order` means `new Order()` is not allowed (an order must be Delivery or Pickup).
- `abstract public function getType(): string;` means every child **must** implement it (polymorphism).
- **UML:** DeliveryOrder / PickupOrder ◁── Order (hollow triangle = extends).

| | Interface (`PaymentStrategy`) | Abstract class (`Order`) |
|---|---|---|
| Fields | no | yes |
| Method bodies | no | yes, plus `abstract` ones |
| Keyword | `implements` | `extends` |
| Use when | sharing **behaviour** only | sharing **data + behaviour** |

`protected` = visible to the class **and its children**. `private` would hide the fields from DeliveryOrder.

### Big Java vs PHP difference: parent constructors
- **Java:** a child constructor automatically calls `super()` first.
- **PHP:** if the child defines `__construct()`, the parent's is **NOT** called. You must write:
```php
public function __construct() {
    parent::__construct();   // PHP's super()
    ...
}
```
Without it: `orderId` is never set, and you get `Typed property ... must not be accessed before initialization`.
(If a child has **no** constructor at all, PHP uses the parent's automatically.)

### Typed properties need a value before they're read
A typed property with no default is *uninitialized*, which is different from null. Reading it crashes.
So give a default wherever Java would have null or empty:
`?Restaurant $restaurant = null`, `array $items = []`, `float $total = 0.0`. Return types must match: `getUser(): ?User`.

### Why `processPayment()` takes no amount
The order already knows `$this->total`. Taking an amount from outside would let a caller pay ₹1 for a ₹135 order.
**Keep data and the logic that uses it together** (encapsulation).
`processPayment()` → `$this->paymentStrategy->pay($this->total)` is **where the Strategy pattern plugs into Order.**

### Other fixes
- `PickupOder` → `PickupOrder`: the autoloader needs **class name = file name**, exactly.
- Strategies: added `"\n"` to `pay()`, and "Credit Number" → "Credit Card".

---

## Step 5: Singletons (`managers/`)

**Why singletons?** `RestaurantManager` is *the* list of all restaurants, and `OrderManager` is *the* list of all orders.
If two parts of the app each created their own manager, they would see different lists. A singleton guarantees **one shared copy**.

**UML:** `<<Singleton>>`, with a **hollow diamond** to Restaurant / Order. That's **aggregation**: the manager *keeps track of*
objects that were created elsewhere. Compare `User ◆ Cart` (filled diamond = composition: the user *creates and owns* the cart).

### The 3 parts of every Singleton (same as Lecture 10)
```php
private static ?RestaurantManager $instance = null;   // 1. one shared slot on the CLASS
private function __construct() {}                     // 2. private: "new" is blocked outside
public static function getInstance(): RestaurantManager {   // 3. the only way in
    if (self::$instance === null) {
        self::$instance = new RestaurantManager();   // allowed: we're inside the class
    }
    return self::$instance;
}
```
- Call it as `RestaurantManager::getInstance()`. `::` calls a **static** method (no object needed); `->` calls a normal method on an object.
- Proof: `$m1 === $m2` is `true`, and restaurants added via `$m2` are found via `$m1`.
- `new RestaurantManager()` from outside → `Call to private ...::__construct()`.
- `===` on objects = "the exact same object". `==` would only compare property values.

### Why no thread-safety (unlike Lecture 10's locking versions)?
A normal PHP script runs in one process with one thread, and every request starts fresh. Two threads can't race inside
`getInstance()`, so the simple version is correct here. (Java needs `synchronized` / double-checked locking.)

### Cross-namespace imports
`Managers\RestaurantManager` uses `Models\Restaurant`, so the file needs `use Models\Restaurant;`.
Rule: **same namespace → no `use`. Different namespace → `use`.**

### `searchByLocation`
Lowercase both sides with `strtolower` before comparing, so "dElHi" matches "Delhi" (Java: `toLowerCase()` + `equals`).

---

## Step 7 (done before 6): `TimeUtils` and `NotificationService`

Both are **static helper classes**: no properties, so there's nothing to create an object for. Call them as `ClassName::method()`.

### `utils/TimeUtils.php`
```php
return date('D M d H:i:s Y');   // "Mon Nov 16 13:19:23 2026"
```
| Java `DateTimeFormatter` | PHP `date()` | Meaning |
|---|---|---|
| `EEE` | `D` | Mon |
| `MMM` | `M` | Nov |
| `dd` | `d` | 16 |
| `HH:mm:ss` | `H:i:s` | 13:19:23 (careful: minutes are `i`, not `m`) |
| `yyyy` | `Y` | 2026 |

Why a separate class? If the time format ever changes, there's **one place** to edit (single responsibility).

### `services/NotificationService.php`
`notify(Order $order)` prints the order summary after a successful payment.
- **UML vs code:** the UML shows the service *holding* an `Order` field, while the code *receives* it as a parameter.
  The parameter version is better: one service can notify about any number of orders, and there's no stale state.
- It only uses getters (`getType()`, `getUser()->getName()`, ...), never fields directly (encapsulation again).
- `getType()` is polymorphic here too: it prints "New Delivery order" or "New Pickup order".

---

## Step 6: Factory pattern (`factories/`)

**Problem:** building an Order takes ~8 steps (pick Delivery/Pickup, set the address, user, restaurant, items, payment, time, total),
and there are 2 timing modes (now / scheduled). Putting all of that in `TomatoApp` would be long and full of `if`s.

**Solution:** move "how to build an order" into a **factory**. `TomatoApp` just asks a factory for an order.
- `OrderFactory`: interface with `createOrder(...): Order`.
- `NowOrderFactory`: `setScheduled(TimeUtils::getCurrentTime())`.
- `ScheduledOrderFactory`: gets the time in **its constructor**, then `setScheduled($this->scheduleTime)`.

**Design smell to notice:** the two factories are identical except for **one line** (the time).
The Delivery/Pickup `if` is copy-pasted. A cleaner design would move the shared part into one helper or an abstract base factory,
so each factory only decides the time. (The lecture keeps it simple.)

### Mistakes we fixed
- `namespace Models;` in `factories/` → `namespace Factories;`, plus `use Models\{User, Cart, ...};`.
  **The namespace must match the folder**, or the autoloader looks in the wrong place.
- `scheduledOrderFactory.php` → `ScheduledOrderFactory.php`. **Linux file names are case-sensitive.**
- `NowOrderFactory` forgot `setScheduled(...)`. That line is the *whole point* of the class.

`use Models\{A, B, C};` imports several classes from one namespace in one line.

---

## Step 8: `TomatoApp` (Facade) and `Main.php`

### Facade = one simple front door
`Main.php` only talks to `TomatoApp`: search, select, addToCart, checkout, pay.
It never touches managers, factories, strategies or the notification service. `TomatoApp` coordinates them:

```
Main ──> TomatoApp ──> RestaurantManager  (Singleton)   search
                   ──> Cart / User        (Models)      select, add items
                   ──> OrderFactory       (Factory)     build the order
                   ──> OrderManager       (Singleton)   store the order
                   ──> Order.processPayment → PaymentStrategy (Strategy)  pay
                   ──> NotificationService                notify
```

### The best trick in this file: `checkout()` takes a factory
```php
checkoutNow(...)       → checkout(..., new NowOrderFactory())
checkoutScheduled(...) → checkout(..., new ScheduledOrderFactory($time))
```
`checkout()` only knows "some `OrderFactory`", so the checkout logic is written **once**.
A new timing mode = a new factory class plus a one-line shortcut. `checkout()` doesn't change (Open/Closed again).

### Autoloader: one more case
`TomatoApp` has **no namespace**, so PHP asks for plain `"TomatoApp"` (one part).
```php
if (count($parts) === 1) { $path = __DIR__ . '/' . $className . '.php'; }   // file next to Main.php
```

### How the patterns appear in one checkout
1. `searchRestaurants("Delhi")` → **Singleton** `RestaurantManager`.
2. `checkoutNow(..., new UpiPaymentStrategy(...))` → **Factory** builds a `DeliveryOrder` (**abstract class + polymorphism**).
3. `payForOrder` → `processPayment()` → `pay($this->total)` → **Strategy**.
4. Success → `NotificationService::notify()` → `cart->clear()`.

### Run it
```
cd "Lecture 11/Php Code/Tomato" && php Main.php
```
Output matches Java: Bikaner found in Delhi, P1 + P2 = ₹135, paid via UPI, notification printed.

**Observation:** every `new TomatoApp()` calls `initializeRestaurants()` and adds the 3 restaurants to the *singleton* again,
so two TomatoApps would give duplicate restaurants. That's fine for one app per run (same as the Java version), but it's worth
knowing: seeding data inside a constructor and storing it in a singleton don't mix well.
