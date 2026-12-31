<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F119 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l8 = 0;
$l9 = 1;
do {
do {
$t0 = __loadI32($l7 + 2828);
$t1 = (__s32($t0) >= __s32(0));
if ($t1) { break 1; }
$l10 = 4294967287;
break 2;
} while (false);
$l8 = 0;
$l10 = 4294967265;
$t2 = __loadI32($l7 + 2768);
$l11 = $t2;
$t3 = (__s32($l11) < __s32(0));
if ($t3) { break 1; }
$t4 = __loadI32($l7 + 2780);
$l12 = $t4;
$t5 = (__s32($l12) < __s32(1));
if ($t5) { break 1; }
$t6 = __loadI32($l7 + 2784);
$l13 = $t6;
$t7 = (__s32($l13) < __s32(0));
if ($t7) { break 1; }
$t8 = ((($l13 + 1) & 0xFFFFFFFF) !== $l12);
if ($t8) { break 1; }
$t9 = __loadI32($l7 + 820);
$l14 = $t9;
$t10 = ($l12 > $l14);
if ($t10) { break 1; }
$l8 = 0;
$l9 = 1;
$t11 = __loadI64($l7 + 984);
$l15 = $t11;
$l16 = $l13 & (($l15 & 0xFFFFFFFF));
$t12 = __loadI32($l1);
$l17 = $t12;
$l18 = $l17;
$t13 = __loadI64($l7 + 976);
$l19 = $t13;
$l20 = $l12;
$l21 = (int)(($l11 < $l12));
$l22 = __sub64((__add64((__mul64($l19, $l20)), ((($l21) ? $l11 : $l12)))), $l15);
$l23 = (__ltu64($l18, $l22)) ? $l18 : $l22;
$l13 = ($l23 & 0xFFFFFFFF);
$l24 = ($l16 + $l13) & 0xFFFFFFFF;
$t14 = ($l24 < $l16);
if ($t14) { break 1; }
$t15 = ($l24 > $l14);
if ($t15) { break 1; }
$l10 = 4294967276;
$t16 = __loadI32($l4);
$l14 = $t16;
$l24 = ($l14 + $l13) & 0xFFFFFFFF;
$t17 = ($l24 < $l14);
if ($t17) { break 1; }
$t18 = ($l24 > $l3);
if ($t18) { break 1; }
$t19 = __loadI6432U($l7 + 2904);
$l25 = $t19;
$t20 = __loadI32($l7 + 816);
$l9 = ($t20 + $l16) & 0xFFFFFFFF;
do {
$t21 = ($l13 === 0);
if ($t21) { break 1; }
__copy($__bloodpdfWoff2M, ($l2 + $l14) & 0xFFFFFFFF, $l9, $l13);
} while (false);
$l25 = 1 << ($l25 & 63);
__storeI32($l1, ($l17 - $l13) & 0xFFFFFFFF);
__storeI32($l4, $l24);
$l15 = __add64($l23, $l15);
__storeI64($l7 + 984, $l15);
__storeI6432($l5, $l15);
do {
do {
$t22 = __ltu64($l18, $l22);
if ($t22) { break 1; }
$l10 = 1;
$t23 = ($l25 !== $l20);
if ($t23) { break 2; }
$t24 = $l21;
if ($t24) { break 2; }
__storeI328($l7 + 2934, (int)(($l11 !== $l12)));
__storeI64($l7 + 976, __add64($l19, 1));
__storeI32($l7 + 2768, ($l11 - $l12) & 0xFFFFFFFF);
break 2;
} while (false);
$l10 = ($l6) ? 3 : ((($l25 === $l20)) ? 3 : 1);
} while (false);
$l8 = $l13;
} while (false);
__storeI32($l0 + 8, $l8);
__storeI32($l0 + 4, $l9);
__storeI32($l0, $l10);
}
}
