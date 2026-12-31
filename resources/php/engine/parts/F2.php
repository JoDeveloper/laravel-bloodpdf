<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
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
$l13 = 0;
$l14 = 0;
$l2 = 0;
do {
$t0 = ($l1 > 1073741824);
if ($t0) { break 1; }
$t1 = ((__popcnt($l1)) !== 1);
if ($t1) { break 1; }
$l0 = (($l0 > 1)) ? $l0 : 1;
$l3 = (($l1 > 16)) ? $l1 : 16;
$l1 = ($l0 + $l3) & 0xFFFFFFFF;
$t2 = ($l1 < $l0);
if ($t2) { break 1; }
$t3 = (__s32($l1) < __s32(0));
if ($t3) { break 1; }
$t4 = __loadI64(0 + 433064);
$l4 = (($l0 + 15) & 0xFFFFFFFF) & 4294967280;
$l5 = ($l4 + 16) & 0xFFFFFFFF;
$l1 = __clz32($l5);
$l6 = $t4 & (-1 << (((((((($l5 >> (((30 - $l1) & 0xFFFFFFFF) & 31)) & 1) - (($l1 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 52) & 0xFFFFFFFF)) & 63));
$l7 = $l3;
$l8 = __add64($l7, 15);
$l9 = __sub64(0, $l7);
$l10 = $l4;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l6 === 0);
if ($t5) { break 2; }
$l1 = ((((((__ctz64($l6)) & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + 432844) & 0xFFFFFFFF;
$l2 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l2 > 63);
if ($t6) { break 2; }
$t7 = __loadI32($l1);
$l1 = $t7;
$t8 = ($l1 === 0);
if ($t8) { break 2; }
do {
$t9 = __loadI32($l1);
$l0 = $t9 & 4294967280;
$t10 = ($l0 < $l5);
if ($t10) { break 1; }
$l7 = $l1;
$l11 = (__add64($l8, $l7)) & $l9;
$t11 = !__ltu64((__add64($l0, $l7)), (__add64($l11, $l10)));
if ($t11) { break 4; }
} while (false);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l1 = ($l1 + 20) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l6 = (__add64($l6, -1)) & $l6;
continue 2;
} while (false);
break;
}
F3::run($l1, $l0);
$l0 = ($l0 + $l1) & 0xFFFFFFFF;
break 2;
} while (false);
$l2 = 0;
$t12 = __loadI32(0 + 432836);
$l3 = $t12;
$l0 = $l3;
do {
$t13 = $l3;
if ($t13) { break 1; }
$l7 = (__add64(((((437392 > 16)) ? 437392 : 16)), 15)) & 8589934576;
$t14 = __ltu64(4294967280, $l7);
if ($t14) { break 3; }
$l0 = ($l7 & 0xFFFFFFFF);
} while (false);
do {
$t15 = __loadI32(0 + 432840);
$l5 = $t15;
$l1 = ($l5) ? $l5 : $l0;
$l11 = (__add64($l8, $l1)) & $l9;
$l8 = __add64($l11, $l10);
$l7 = $l0;
$t16 = !__ltu64($l7, $l8);
if ($t16) { break 1; }
$l2 = 0;
$l7 = $l8;
$t17 = F4::run($l8);
$t18 = (($t17 & 1) === 0);
if ($t18) { break 3; }
} while (false);
do {
$t19 = $l3;
if ($t19) { break 1; }
__storeI32(0 + 432832, $l0);
} while (false);
do {
$t20 = ($l5 === 0);
if ($t20) { break 1; }
F3::run($l5, ($l0 - $l5) & 0xFFFFFFFF);
} while (false);
$l0 = ($l7 & 0xFFFFFFFF);
__storeI32(0 + 432836, $l0);
__storeI32(0 + 432840, 0);
} while (false);
$l2 = ($l11 & 0xFFFFFFFF);
$l5 = ($l2 + 4294967280) & 0xFFFFFFFF;
$l3 = ($l5 - $l1) & 0xFFFFFFFF;
$l12 = (int)(($l3 > 31));
$l13 = ($l12) ? $l5 : $l1;
$l4 = ($l4 + $l2) & 0xFFFFFFFF;
$l14 = ($l0 - $l4) & 0xFFFFFFFF;
__storeI32($l13, ((((($l14 > 31)) ? $l4 : $l0) - $l13) & 0xFFFFFFFF) | (($l12) ? 1 : 3));
do {
do {
$t21 = ($l3 !== 16);
if ($t21) { break 1; }
__storeI32($l13 + 12, 0);
__storeI32($l5 + 12, 1110589772);
__storeI32($l5, 4);
break 2;
} while (false);
__storeI32($l5 + 12, 1110589772);
$t22 = ($l3 < 32);
if ($t22) { break 1; }
F5::run($l1, $l3);
} while (false);
do {
$t23 = ($l14 < 32);
if ($t23) { break 1; }
F5::run($l4, $l14);
$s0 = $l2;
return $s0;
} while (false);
do {
$t24 = __loadI32(0 + 432836);
$t25 = ($l0 !== $t24);
if ($t25) { break 1; }
__storeI32(0 + 432840, 0);
$s0 = $l2;
return $s0;
} while (false);
$t26 = __loadI32($l0);
__storeI32($l0, $t26 | 2);
} while (false);
return $l2;
}
}
