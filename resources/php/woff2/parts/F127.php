<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F127 {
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
$t0 = F128::run($l5, 4294967270);
$l9 = $t0;
$t1 = ($l9 !== 1);
if ($t1) { break 1; }
$l10 = ($l5 + 936) & 0xFFFFFFFF;
$t2 = __loadI328U($l5 + 3193);
$l9 = $t2;
do {
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
do {
$t3 = (($l9 & 1) === 0);
if ($t3) { break 1; }
F119::run(($l8 + 4) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, 0, $l5);
$t4 = __loadI32($l8 + 4);
$l9 = $t4;
$t5 = ($l9 !== 1);
if ($t5) { break 5; }
$l9 = 0;
$t6 = __loadI32($l5 + 2780);
$t7 = __loadI32($l5 + 2904);
$t8 = ($t6 !== ((1 << ($t7 & 31)) & 0xFFFFFFFF));
if ($t8) { break 2; }
$t9 = __loadI32($l5 + 2772);
__storeI32($l5 + 2776, $t9);
break 2;
} while (false);
$t10 = __loadI32($l5 + 820);
$l11 = $t10;
$t11 = __loadI32($l5 + 2768);
$l9 = $t11;
$t12 = ($l11 < $l9);
if ($t12) { break 5; }
$t13 = __loadI32($l5 + 816);
$t14 = __loadI32($l5 + 940);
$t15 = __loadI32($l5 + 948);
$t16 = ($l11 - $l9) & 0xFFFFFFFF;
$l11 = (($t14 >> (3 & 31)) + $t15) & 0xFFFFFFFF;
$t17 = __loadI32($l5 + 2828);
$l12 = $t17;
$l11 = (($l11 < $l12)) ? $l11 : $l12;
$t18 = __loadI32($l5 + 2780);
$t19 = ($t13 + $l9) & 0xFFFFFFFF;
$l9 = ($t18 - $l9) & 0xFFFFFFFF;
$l11 = (($l11 < $l9)) ? $l11 : $l9;
F56::run($t19, $t16, $l10, $l11, $l6, $l7);
$t20 = __loadI32($l5 + 2768);
$l12 = ($t20 + $l11) & 0xFFFFFFFF;
__storeI32($l5 + 2768, $l12);
$t21 = __loadI32($l5 + 2828);
$l13 = $t21;
__storeI32($l5 + 2828, ($l13 - $l11) & 0xFFFFFFFF);
$l9 = 1;
$t22 = __loadI32($l5 + 2904);
$t23 = (__s32($l12) < __s32(((1 << ($t22 & 31)) & 0xFFFFFFFF)));
if ($t23) { break 3; }
} while (false);
__storeI328($l5 + 3193, $l9);
continue 1;
}
} while (false);
$l9 = (($l13 === $l11)) ? 1 : 2;
} while (false);
$__bloodpdfWoff2G0 = ($l8 + 16) & 0xFFFFFFFF;
$s0 = $l9;
return $s0;
} while (false);
F23::run($l9, $l11, $l11, 1188588);
throw new \RuntimeException('wasm trap: unreachable');
}
}
