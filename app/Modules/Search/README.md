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
- [x] 1. Category filter
- [ ] 2. Price range filter (min, max)
- [ ] 3. Sorting: price low–high, high–low, newest
- [ ] 4. Filter inputs that keep their values, validated in `SearchController` + feature tests combining filters

**Your work: Stretch items (bonus, after all Musts)**
- [ ] Rating filter using Reviews team's reviews
- [ ] Search suggestions while typing

## Interface provided — `App\Contracts\SearchServiceInterface`
| Method | Parameters | Returns | Status |
| --- | --- | --- | --- |
| `search` | `string $query, array $filters, int $perPage = 12` | `LengthAwarePaginator` of `Product` | Keyword + category filter done; price, rating and sorting **to do** |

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
- Category filter: select a category on `/search`; leave the keyword blank to list its active products, or enter a keyword to combine both conditions. All categories removes the category restriction.
- Inputs: optional `category_id` must be an integer referencing an existing category. The dropdown retains its selection, invalid input shows a validation error, and pagination keeps the query parameters.
- Automated tests: `php artisan test tests/Feature/Search/CategoryFilterTest.php` (6 passed, 45 assertions: active category results and retained selection, keyword combination, all categories, invalid input, pagination, no matches).
- Full suite: `php artisan test` (68 passed, 1 intentionally skipped integration test on this branch, 2026-12-10).

## Changelog
| Date | Change | PR # | Author |
| --- | --- | --- | --- |
| | Starter code from instructor | — | Instructor |
| 2026-12-10 | Implement Must 1: category filter query, category validation, dropdown with retained selection and errors, pagination preservation, and 6 feature tests | Pending | @SheenaLei |
