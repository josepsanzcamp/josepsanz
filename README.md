# www.josepsanz.net

Personal website and CV of Josep Sanz Campderrós.

![](https://raw.githubusercontent.com/josepsanzcamp/josepsanz/master/img/screenshot.png)

## How it works

- Static site served by GitHub Pages, in Catalan, Spanish and English.
- The CV lives in the t2t files of `pdf/`: they are the single source for the PDFs and for the website.
- In the extended CV, repeat the exact job heading (including dates) and use `[experience]` on its own line. The PDF generator inserts the corresponding summary before the additional projects and images. Leave two blank lines after the marker to close the list.
- The website reads the main part of the CV (experience, education, about, languages and keywords) directly from the t2t files at build time, see `html/cv.php`.
- The look follows the Material render of [SaltOS](https://www.saltos.org): the same tokens and blue theme, Atkinson Hyperlegible Next and a subset of Material Symbols.

## Structure

- `html/template.php`: template of the page, rendered once per language.
- `html/lang/*.yaml`: texts of the website that are not part of the CV.
- `html/index.html`, `html/gralla.html`: sources of the language redirect and the gralla redirect.
- `css/site.css`, `js/site.js`: layout and behavior (color mode, priority menu, contact form).
- `lib/`: fonts, icons and Material tokens, each folder has a `sanz.txt` with the recipe to update it.
- `img/`: images of the website, `img/sanz.txt` explains where the SaltOS screenshots come from.
- `pdf/`: t2t sources of the CV, scripts and images to build the PDFs.

## Build

- `make -C html`: builds `index.html` (language redirect), `index.{ca,es,en}.html` and `gralla/index.html`.
- `make -C pdf`: builds the PDFs of the CV.

Tools: PHP with the yaml extension, [minify](https://github.com/tdewolff/minify), [terser](https://github.com/terser/terser), txt2tags, pdflatex, ghostscript and qpdf.
