# Product Catalog

> [!IMPORTANT]
> **BA 3103 · Group 2** owns this module.
> Your group also owns **Search & Filters** (`app/Modules/Search`).
> **Graded for your group:** Must 1–2 in this module and Must 1–2 in Search & Filters. Must 3–4 in both modules count as Stretch (bonus).

## Team — Group 2
| | |
| --- | --- |
| Group GitHub account | @SheenaLei |
| Members | 3 (names are in the class tracker) |

## Scope
Categories, product listing, product detail page, and admin product management with image upload. Owner of the `products` and `categories` tables.

## Progress
**Difficulty:** Medium–easy · starter about 25% done

> [!NOTE]
> **Already done in the starter: do not rebuild these.** Read this code first; your work builds on it.
>
> - [x] `Category` and `Product` models, core tables
> - [x] Product listing with pagination and product detail page
> - [x] `CatalogService::getProduct()` and `isAvailable()`

**Your work: Must items (graded)**
- [ ] 1. Category page (`/categories/{slug}`) and working links in the sidebar
- [ ] 2. Admin product list, create, edit, deactivate (`/admin/products`) with validation (price > 0, unique slug from name)
- [ ] 3. Product image upload to `storage/app/public/products`; update `Product::imageUrl()`
- [x] 4. Admin category create, edit, delete + feature tests for the admin pages

**Your work: Stretch items (bonus, after all Musts)**
- [ ] Multiple images per product
- [ ] "Related products" on the product page

## Interface provided — `App\Contracts\CatalogServiceInterface`
| Method | Parameters | Returns | Status |
| --- | --- | --- | --- |
| `getProduct` | `int $id` | `?Product` (active only) | Done |
| `isAvailable` | `int $productId, int $qty` | `bool` | Done |

## Events
- Fires: none
- Listens to: none

## Dependencies used
| Module | Interface / method | Why |
| --- | --- | --- |
| Users team | `admin` middleware | Protect admin pages |
| Cart team | route `cart.add` | Add to cart button on the product page |
| Reviews team | view `reviews::partials.product-reviews` | Reviews section on the product page |

## Database
| Table | Columns | Migration file |
| --- | --- | --- |
| `categories` (core) | name, slug, parent_id | `database/migrations/2026_01_01_000100_create_catalog_tables.php` |
| `products` (core) | category_id, name, slug, description, price, stock, image, is_active | same file |

`stock` is changed only by Inventory team. The admin form may set the starting stock when a product is created.

## Routes
| Method | URI | Controller@action | Middleware |
| --- | --- | --- | --- |
| GET | `/products` | `ProductController@index` | — |
| GET | `/products/{product:slug}` | `ProductController@show` | — |
| GET | `/admin/categories` | `AdminCategoryController@index` | auth, admin |
| GET | `/admin/categories/create` | `AdminCategoryController@create` | auth, admin |
| POST | `/admin/categories` | `AdminCategoryController@store` | auth, admin |
| GET | `/admin/categories/{category}/edit` | `AdminCategoryController@edit` | auth, admin |
| PUT/PATCH | `/admin/categories/{category}` | `AdminCategoryController@update` | auth, admin |
| DELETE | `/admin/categories/{category}` | `AdminCategoryController@destroy` | auth, admin |

## Setup and testing
- Seeded data: 4 categories, 12 products
- Manual test: open `/products`, open a product, check price and stock
- Admin category manual test: log in as `admin@shop.test`, open `/admin/categories`, create a category with an optional parent, edit its name/parent, and delete it when it has no products.
- Validation: name required (maximum 200 characters); parent must exist and cannot be the category itself or a descendant. Slugs are generated from names, with numeric suffixes for duplicates; renaming updates the slug.
- Deletion is blocked for categories with any products, including inactive ones. Deleting an empty parent preserves its children as top-level categories, using the existing foreign key behavior.
- Guests are redirected to login; customers receive 403. Forms preserve valid input after validation errors. The category list is paginated at 12 rows.
- Automated tests: `php artisan test tests/Feature/Catalog/AdminCategoryTest.php` (10 passed, 94 assertions).
- Full suite on this branch: `php artisan test` (72 passed, 1 intentionally skipped integration test, 2026-12-10).

## Changelog
| Date | Change | PR # | Author |
| --- | --- | --- | --- |
| | Starter code from instructor | — | Instructor |
| 2026-12-10 | Implement Must 4: protected admin category list/create/edit/delete, parent validation and cycle prevention, unique generated slugs, product deletion protection, and 10 feature tests | Pending | @SheenaLei |
