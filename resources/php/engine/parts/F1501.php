<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1501 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
$t0 = ($l3 != (0.0));
if ($t0) { break 1; }
$t1 = ($l4 == (0.0));
if ($t1) { break 2; }
} while (false);
$t2 = __loadI64($l0 + 2912);
$l6 = $t2;
$l7 = __sub64($l6, $l1);
$l6 = (__ltu64($l6, $l7)) ? 0 : $l7;
$l8 = ((__mul32((($l1 & 0xFFFFFFFF)), 136)) + 88) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l6 === 0);
if ($t3) { break 2; }
do {
$t4 = __loadI32($l0 + 2904);
$l9 = $t4;
$l10 = ($l9 + $l8) & 0xFFFFFFFF;
$t5 = __loadI328U((($l10 + 45) & 0xFFFFFFFF));
$t6 = ($t5 !== 1);
if ($t6) { break 1; }
$t7 = __loadI32((($l10 + 40) & 0xFFFFFFFF));
$t8 = $t7;
if ($t8) { break 1; }
$t9 = __loadF64($l10);
$l11 = $l3 + $t9;
do {
$t10 = __loadI64($l0 + 2920);
$t11 = ($t10 !== 0);
if ($t11) { break 1; }
__storeI64($l5 + 24, 0);
__storeI64($l5 + 40, 0);
__storeI32($l5 + 24, $l9);
$t12 = __loadI64($l0 + 2912);
$l1 = $t12;
__storeI64($l5 + 32, $l1);
F283::run(($l5 + 24) & 0xFFFFFFFF, $l1, $l1, 2565578991);
$t13 = __loadI32($l5 + 24);
$l9 = $t13;
__storeI32($l0 + 2904, $l9);
$t14 = __loadI64($l5 + 32);
__storeI64($l0 + 2912, $t14);
$t15 = __loadI64($l5 + 40);
__storeI64($l0 + 2920, $t15);
} while (false);
__storeF64((($l9 + $l8) & 0xFFFFFFFF), $l11);
$l10 = ((($l9 + $l8) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$t16 = __loadF64($l10);
__storeF64($l10, $l4 + $t16);
} while (false);
$l6 = __add64($l6, -1);
$l8 = ($l8 + 136) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t17 = __loadI64($l0 + 2936);
$l6 = $t17;
$l1 = __sub64($l6, $l2);
$l6 = (__ltu64($l6, $l1)) ? 0 : $l1;
$l8 = ((__mul32((($l2 & 0xFFFFFFFF)), 136)) + 88) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t18 = ($l6 === 0);
if ($t18) { break 2; }
do {
$t19 = __loadI32($l0 + 2928);
$l9 = $t19;
$l10 = ($l9 + $l8) & 0xFFFFFFFF;
$t20 = __loadI328U((($l10 + 45) & 0xFFFFFFFF));
$t21 = ($t20 !== 1);
if ($t21) { break 1; }
$t22 = __loadI32((($l10 + 40) & 0xFFFFFFFF));
$t23 = $t22;
if ($t23) { break 1; }
$t24 = __loadF64($l10);
$l11 = $l3 + $t24;
do {
$t25 = __loadI64($l0 + 2944);
$t26 = ($t25 !== 0);
if ($t26) { break 1; }
__storeI64($l5, 0);
__storeI64($l5 + 16, 0);
__storeI32($l5, $l9);
$t27 = __loadI64($l0 + 2936);
$l2 = $t27;
__storeI64($l5 + 8, $l2);
F283::run($l5, $l2, $l2, 2565578991);
$t28 = __loadI32($l5);
$l9 = $t28;
__storeI32($l0 + 2928, $l9);
$t29 = __loadI64($l5 + 8);
__storeI64($l0 + 2936, $t29);
$t30 = __loadI64($l5 + 16);
__storeI64($l0 + 2944, $t30);
} while (false);
__storeF64((($l9 + $l8) & 0xFFFFFFFF), $l11);
$l10 = ((($l9 + $l8) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$t31 = __loadF64($l10);
__storeF64($l10, $l4 + $t31);
} while (false);
$l6 = __add64($l6, -1);
$l8 = ($l8 + 136) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l5 + 48) & 0xFFFFFFFF;
}
}
