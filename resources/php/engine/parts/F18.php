<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F18 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l2 = 0;
do {
do {
do {
$t0 = (__s32($l1) < __s32(0));
if ($t0) { break 1; }
do {
$t1 = $l0;
if ($t1) { break 1; }
$t2 = F2::run($l1, 16);
$s0 = $t2;
return $s0;
} while (false);
$t3 = F8::run($l0);
$l3 = $t3;
$t4 = ($l3 === 0);
if ($t4) { break 2; }
$t5 = __loadI32($l3);
$l4 = $t5;
$l5 = $l4 & 4294967280;
$l6 = ($l0 - $l3) & 0xFFFFFFFF;
$l7 = ($l5 - $l6) & 0xFFFFFFFF;
do {
$t6 = ($l1 === 0);
if ($t6) { break 1; }
$t7 = ($l1 > 2147483631);
if ($t7) { break 2; }
$l8 = $l4 & 3;
$l9 = (($l1 + 15) & 0xFFFFFFFF) & 2147483632;
$l4 = ($l6 + $l9) & 0xFFFFFFFF;
do {
$t8 = ($l1 > $l7);
if ($t8) { break 1; }
$l1 = ($l5 - $l4) & 0xFFFFFFFF;
$t9 = ($l1 < 32);
if ($t9) { break 5; }
__storeI32($l3, $l8 | $l4);
$l2 = ($l9 + $l0) & 0xFFFFFFFF;
do {
$l3 = ($l5 + $l3) & 0xFFFFFFFF;
$t10 = __loadI32(0 + 432836);
$t11 = ($l3 >= $t10);
if ($t11) { break 1; }
$t12 = __loadI32($l3);
$l7 = $t12;
$t13 = $l7 & 1;
if ($t13) { break 1; }
$l7 = $l7 & 4294967280;
F3::run($l3, $l7);
$l1 = ($l7 + $l1) & 0xFFFFFFFF;
} while (false);
F5::run($l2, $l1);
break 5;
} while (false);
$l6 = 0;
do {
$l10 = ($l5 + $l3) & 0xFFFFFFFF;
$t14 = __loadI32(0 + 432836);
$l11 = $t14;
$t15 = ($l10 >= $l11);
if ($t15) { break 1; }
$t16 = __loadI32($l10);
$l6 = $t16;
$l6 = ($l6 & 1) ? 0 : ($l6 & 4294967280);
} while (false);
do {
$l5 = ($l6 + $l5) & 0xFFFFFFFF;
$t17 = ($l5 < $l4);
if ($t17) { break 1; }
F3::run($l10, $l6);
do {
$l1 = ($l5 - $l4) & 0xFFFFFFFF;
$t18 = ($l1 < 32);
if ($t18) { break 1; }
__storeI32($l3, $l8 | $l4);
F5::run(($l9 + $l0) & 0xFFFFFFFF, $l1);
break 6;
} while (false);
__storeI32($l3, $l5 | $l8);
do {
$l1 = ($l5 + $l3) & 0xFFFFFFFF;
$t19 = __loadI32(0 + 432836);
$t20 = ($l1 !== $t19);
if ($t20) { break 1; }
__storeI32(0 + 432840, 0);
break 6;
} while (false);
$t21 = __loadI32($l1);
__storeI32($l1, $t21 | 2);
break 5;
} while (false);
$t22 = ((($l5 + $l3) & 0xFFFFFFFF) !== $l11);
if ($t22) { break 1; }
$l12 = __add64($l4, $l3);
$t23 = F4::run($l12);
$t24 = (($t23 & 1) === 0);
if ($t24) { break 1; }
do {
$t25 = ($l6 === 0);
if ($t25) { break 1; }
F3::run($l10, $l6);
} while (false);
__storeI6432(0 + 432836, $l12);
__storeI32(0 + 432840, 0);
__storeI32($l3, $l8 | $l4);
break 4;
} while (false);
$t26 = F2::run($l1, 16);
$l3 = $t26;
$t27 = ($l3 === 0);
if ($t27) { break 1; }
do {
$l1 = (($l7 < $l1)) ? $l7 : $l1;
$t28 = ($l1 === 0);
if ($t28) { break 1; }
$t29 = ($l1 === 0);
if ($t29) { break 1; }
__copy($__bloodpdfEngineM, $l3, $l0, $l1);
} while (false);
F7::run($l0);
$l2 = $l3;
} while (false);
$s0 = $l2;
return $s0;
} while (false);
F9::run(309780);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l0;
}
}
