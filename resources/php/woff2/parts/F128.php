<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F128 {
public static function run($l0, $l1) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l2 = ($__bloodpdfWoff2G0 - 32) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l2;
$t0 = __loadI32($l0 + 820);
$l3 = $t0;
$l4 = 1;
do {
do {
$t1 = __loadI32($l0 + 2780);
$t2 = __loadI32($l0 + 2788);
$l5 = $t2;
$t3 = ($t1 !== $l5);
if ($t3) { break 1; }
$t4 = $l3;
if ($t4) { break 2; }
} while (false);
$l4 = 4294967265;
$t5 = (__s32($l5) < __s32(2));
if ($t5) { break 1; }
$l6 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t6 = $l5 & $l6;
if ($t6) { break 1; }
$t7 = __loadI32($l0 + 2768);
$l7 = $t7;
$t8 = ($l7 > $l5);
if ($t8) { break 1; }
$t9 = ($l7 > $l3);
if ($t9) { break 1; }
$t10 = __loadI64($l0 + 976);
$t11 = ($t10 !== 0);
if ($t11) { break 1; }
$t12 = __loadI32($l0 + 816);
$l8 = $t12;
$l9 = ($l5 + 566) & 0xFFFFFFFF;
F58::run(($l2 + 20) & 0xFFFFFFFF, $l9);
F64::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 20) & 0xFFFFFFFF);
$t13 = __loadI32($l2 + 8);
$l4 = $t13;
do {
$t14 = __loadI32($l2 + 12);
$l10 = $t14;
$t15 = ($l10 < $l9);
if ($t15) { break 1; }
__storeI328((($l4 + $l6) & 0xFFFFFFFF), 0);
__storeI328((((($l4 + $l5) & 0xFFFFFFFF) + 4294967294) & 0xFFFFFFFF), 0);
do {
$t16 = ($l7 === 0);
if ($t16) { break 1; }
__copy($__bloodpdfWoff2M, $l4, $l8, $l7);
} while (false);
__storeI32($l0 + 820, $l10);
__storeI32($l0 + 816, $l4);
do {
$t17 = ($l3 === 0);
if ($t17) { break 1; }
F24::run($l8, $l3, 1);
} while (false);
__storeI32($l0 + 2784, $l6);
__storeI32($l0 + 2780, $l5);
$l4 = 1;
break 2;
} while (false);
do {
$t18 = ($l10 === 0);
if ($t18) { break 1; }
F24::run($l4, $l10, 1);
} while (false);
$l4 = $l1;
} while (false);
$__bloodpdfWoff2G0 = ($l2 + 32) & 0xFFFFFFFF;
return $l4;
}
}
