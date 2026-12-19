#!/usr/bin/php
<?php
require_once __DIR__ . '/experience.php';

$files = glob("*.t2t");
//~ $files = array("cv_josep_sanz_spanish.t2t");
foreach ($files as $file) {
    // GENERATE PDF
    $file = str_replace(".t2t", "", $file);
    $source = expand_experience(file_get_contents("$file.t2t"));
    $input = popen("txt2tags --toc -t tex -i - -o " . escapeshellarg("$file.tex"), "w");
    fwrite($input, $source);
    if (pclose($input) !== 0) {
        throw new RuntimeException("Could not convert $file.t2t");
    }
    $buffer = file_get_contents("${file}.tex");
    $buffer = explode("\n", $buffer);
    $buffer0 = array_slice($buffer, 0, 5);
    $buffer0 = str_replace("\\documentclass{article}", "\\documentclass[a4paper]{article}", $buffer0);
    $buffer0 = str_replace("\\usepackage[urlcolor=blue,colorlinks=true]{hyperref}", "\\usepackage[urlcolor=myblue,colorlinks=true,linkcolor=myblue]{hyperref}", $buffer0);
    $babel = "english";
    if (strpos($file, "spanish") !== false) {
        $babel = "spanish";
    }
    if (strpos($file, "english") !== false) {
        $babel = "english";
    }
    if (strpos($file, "catalan") !== false) {
        $babel = "catalan";
    }
    $buffer1 = array(
        "\\usepackage[sfdefault]{atkinson}",
        "\\usepackage[T1]{fontenc}",
        "\\usepackage[$babel]{babel}",
        "\\usepackage{ucs}",
        //~ "\\usepackage[utf8x]{inputenc}",
        "\\usepackage{eurosym}",
        "\\usepackage{listings}",
        "\\usepackage{xcolor}",
        "\\usepackage{float}",
        "\\lstset{language=xml, frame=single, frameround=tttt, xleftmargin=10mm, framexleftmargin=10mm, numbers=left, basicstyle=\\scriptsize\\ttfamily\\color{myblue}, breaklines=true, aboveskip=\\bigskipamount, belowskip=\\bigskipamount, numberstyle=\\scriptsize\\ttfamily\\color{myblue}}",
        "\\newcommand\\mynewpage{\\clearpage\\ifodd\\value{page}\\else\\hbox{}\\newpage\\fi}",
        "\\def\\htmladdnormallink#1#2{\\href{#2}{#1}}",
        "\\usepackage{cv}",
        ""
    );
    $buffer2 = array_slice($buffer, 5);
    $buffer2 = str_replace("\\usepackage[urlcolor=blue,colorlinks=true]{hyperref}", "\\usepackage[urlcolor=myblue,colorlinks=true,linkcolor=myblue]{hyperref}", $buffer2);
    $buffer2 = str_replace("\\begin{verbatim}", "\\begin{lstlisting}", $buffer2);
    $buffer2 = str_replace("\\end{verbatim}", "\\end{lstlisting}", $buffer2);
    $buffer2 = str_replace("\t", str_repeat(" ", 4), $buffer2);
    $buffer2 = str_replace("[newpage]", "\\cvannex", $buffer2);
    $buffer2 = str_replace("[newpage2]", "\\mynewpage", $buffer2);
    $buffer2 = str_replace("\\maketitle", "\\maketitle\n\\thispagestyle{empty}\n\\pagenumbering{roman}", $buffer2);
    $buffer2 = str_replace("\\tableofcontents", "\\cvcontents", $buffer2);
    $section = 0;
    $job = 0;
    $firstContact = true;
    foreach ($buffer2 as $key => $val) {
        $breakPage = false;
        if (str_starts_with($val, '\section{')) {
            if ($section === 1) {
                $buffer2[$key - 1] = "\\par\\endgroup\n" . $buffer2[$key - 1];
            }
            $section++;
            $buffer2[$key] = str_replace('\section{', '\cvheading{', $val);
            $breakPage = $section === 6;
        }
        if ($section === 1) {
            if ($val === '\begin{compactitem}' || $val === '\end{compactitem}') {
                $buffer2[$key] = '';
            } elseif (str_starts_with($val, '\item ')) {
                $text = substr($val, 6);
                $buffer2[$key] = $firstContact ? '\cvname{' . rtrim($text, '.') . '}' : $text . '\par';
                $firstContact = false;
            }
        }
        if ($section === 3 && str_starts_with($val, '\subsection{')) {
            $job++;
            $breakPage = in_array($job, [4, 9]);
            $title = substr($val, strlen('\subsection{'), -1);
            // Preserve the full heading in the contents and keep role notes with the company.
            if (!preg_match('/^(.*) \((.*?\d{4}(?:-\d{4})?)(.*?)\)$/', $title, $parts)) {
                throw new RuntimeException("Missing job dates: $title");
            }
            $company = $parts[1] . ($parts[3] ? ' (' . trim($parts[3]) . ')' : '');
            $buffer2[$key] = "\\cvjob{{$title}}{{$parts[2]}}{{$company}}";
        }
        if ($breakPage) {
            // The preceding line is the txt2tags hyperlink target.
            $buffer2[$key - 1] = "\\clearpage\n" . $buffer2[$key - 1];
        }
        if ($section === 3 && $val === '\end{compactitem}') {
            $buffer2[$key] .= '\cvendjob';
        }
        if ($section === 6) {
            if ($val === '\begin{compactitem}' || $val === '\end{compactitem}') {
                $buffer2[$key] = '';
            } elseif (str_starts_with($val, '\item ')) {
                [$label, $items] = explode(': ', substr($val, 6), 2);
                $buffer2[$key] = "\\cvskill{" . $label . "}{" . $items . "}";
            }
        }
        if (strpos($val, "\\author{") !== false) {
            $buffer2[$key] = str_replace("|", "\\\\\n", $val);
        }
    }
    $buffer2 = str_replace("[beginleft]", "\\cvprofile\\noindent\\begin{minipage}{0.79\\textwidth}", $buffer2);
    $buffer2 = str_replace("[endleft]", "\\end{minipage}", $buffer2);
    $buffer2 = str_replace("[beginright]", "\\begin{minipage}{0.20\\textwidth}", $buffer2);
    $buffer2 = str_replace("[endright]", "\\end{minipage}\\cvintro", $buffer2);
    $buffer = array_merge($buffer0, $buffer1, $buffer2);
    $buffer = implode("\n", $buffer);
    // FIX FOR THE IMAGE POSITION
    $pos = strpos($buffer, "\\includegraphics{");
    while ($pos !== false) {
        $pos2 = strpos($buffer, "}", $pos);
        $data = substr($buffer, $pos + 17, $pos2 - $pos - 17);
        $latex = "\\includegraphics[width=0.95\\textwidth]{" . $data . "}";
        if (isset($removeimages) && $removeimages) {
            $latex = "";
        }
        $buffer = substr_replace($buffer, $latex, $pos, $pos2 - $pos + 1);
        $pos = strpos($buffer, "\\includegraphics{", $pos);
    }
    // CONTINUE
    file_put_contents("${file}.tex", $buffer);
    for ($i = 0; $i < 3; $i++) {
        exec("pdflatex -interaction batchmode ${file}.tex");
    }
    $exts = array("aux","log","out","toc","tex");
    foreach ($exts as $ext) {
        unlink("${file}.${ext}");
    }
    // GENERATE HTML
    //~ exec("txt2tags --no-headers -t xhtml -i ${file}.t2t -o ${file}.html");
    // GENERATE MARKDOWN
    //~ exec("pandoc -s -f html -t markdown_strict -o ${file}.md ${file}.html");
    // GENATE IMAGES
    //~ exec("pdftoppm -r 150 -png ${file}.pdf ${file}");
}
