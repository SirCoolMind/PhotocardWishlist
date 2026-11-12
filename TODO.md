# PhotocardWishlist — TODO

- [x] **Optimize grid rendering when thousands of photocards are in view (e.g., 7,586-card All-Aespa archive)**
  - Implemented progressive pagination / infinite scroll (`visibleCards` + `IntersectionObserver` on `#scroll-sentinel` rendering 72 cards initially + 96 per scroll step, plus `+96` / `+400` load buttons).
  - Added CSS `.card-item-cv { content-visibility: auto; contain-intrinsic-size: 180px 288px; }` on card items and removed unused duplicate `<img data-ambient>` blur layers.
  - Added `120ms` debounced search input (`onSearchInput`), pre-indexed card search/artist fields (`prepareCardObject`), versioned getter memoization (`_cache` + `dataVersion`), and cached/fast-pathed sleeve background sampling (`matchSleeveBg`).
  - Added a dedicated **Artist / Member** filter popover (`All Members`, `Winter`, `Karina`, `Giselle`, `Ningning`, `OT4`, `naevis`, etc.) and auto-migrated `artist`, `group_name`, `card_type` columns in `db.php` and `api.php`.
