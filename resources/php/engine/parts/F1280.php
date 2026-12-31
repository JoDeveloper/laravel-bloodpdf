<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1280 {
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
$l12 = 0;
$l6 = ($__bloodpdfEngineG0 - 304) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F933::run($l6, $l2, $l3, $l4, $l5);
$t0 = __loadF64($l6 + 8);
$l3 = $t0;
do {
do {
$t1 = __loadF64($l6);
$l7 = $t1;
$t2 = ($l7 != (0.0));
if ($t2) { break 1; }
$t3 = ($l3 == (0.0));
if ($t3) { break 2; }
} while (false);
$t4 = __loadI64($l0 + 8);
$l8 = $t4;
$l9 = __sub64($l8, $l1);
$l8 = (__ltu64($l8, $l9)) ? 0 : $l9;
$l5 = __mul32((($l1 & 0xFFFFFFFF)), 304);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l8 === 0);
if ($t5) { break 2; }
$t6 = __loadI32($l0);
$l2 = $t6;
$t7 = __loadF64((((($l2 + $l5) & 0xFFFFFFFF) + 256) & 0xFFFFFFFF));
$l4 = $l7 + $t7;
do {
$t8 = __loadI64($l0 + 16);
$t9 = ($t8 !== 0);
if ($t9) { break 1; }
__storeI64($l6 + 280, 0);
__storeI64($l6 + 296, 0);
__storeI32($l6 + 280, $l2);
$t10 = __loadI64($l0 + 8);
$l1 = $t10;
__storeI64($l6 + 288, $l1);
F1137::run(($l6 + 280) & 0xFFFFFFFF, $l1, $l1, 2959237383);
$t11 = __loadI32($l6 + 280);
$l2 = $t11;
__storeI32($l0, $l2);
$t12 = __loadI64($l6 + 288);
__storeI64($l0 + 8, $t12);
$t13 = __loadI64($l6 + 296);
__storeI64($l0 + 16, $t13);
} while (false);
__storeF64((((($l2 + $l5) & 0xFFFFFFFF) + 256) & 0xFFFFFFFF), $l4);
$l10 = ($l2 + $l5) & 0xFFFFFFFF;
$l11 = ($l10 + 264) & 0xFFFFFFFF;
$t14 = __loadF64($l11);
__storeF64($l11, $l3 + $t14);
do {
$t15 = __loadI328U((($l10 + 72) & 0xFFFFFFFF));
$t16 = ($t15 !== 6);
if ($t16) { break 1; }
$t17 = __loadI32((($l10 + 80) & 0xFFFFFFFF));
F260::run(($l6 + 16) & 0xFFFFFFFF, $t17);
$t18 = __loadF64($l6 + 232);
__storeF64($l6 + 232, $l3 + $t18);
$t19 = __loadF64($l6 + 224);
__storeF64($l6 + 224, $l7 + $t19);
$t20 = F1535::run(($l6 + 16) & 0xFFFFFFFF);
$l10 = $t20;
do {
$t21 = __loadI64($l0 + 16);
$t22 = (((int)(($t21 === 0))) === 0);
if ($t22) { break 1; }
__storeI64($l6 + 256, 0);
__storeI64($l6 + 272, 0);
__storeI32($l6 + 256, $l2);
$t23 = __loadI64($l0 + 8);
$l1 = $t23;
__storeI64($l6 + 264, $l1);
F1137::run(($l6 + 256) & 0xFFFFFFFF, $l1, $l1, 2959237383);
$t24 = __loadI32($l6 + 256);
$l2 = $t24;
__storeI32($l0, $l2);
$t25 = __loadI64($l6 + 264);
__storeI64($l0 + 8, $t25);
$t26 = __loadI64($l6 + 272);
__storeI64($l0 + 16, $t26);
} while (false);
do {
do {
$l11 = ($l2 + $l5) & 0xFFFFFFFF;
$l2 = ($l11 + 72) & 0xFFFFFFFF;
$t27 = __loadI328U($l2);
$l12 = $t27;
$t28 = ($l12 > 7);
if ($t28) { break 1; }
$t29 = ((1 << ($l12 & 31)) & 0xFFFFFFFF) & 180;
if ($t29) { break 2; }
} while (false);
F1534::run($l2);
} while (false);
__storeI328($l2, 6);
__storeI32((($l11 + 80) & 0xFFFFFFFF), $l10);
} while (false);
$l8 = __add64($l8, -1);
$l5 = ($l5 + 304) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l6 + 304) & 0xFFFFFFFF;
}
}
