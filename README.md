# WP Texy Config

Malý plugin, který zveřejňuje konfiguraci WP Texy! jako JSON a přes
shortcode `[wp_texy_config]`. Vznikl pro web wp.krteczek.cz, aby
stránka Nastavení ukazovala skutečné hodnoty z běžící instalace,
ne ruční opis.

- Veřejný, ale nepropagovaný. Žádný WordPress.org, žádná propagace.
- Nic se nezveřejní, dokud to majitel vědomě nezapne v
  Nastavení → WP Texy Config. Vypnuté = JSON vrací 404 a shortcode
  nevypíše nic.
- Jen čtení přes veřejné API `wp_texy_config()`, whitelist polí:
  verze, téma, jazyk, nastavení WP Texy! a syntaxe guest profilu.
  Žádné cesty, klíče ani provozní údaje.
- Vyžaduje WordPress 7.x, PHP 8.4+ a aktivní WP Texy!.

JSON: `GET /wp-json/wp-texy-config/v1/config`

Profily author a trusted zatím nejsou, veřejné API wp-texy je
vyjmenovat neumí a do vnitřních tříd se nesahá.
