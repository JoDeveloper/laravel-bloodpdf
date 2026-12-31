<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F55 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__bloodpdfWoff2G0 - 16) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l4;
$l5 = 1;
do {
$t0 = __loadI32($l1);
$l6 = $t0;
$t1 = (__s32($l6) < __s32(1));
if ($t1) { break 1; }
do {
$t2 = __loadI32($l0 + 4);
$l5 = $t2 >> (3 & 31);
$t3 = ($l5 === 0);
if ($t3) { break 1; }
$l5 = (($l5 < $l6)) ? $l5 : $l6;
F56::run($l4, 16, $l0, $l5, $l2, $l3);
$l6 = ($l6 - $l5) & 0xFFFFFFFF;
__storeI32($l1, $l6);
} while (false);
do {
$t4 = __loadI32($l0 + 12);
$l3 = $t4;
$l5 = (($l6 < $l3)) ? $l6 : $l3;
$t5 = ($l5 === 0);
if ($t5) { break 1; }
$t6 = __loadI32($l0 + 8);
__storeI32($l0 + 8, ($t6 + $l5) & 0xFFFFFFFF);
do {
$t7 = __loadI32($l0 + 4);
$l2 = $t7;
$t8 = ($l2 > 31);
if ($t8) { break 1; }
$t9 = __loadI32($l0);
__storeI32($l0, $t9 & (((4294967295 << ($l2 & 31)) & 0xFFFFFFFF) ^ 4294967295));
} while (false);
$l6 = ($l6 - $l5) & 0xFFFFFFFF;
__storeI32($l1, $l6);
__storeI32($l0 + 12, ($l3 - $l5) & 0xFFFFFFFF);
} while (false);
$l5 = ($l6) ? 2 : 1;
} while (false);
$__bloodpdfWoff2G0 = ($l4 + 16) & 0xFFFFFFFF;
return $l5;
}
}
