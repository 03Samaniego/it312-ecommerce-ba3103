# Search & Filters

> [!IMPORTANT]
> **BA 3103 · Group 2** owns this module.
> Your group also owns **Product Catalog** (`app/Modules/Catalog`).
> **Graded for your group:** Must 1–2 in this module and Must 1–2 in Product Catalog. Must 3–4 in both modules count as Stretch (bonus).

## Team — Group 2
| | |
| --- | --- |
| Group GitHub account | @SheenaLei |
| Members | 3 (names are in the class tracker) |

## Scope
Keyword search, filters (category, price range, rating), sorting, and pagination for products. Reads the `products` table; owns no tables.

## Progress
**Difficulty:** Easy · starter about 25% done

> [!NOTE]
> **Already done in the starter: do not rebuild these.** Read this code first; your work builds on it.
>
> - [x] `/search?q=` keyword search on name and description
> - [x] Paginated results page

**Your work: Must items (graded)**
- [ ] 1. Category filter
- [x] 2. Price range filter (min, max)
- [ ] 3. Sorting: price low–high, high–low, newest
- [ ] 4. Filter inputs that keep their values, validated in `SearchController` + feature tests combining filters

**Your work: Stretch items (bonus, after all Musts)**
- [ ] Rating filter using Reviews team's reviews
- [ ] Search suggestions while typing

## Interface provided — `App\Contracts\SearchServiceInterface`
| Method | Parameters | Returns | Status |
| --- | --- | --- | --- |
| `search` | `string $query, array $filters, int $perPage = 12` | `LengthAwarePaginator` of `Product` | Keyword and optional min_price/max_price supported; category, rating, and sorting pending on this branch |

The optional `min_price` and `max_price` filters apply inclusive bounds independently or together. Null or blank bounds are ignored. Results include only active products and pagination retains query parameters. The shared interface signature is unchanged.

## Events
- Fires: none
- Listens to: none

## Dependencies used
| Module | Interface / method | Why |
| --- | --- | --- |
| Catalog team | `Product`, `Category` models | Data being searched |
| Reviews team | `ReviewServiceInterface::getAverageRating` or `reviews` table | Rating filter |

## Database
None.

## Routes
| Method | URI | Controller@action | Middleware |
| --- | --- | --- | --- |
| GET | `/search` | `SearchController@index` | — |

## Setup and testing
- Manual test: `/search?q=coffee`
- Price filter manual test: open `/search?min_price=200&max_price=400` with seeded data. Verify four results priced within the range and retained input values.
- Open bounds: leave either price field blank to apply only the other bound; leave both blank for normal keyword search. Zero and equal bounds are accepted.
- Validation: price bounds must be numeric, at least zero, at most 99999999.99, and have no more than two decimal places. If both are supplied, maximum must be at least minimum. The optional keyword must be a string of at most 255 characters.
- Invalid input redirects back with validation messages and submitted values retained. Existing results on the returned page correspond to its previous valid URL.
- Validation manual test: submit minimum `500` and maximum `400`. Verify the range error and retained inputs. Valid range and reversed-range behavior were manually verified.
- Automated price tests: `php artisan test tests/Feature/Search/PriceFilterTest.php` — 10 passed, 104 assertions. Covers inclusive and open bounds, zero and decimals, keyword name/description matching, inactive products, invalid values, retained inputs, and pagination.
- Full suite on this branch: `php artisan test` — 72 passed, 1 skipped integration test, 339 assertions (2026-12-11). Other pending feature branches are not included.

## Changelog
| Date | Change | PR # | Author |
| --- | --- | --- | --- |
| | Starter code from instructor | — | Instructor |
| 2026-12-11 | Implement price range filtering with inclusive optional bounds, controller validation, retained form inputs, pagination query preservation, and ten feature tests | Pending | John Kester Benitez (@JohnKesterBenitez) |
