<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F40 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l8 = ($__bloodpdfWoff2G0 - 16) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l8;
do {
do {
$l9 = $l4 & 2147483647;
$t0 = ($l2 <= $l9);
if ($t0) { break 1; }
$l3 = ($l3 - $l5) & 0xFFFFFFFF;
do {
$t1 = (__s32($l5) < __s32(0));
if ($t1) { break 1; }
$t2 = (__s32($l6) <= __s32(15));
if ($t2) { break 1; }
$t3 = (__s32($l5) < __s32($l7));
if ($t3) { break 1; }
$t4 = (__s32($l3) < __s32(1));
if ($t4) { break 1; }
$t5 = (__s32($l7) < __s32(1));
if ($t5) { break 1; }
$t6 = ($l2 < $l5);
if ($t6) { break 1; }
$l10 = (($l6 < $l3)) ? $l6 : $l3;
$t7 = ($l10 > (($l2 - $l5) & 0xFFFFFFFF));
if ($t7) { break 1; }
do {
do {
do {
$l4 = (($l7 < $l10)) ? $l7 : $l10;
$t8 = ($l5 > (($l2 - $l4) & 0xFFFFFFFF));
if ($t8) { break 1; }
$l11 = ($l1 + $l5) & 0xFFFFFFFF;
do {
$t9 = ($l4 === 0);
if ($t9) { break 1; }
__copy($__bloodpdfWoff2M, $l11, ($l1 + (($l5 - $l7) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l4);
} while (false);
do {
$t10 = ($l7 >= $l10);
if ($t10) { break 1; }
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$l12 = ($l10 - $l4) & 0xFFFFFFFF;
$l12 = (($l4 < $l12)) ? $l4 : $l12;
$l13 = ($l12 + $l5) & 0xFFFFFFFF;
$t11 = ($l13 > $l2);
if ($t11) { break 4; }
$l13 = ($l4 + $l5) & 0xFFFFFFFF;
$t12 = ($l13 > (($l2 - $l12) & 0xFFFFFFFF));
if ($t12) { break 5; }
do {
$t13 = ($l12 === 0);
if ($t13) { break 1; }
__copy($__bloodpdfWoff2M, ($l1 + $l13) & 0xFFFFFFFF, $l11, $l12);
} while (false);
$l4 = ($l12 + $l4) & 0xFFFFFFFF;
$t14 = ($l4 < $l10);
if ($t14) { continue 1; }
break;
}
} while (false);
$l6 = ($l6 - $l10) & 0xFFFFFFFF;
$l5 = ($l10 + $l5) & 0xFFFFFFFF;
$l3 = ($l3 - $l10) & 0xFFFFFFFF;
$t15 = $l3;
if ($t15) { break 4; }
$l12 = 1;
break 6;
} while (false);
F32::run(1050672, 43, 1052240);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l8 + 12, $l13);
__storeI32($l8 + 8, $l13);
__storeI32($l8 + 4, 0);
F41::run(($l8 + 4) & 0xFFFFFFFF, $l2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F32::run(1050672, 43, 1052256);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = (0 - $l7) & 0xFFFFFFFF;
$l4 = $l6;
$l13 = ($l4 - $l3) & 0xFFFFFFFF;
$l6 = $l4 & ((__s32($l4) >> (31 & 31)) & 0xFFFFFFFF);
do {
do {
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t16 = (__s32($l4) < __s32(1));
if ($t16) { break 4; }
$l12 = (($l7 + $l5) & 0xFFFFFFFF) & $l9;
$t17 = ($l12 >= $l2);
if ($t17) { break 2; }
$l10 = $l5 & $l9;
$t18 = ($l10 >= $l2);
if ($t18) { break 3; }
$t19 = __loadI328U((($l1 + $l12) & 0xFFFFFFFF));
__storeI328((($l1 + $l10) & 0xFFFFFFFF), $t19);
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l12 = 1;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t20 = $l3;
if ($t20) { continue 1; }
break;
}
$l6 = $l13;
break 4;
} while (false);
F37::run($l12, $l2, 1051168);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F37::run($l10, $l2, 1051184);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = 0;
} while (false);
__storeI328($l0 + 8, $l12);
__storeI32($l0 + 4, $l6);
__storeI32($l0, $l5);
$__bloodpdfWoff2G0 = ($l8 + 16) & 0xFFFFFFFF;
}
}
