#!/bin/bash

for i in catalan spanish english; do
    gs -sDEVICE=pdfwrite -dPDFSETTINGS=/ebook -dPassThroughJPEGImages=false -dNOPAUSE -dBATCH -dSAFER -sOutputFile=cv_josep_sanz_${i}_full.pdf cv_josep_sanz_${i}.pdf
    rm cv_josep_sanz_${i}.pdf
done
