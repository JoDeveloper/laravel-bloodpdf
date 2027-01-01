<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2087 {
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
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
$t0 = ($l3 != (0.0));
if ($t0) { break 1; }
$t1 = ($l4 == (0.0));
if ($t1) { break 2; }
} while (false);
$t2 = __loadI64($l0 + 3184);
$l6 = $t2;
$l7 = (__ltu64($l1, $l6)) ? $l6 : $l1;
$t3 = __loadI32($l0 + 3176);
$l8 = $t3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l1 & 0xFFFFFFFF);
$l10 = ($l8 + (__mul32($l9, 136))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l7 === $l1);
if ($t4) { break 2; }
$l1 = __add64($l1, 1);
do {
do {
$t5 = __loadI328U((($l10 + 133) & 0xFFFFFFFF));
$t6 = ($t5 !== 1);
if ($t6) { break 1; }
$t7 = __loadI32((($l10 + 128) & 0xFFFFFFFF));
$t8 = ($t7 === 0);
if ($t8) { break 2; }
} while (false);
$l10 = ($l10 + 136) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t9 = __loadF64($l10 + 88);
$l11 = $l3 + $t9;
do {
$t10 = __loadI64($l0 + 3192);
$t11 = ($t10 !== 0);
if ($t11) { break 1; }
__storeI64($l5 + 24, 0);
__storeI64($l5 + 16, $l6);
__storeI32($l5 + 12, 0);
__storeI32($l5 + 8, $l8);
F174::run(($l5 + 8) & 0xFFFFFFFF, $l6, $l6, 2565578991);
$t12 = __loadI32($l5 + 8);
$l8 = $t12;
$t13 = __loadI64($l5 + 16);
$l6 = $t13;
$t14 = __loadI64($l5 + 24);
__storeI64($l0 + 3192, $t14);
__storeI64($l0 + 3184, $l6);
__storeI32($l0 + 3180, 0);
__storeI32($l0 + 3176, $l8);
} while (false);
$l10 = ($l8 + (__mul32($l9, 136))) & 0xFFFFFFFF;
__storeF64((($l10 + 88) & 0xFFFFFFFF), $l11);
$l10 = ($l10 + 96) & 0xFFFFFFFF;
$t15 = __loadF64($l10);
__storeF64($l10, $l4 + $t15);
continue 2;
} while (false);
break;
}
$t16 = __loadI64($l0 + 3208);
$l7 = $t16;
$l1 = (__ltu64($l2, $l7)) ? $l7 : $l2;
$t17 = __loadI32($l0 + 3200);
$l8 = $t17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = ($l2 & 0xFFFFFFFF);
$l10 = ($l8 + (__mul32($l9, 136))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t18 = ($l1 === $l2);
if ($t18) { break 3; }
$l2 = __add64($l2, 1);
do {
do {
$t19 = __loadI328U((($l10 + 133) & 0xFFFFFFFF));
$t20 = ($t19 !== 1);
if ($t20) { break 1; }
$t21 = __loadI32((($l10 + 128) & 0xFFFFFFFF));
$t22 = ($t21 === 0);
if ($t22) { break 2; }
} while (false);
$l10 = ($l10 + 136) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t23 = __loadF64($l10 + 88);
$l11 = $l3 + $t23;
do {
$t24 = __loadI64($l0 + 3216);
$t25 = ($t24 !== 0);
if ($t25) { break 1; }
__storeI64($l5 + 24, 0);
__storeI64($l5 + 16, $l7);
__storeI32($l5 + 12, 0);
__storeI32($l5 + 8, $l8);
F174::run(($l5 + 8) & 0xFFFFFFFF, $l7, $l7, 2565578991);
$t26 = __loadI32($l5 + 8);
$l8 = $t26;
$t27 = __loadI64($l5 + 16);
$l7 = $t27;
$t28 = __loadI64($l5 + 24);
__storeI64($l0 + 3216, $t28);
__storeI64($l0 + 3208, $l7);
__storeI32($l0 + 3204, 0);
__storeI32($l0 + 3200, $l8);
} while (false);
$l10 = ($l8 + (__mul32($l9, 136))) & 0xFFFFFFFF;
__storeF64((($l10 + 88) & 0xFFFFFFFF), $l11);
$l10 = ($l10 + 96) & 0xFFFFFFFF;
$t29 = __loadF64($l10);
__storeF64($l10, $l4 + $t29);
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
}
}
