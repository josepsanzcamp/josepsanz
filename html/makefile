
all:
	cat index.html | minify --html > ../index.html
	cat gralla.html | minify --html > ../gralla/index.html
	cat ../lib/atkinson/atkinson.css ../lib/symbols/symbols.css ../lib/material/tokens.css \
		../lib/material/theme.css ../css/site.css | \
		php fixpath.php fonts/AtkinsonHyperlegible atkinson/fonts/AtkinsonHyperlegible | \
		php fixpath.php fonts/symbols symbols/fonts/symbols | \
		minify --css > ../lib/index.min.css
	cat ../js/site.js | terser --compress --mangle > ../lib/index.min.js
	for i in ca es en; do \
		php template.php $$i | php sha384.php | php md5img.php | minify --html > ../index.$$i.html; \
	done
