<?php
header('Content-Type: text/plain; charset=utf-8');
echo "REQUEST_URI  = ", $_SERVER['REQUEST_URI']  ?? '(vide)', "\n";
echo "PATH_INFO    = ", $_SERVER['PATH_INFO']    ?? '(vide)', "\n";
echo "SCRIPT_NAME  = ", $_SERVER['SCRIPT_NAME']  ?? '(vide)', "\n";
echo "PHP_SELF     = ", $_SERVER['PHP_SELF']     ?? '(vide)', "\n";
echo "DOCUMENT_ROOT= ", $_SERVER['DOCUMENT_ROOT']?? '(vide)', "\n";
