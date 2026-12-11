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
- [x] 2. Price range filter (min, max)
- [x] 3. Sorting: price low–high, high–low, newest
- [x] 4. Filter inputs that keep their values, validated in `SearchController` + feature tests combining filters

**Your work: Stretch items (bonus, after all Musts)**
- [x] Rating filter using Reviews team's reviews
- [ ] Search suggestions while typing

## Interface provided — `App\Contracts\SearchServiceInterface`
| Method | Parameters | Returns | Status |
| --- | --- | --- | --- |
| `search` | `string $query, array $filters, int $perPage = 12` | `LengthAwarePaginator` of `Product` | Keyword, category, optional min_price/max_price, sorting, and optional min_rating supported |

The optional `min_price` and `max_price` filters apply inclusive bounds independently or together. Null or blank bounds are ignored. Results include only active products and pagination retains query parameters. The shared interface signature is unchanged.

## Events
- Fires: none
- Listens to: none

## Dependencies used
| Module | Interface / method | Why |
| --- | --- | --- |
| Catalog team | `Product`, `Category` models | Data being searched |
| Reviews team | `ReviewServiceInterface::getAverageRating` or `reviews` table | Read-only approved-review average, grouped by product and rounded to one decimal |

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
- Category filter: select a category on `/search`; leave the keyword blank to list its active products, or enter a keyword to combine both conditions. All categories removes the category restriction.
- Inputs: optional `category_id` must be an integer referencing an existing category. The dropdown retains its selection, invalid input shows a validation error, and pagination keeps the query parameters.
- Automated tests: `php artisan test tests/Feature/Search/CategoryFilterTest.php` (6 passed, 45 assertions: active category results and retained selection, keyword combination, all categories, invalid input, pagination, no matches).
- Sorting manual test: open `/search`, select Price: low to high, Price: high to low, or Newest, and submit. Check product order and the retained selection.
- Input: optional `sort` accepts `price_asc`, `price_desc`, or `newest`; missing or blank input defaults to newest. Invalid values show a validation error.
- Pagination retains the keyword and sorting choice. Equal sort values use descending product ID as a consistent secondary order.
- Automated tests: `php artisan test tests/Feature/Search/SortingTest.php` (7 passed, 52 assertions).
- Combined-filter tests: `php artisan test tests/Feature/Search/CombinedFiltersTest.php` — 8 passed, 71 assertions. Covers keyword name/description matches combined with category, inclusive price bounds and each sorting mode; retained inputs after success and validation errors; simultaneous invalid inputs; pagination with all parameters and no duplicate results at equal prices; blank defaults; empty results; and safe rendering of array-shaped old input.
- Full suite on this combined branch: `php artisan test` — 93 passed, 1 skipped integration test, 507 assertions (2026-12-11).
- Integration dependencies: this branch includes category filtering from PR #49, sorting from PR #51, and price filtering from PR #66. Merge those PRs before this Must 4 PR. Their original commits and authors are preserved.
- Combined manual test: select Apparel, enter keyword `bag`, minimum `400`, maximum `500`, and Price: low to high. Submit and verify Bayong Tote Bag at PHP 480, with every input retained. Submit minimum `600` with maximum `500` and verify the error and retained selections.
- No new routes, tables, or shared contract changes are introduced for Must 4.

## Rating filter (Stretch)
- Optional `min_rating` accepts integer values from 1 to 5; missing or blank input disables the rating restriction. Invalid values show a validation error.
- Uses only approved reviews, grouped by product. The average is rounded to one decimal, matching Reviews' average-rating behavior. Products without approved reviews are excluded only when a rating threshold is selected. Inactive products remain excluded.
- The aggregate compares against a numeric cast of the bound threshold, including on SQLite. No shared contract changes or Reviews source changes are required.
- Works together with keyword, category, price bounds, and sorting. The dropdown retains its value and pagination preserves all filter parameters.
- Manual check on the local review data: `/search?min_rating=4` shows two matching products; `/search?min_rating=5` shows one. Fresh seeded databases may have different review data, so results depend on the approved reviews present.
- Rating tests: `php artisan test tests/Feature/Search/RatingFilterTest.php` — 7 passed, 67 assertions. Covers approved averages, hidden reviews, unrated/inactive products, rounding, thresholds, combined filters and sorting, invalid inputs, retained selection, pagination, empty results, and read-only review access.
- Full suite on the rating branch: `php artisan test` — 100 passed, 1 skipped integration test, 574 assertions (2026-12-11).
- Depends on combined-filter PR #68, which includes the category, sorting, and price-filter dependencies. Merge those dependencies first. Search suggestions are on a separate pending branch.
- No new routes or tables are introduced.

## Changelog
| Date | Change | PR # | Author |
| --- | --- | --- | --- |
| | Starter code from instructor | — | Instructor |
| 2026-12-10 | Implement Must 1: category filter query, category validation, dropdown with retained selection and errors, pagination preservation, and 6 feature tests | #49 | @SheenaLei |
| 2026-12-11 | Implement price range filtering with inclusive optional bounds, controller validation, retained form inputs, pagination query preservation, and ten feature tests | #66 | John Kester Benitez (@JohnKesterBenitez) |
| 2026-12-10 | Implement Must 3: price and newest sorting, validation, retained dropdown choice, stable pagination order, and 7 feature tests | #51 | @SheenaLei |
| 2026-12-11 | Complete Must 4: integrate category, price, and sorting; preserve validated inputs and errors; add eight combined-filter tests; depends on PRs #49, #51, and #66 | #68 | John Kester Benitez (@JohnKesterBenitez) |
| 2026-12-11 | Add Stretch rating filter using approved rounded review averages, validated retained dropdown, numeric SQLite comparison, and seven feature tests; depends on PR #68 | Pending | John Kester Benitez (@JohnKesterBenitez) |
