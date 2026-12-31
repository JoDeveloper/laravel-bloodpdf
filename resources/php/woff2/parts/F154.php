<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F154 {
public static function run($l0) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l1 = 0;
do {
$t0 = __loadI32($l0 + 4);
$l1 = $t0;
$t1 = ($l1 === 0);
if ($t1) { break 1; }
$t2 = __loadI32($l0);
F24::run($t2, ($l1 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
do {
$t3 = __loadI32($l0 + 12);
$l1 = $t3;
$t4 = ($l1 === 0);
if ($t4) { break 1; }
$t5 = __loadI32($l0 + 8);
F24::run($t5, ($l1 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
}
}
