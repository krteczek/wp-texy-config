# WP Texy Config — instrukce pro AI a vývojové agenty

Projekt: WP Texy Config, malý plugin zveřejňující konfiguraci
WP Texy! jako JSON a shortcode. Veřejný, ale nepropagovaný.
Hlavní větev: `main`. Jazyk komunikace: čeština.

## Pravidla

1. Jednoduché řešení: jednoduché automaty, které umí jednu věc
   a dělají ji dobře. Tenhle plugin jen čte a ukazuje.
2. Konfiguraci čte výhradně přes veřejné API wp-texy
   (`wp_texy_config()`). Do vnitřních tříd wp-texy se nesahá.
3. Zveřejnění je opt-in, výchozí vypnuto. Vypnuté znamená 404
   a prázdný shortcode, nic se neprozradí.
4. Ven jde jen whitelist polí z `includes/Config.php`. Nové pole
   se přidává vědomě, nikdy se nevypisuje celé pole z API.
5. WordPress 7.x, PHP >= 8.4. Závislost na wp-texy přes
   `Requires Plugins`.
6. Bez výslovného požadavku vlastníka neprováděj commit, push
   ani jiné nevratné operace.
7. Workflow soubory pod `.github/workflows/` může GitHub integrace
   odmítnout; připrav přesný obsah pro ruční vložení.

## Testování

- PHPUnit a PHPStan level 8 se strict a deprecation pravidly.
- Nikdy netvrď, že testy prošly, pokud nebyly skutečně spuštěny.
