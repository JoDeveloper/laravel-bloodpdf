<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F130 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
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
$t0 = __loadI328U($l0 + 3201);
$l3 = $t0;
$l4 = (int)(($l3 !== 0));
$t1 = __loadI6432U($l0 + 2904);
$l5 = $t1;
$t2 = __loadI32($l0 + 820);
$l6 = $t2;
do {
$t3 = __loadI328U($l0 + 3202);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
$t5 = $l6;
if ($t5) { break 1; }
$l7 = 4294967295;
do {
$t6 = __loadI32($l0 + 940);
$l4 = $t6;
$t7 = ($l4 > 32);
if ($t7) { break 1; }
$l7 = 4294967295;
$t8 = __loadI32($l0 + 948);
$l8 = $t8;
$t9 = __loadI32($l0 + 944);
$l9 = $t9;
$t10 = __ltu64($l2, (__add64($l8, $l9)));
if ($t10) { break 1; }
$l7 = 4294967295;
$t11 = $l4 & 7;
if ($t11) { break 1; }
do {
$t12 = __loadI32($l0 + 2828);
$l10 = $t12;
$l4 = $l4 >> (3 & 31);
$t13 = ($l10 < $l4);
if ($t13) { break 1; }
$l7 = 4294967295;
$l4 = ($l10 - $l4) & 0xFFFFFFFF;
$t14 = ($l4 >= $l8);
if ($t14) { break 2; }
$l7 = 4294967295;
$l4 = ($l9 + $l4) & 0xFFFFFFFF;
$t15 = ($l4 >= $l2);
if ($t15) { break 2; }
$t16 = __loadI328U((($l1 + $l4) & 0xFFFFFFFF));
$l7 = $t16;
break 2;
} while (false);
$t17 = __loadI32($l0 + 936);
$l7 = ($t17 >> ((($l10 << (3 & 31)) & 0xFFFFFFFF) & 31)) & 255;
} while (false);
$l4 = ((int)(($l3 !== 0))) | (((int)(($l7 !== 4294967295))) & ((int)((($l7 & 3) === 3))));
} while (false);
$l11 = 1 << ($l5 & 63);
$t18 = __loadI32($l0 + 2792);
$l3 = $t18;
do {
do {
do {
$t19 = __loadI32($l0 + 2780);
$l7 = $t19;
$t20 = $l7;
if ($t20) { break 1; }
$l5 = 32;
$t21 = $l4;
if ($t21) { break 3; }
$t22 = __loadI32($l0 + 2796);
$l2 = $t22;
$t23 = $l2;
if ($t23) { break 2; }
$l5 = ($l3) ? 32 : 1024;
break 3;
} while (false);
$l5 = __s32($l7);
break 2;
} while (false);
$l5 = ((($l2 > 32)) ? $l2 : 32);
} while (false);
do {
$t24 = ($l11 === (__s32($l7)));
if ($t24) { break 1; }
$t25 = __loadI328U($l0 + 3203);
$t26 = $t25 & 255;
if ($t26) { break 1; }
$t27 = __loadI32($l0 + 2768);
$t28 = __loadI6432S($l0 + 2828);
$l12 = __add64((__s32((($l6) ? $t27 : 0))), $t28);
$l5 = (($l5 > $l12)) ? $l5 : $l12;
do {
$t29 = __loadI32($l0 + 2800);
$l2 = $t29;
$t30 = (($l4 | ((int)(($l2 === 0)))) === 1);
if ($t30) { break 1; }
$l13 = $l2;
$l12 = $l12 << (2 & 63);
$l12 = (($l13 < $l12)) ? $l13 : $l12;
$l5 = (($l5 > $l12)) ? $l5 : $l12;
} while (false);
$t31 = __loadI328U($l0 + 2933);
$l6 = $t31;
do {
do {
do {
$t32 = $l3;
if ($t32) { break 1; }
$t33 = (($l6 & 1) === 0);
if ($t33) { break 3; }
break 2;
} while (false);
$t34 = (($l6 & 1) === 0);
if ($t34) { break 2; }
$t35 = (($l4 | ((int)(__ltu64($l3, (__add64($l11, 566)))))) === 0);
if ($t35) { break 2; }
} while (false);
$l13 = (($l5 > 1)) ? $l5 : 1;
$l5 = $l11;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$l12 = $l5;
$l5 = $l12 >> (1 & 63);
$t36 = ($l5 >= $l13);
if ($t36) { continue 1; }
break;
}
do {
$t37 = __loadI32($l0 + 2796);
$t38 = (($l4 | (((int)((($t37 | $l2) !== 0))) | ((int)(($l7 === 0))))) === 0);
if ($t38) { break 1; }
$l11 = $l12;
break 2;
} while (false);
$l11 = ((($l12 << (1 & 63)) < $l11)) ? $l12 : $l11;
} while (false);
__storeI32($l0 + 2788, (__ltu64((__add64($l11, -1)), 2147483647)) ? (($l11 & 0xFFFFFFFF)) : 0);
} while (false);
}
}
