#!/bin/bash

set -e

for i in catalan spanish english; do
    gs -sDEVICE=pdfwrite -dPDFSETTINGS=/ebook -dPassThroughJPEGImages=false -dNOPAUSE -dBATCH -dSAFER -sOutputFile=cv_josep_sanz_${i}_full.pdf cv_josep_sanz_${i}.pdf
    qpdf --empty --pages cv_josep_sanz_${i}_full.pdf 5-8 -- cv_josep_sanz_${i}_preview.pdf
    rm cv_josep_sanz_${i}.pdf
done
