<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F638 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
$t0 = __loadI32($l0 + 6848);
$t1 = $t0;
if ($t1) { break 1; }
$t2 = __loadF64($l2);
$l5 = $t2;
$t3 = F417::run($l0);
$t4 = (((int)((($l3 + $l5) <= ($t3 + (0.02))))) === 0);
if ($t4) { break 1; }
$t5 = __loadF64($l0 + 6784);
__storeF64($l0 + 6784, $l5 + $t5);
$t6 = __loadI64($l1 + 8);
$l6 = $t6;
$l7 = __add64(((__ltu64(1, $l6)) ? $l6 : 1), -1);
$t7 = __loadI32($l1);
$l8 = $t7;
$l9 = 440;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = ($l7 === 0);
if ($t8) { break 2; }
$t9 = __loadF64((($l8 + $l9) & 0xFFFFFFFF));
$l3 = $l5 + $t9;
do {
$t10 = __loadI64($l1 + 16);
$t11 = ($t10 !== 0);
if ($t11) { break 1; }
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, $l6);
__storeI32($l4 + 12, 0);
__storeI32($l4 + 8, $l8);
F682::run(($l4 + 8) & 0xFFFFFFFF, $l6, $l6, 834448785);
$t12 = __loadI32($l4 + 8);
$l8 = $t12;
$t13 = __loadI64($l4 + 16);
$l6 = $t13;
$t14 = __loadI64($l4 + 24);
__storeI64($l1 + 16, $t14);
__storeI64($l1 + 8, $l6);
__storeI32($l1 + 4, 0);
__storeI32($l1, $l8);
} while (false);
__storeF64((($l8 + $l9) & 0xFFFFFFFF), $l3);
$l7 = __add64($l7, -1);
$l9 = ($l9 + 264) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t15 = __loadI32($l0 + 6640);
$l8 = $t15;
$l9 = 168;
$t16 = __loadI64($l0 + 6648);
$l7 = $t16;
$l6 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t17 = ($l7 === 0);
if ($t17) { break 2; }
$t18 = __loadF64((($l8 + $l9) & 0xFFFFFFFF));
$l3 = $l5 + $t18;
do {
$t19 = __loadI64($l0 + 6656);
$t20 = ($t19 !== 0);
if ($t20) { break 1; }
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, $l6);
__storeI32($l4 + 12, 0);
__storeI32($l4 + 8, $l8);
F734::run(($l4 + 8) & 0xFFFFFFFF, $l6, $l6, 834448785);
$t21 = __loadI32($l4 + 8);
$l8 = $t21;
$t22 = __loadI64($l4 + 16);
$l6 = $t22;
$t23 = __loadI64($l4 + 24);
__storeI64($l0 + 6656, $t23);
__storeI64($l0 + 6648, $l6);
__storeI32($l0 + 6644, 0);
__storeI32($l0 + 6640, $l8);
} while (false);
__storeF64((($l8 + $l9) & 0xFFFFFFFF), $l3);
$l7 = __add64($l7, -1);
$l9 = ($l9 + 240) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l2, 0);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
