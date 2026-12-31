<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F9 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
$l4 = 0;
$l4 = ($__bloodpdfWoff2G0 - 16) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l4;
do {
do {
$t0 = $l0;
if ($t0) { break 1; }
$l0 = 0;
$l3 = ($l4 + 12) & 0xFFFFFFFF;
break 2;
} while (false);
__storeI32($l4 + 12, $l2);
$l0 = __mul32($l0, $l3);
$l3 = ($l4 + 8) & 0xFFFFFFFF;
} while (false);
__storeI32($l3, $l0);
do {
$t1 = __loadI32($l4 + 12);
$l0 = $t1;
$t2 = ($l0 === 0);
if ($t2) { break 1; }
$t3 = __loadI32($l4 + 8);
$l3 = $t3;
$t4 = ($l3 === 0);
if ($t4) { break 1; }
F24::run($l1, $l3, $l0);
} while (false);
$__bloodpdfWoff2G0 = ($l4 + 16) & 0xFFFFFFFF;
}
}
