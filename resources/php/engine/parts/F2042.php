<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2042 {
public static function run($l0, $l1) {
do {
$t0 = ($l1 <= 127);
if ($t0) { break 1; }
do {
$t1 = ($l1 > 2047);
if ($t1) { break 1; }
F228::run($l0, ($l1 >> (6 & 31)) | 4294967232);
$l1 = ($l1 & 63) | 4294967168;
break 2;
} while (false);
F228::run($l0, ($l1 >> (12 & 31)) | 4294967264);
F228::run($l0, (($l1 >> (6 & 31)) & 63) | 4294967168);
$l1 = ($l1 & 63) | 4294967168;
} while (false);
F228::run($l0, $l1);
}
}
