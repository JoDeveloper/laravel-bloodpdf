<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1323 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l6 = ($__bloodpdfEngineG0 - 288) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F872::run(($l6 + 8) & 0xFFFFFFFF, $l2, $l3, $l4, $l5);
$t0 = __loadF64($l6 + 16);
$l3 = $t0;
do {
do {
$t1 = __loadF64($l6 + 8);
$l7 = $t1;
$t2 = ($l7 != (0.0));
if ($t2) { break 1; }
$t3 = ($l3 == (0.0));
if ($t3) { break 2; }
} while (false);
$t4 = __loadI64($l0 + 8);
$l8 = $t4;
$l9 = __sub64($l8, $l1);
$l9 = (__ltu64($l8, $l9)) ? 0 : $l9;
$l5 = __mul32((($l1 & 0xFFFFFFFF)), 352);
$t5 = __loadI64($l0 + 16);
$l1 = $t5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l9 === 0);
if ($t6) { break 2; }
$t7 = __loadI32($l0);
$l10 = $t7;
$t8 = __loadF64((((($l10 + $l5) & 0xFFFFFFFF) + 296) & 0xFFFFFFFF));
$l4 = $l7 + $t8;
do {
$t9 = ($l1 !== 0);
if ($t9) { break 1; }
__storeI64($l6 + 280, 0);
__storeI64($l6 + 272, $l8);
__storeI32($l6 + 268, 0);
__storeI32($l6 + 264, $l10);
F1135::run(($l6 + 264) & 0xFFFFFFFF, $l8, $l8, 2959237383);
$t10 = __loadI32($l6 + 264);
$l10 = $t10;
$t11 = __loadI64($l6 + 272);
$l8 = $t11;
$t12 = __loadI64($l6 + 280);
$l1 = $t12;
__storeI64($l0 + 16, $l1);
__storeI64($l0 + 8, $l8);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l10);
} while (false);
$l2 = ($l10 + $l5) & 0xFFFFFFFF;
__storeF64((($l2 + 296) & 0xFFFFFFFF), $l4);
$l11 = ($l2 + 304) & 0xFFFFFFFF;
$t13 = __loadF64($l11);
__storeF64($l11, $l3 + $t13);
do {
$t14 = __loadI328U($l2);
$t15 = ($t14 !== 6);
if ($t15) { break 1; }
$t16 = __loadI32((($l2 + 8) & 0xFFFFFFFF));
F169::run(($l6 + 24) & 0xFFFFFFFF, $t16);
$t17 = __loadF64($l6 + 232);
__storeF64($l6 + 232, $l7 + $t17);
$t18 = __loadF64($l6 + 240);
__storeF64($l6 + 240, $l3 + $t18);
$t19 = F1143::run(($l6 + 24) & 0xFFFFFFFF);
$l11 = $t19;
do {
$t20 = (((int)(($l1 === 0))) === 0);
if ($t20) { break 1; }
__storeI64($l6 + 280, 0);
__storeI64($l6 + 272, $l8);
__storeI32($l6 + 268, 0);
__storeI32($l6 + 264, $l10);
F1135::run(($l6 + 264) & 0xFFFFFFFF, $l8, $l8, 2959237383);
$t21 = __loadI32($l6 + 264);
$l10 = $t21;
$t22 = __loadI64($l6 + 272);
$l8 = $t22;
$t23 = __loadI64($l6 + 280);
$l1 = $t23;
__storeI64($l0 + 16, $l1);
__storeI64($l0 + 8, $l8);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l10);
} while (false);
do {
do {
$l2 = ($l10 + $l5) & 0xFFFFFFFF;
$t24 = __loadI328U($l2);
$l10 = $t24;
$t25 = ($l10 > 7);
if ($t25) { break 1; }
$t26 = ((1 << ($l10 & 31)) & 0xFFFFFFFF) & 180;
if ($t26) { break 2; }
} while (false);
F1136::run($l2);
} while (false);
__storeI328($l2, 6);
__storeI32((($l2 + 8) & 0xFFFFFFFF), $l11);
} while (false);
$l9 = __add64($l9, -1);
$l5 = ($l5 + 352) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l6 + 288) & 0xFFFFFFFF;
}
}
