<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1768 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = __loadF64($l0 + 24);
$t1 = __loadF64($l1 + 24);
$t2 = F55::run($t0, $l2 + $t1);
__storeF64($l0 + 24, $t2);
$t3 = __loadF64($l0 + 32);
$t4 = __loadF64($l1 + 32);
$t5 = F55::run($t3, $t4 - $l3);
__storeF64($l0 + 32, $t5);
$t6 = __loadF64($l0 + 40);
$t7 = __loadF64($l1 + 40);
$t8 = F55::run($t6, $l3 + $t7);
__storeF64($l0 + 40, $t8);
$t9 = __loadI64($l0 + 8);
$l5 = $t9;
$l6 = __mul32((($l5 & 0xFFFFFFFF)), 72);
$t10 = __loadI64($l0 + 16);
$l7 = $t10;
$t11 = __loadI32($l1);
$l8 = $t11;
$t12 = __loadI64($l1 + 8);
$l9 = $t12;
$l10 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t13 = ($l9 === 0);
if ($t13) { break 2; }
$l1 = ($l8 + $l10) & 0xFFFFFFFF;
$t14 = __loadI64($l1);
__storeI64($l4 + 24, $t14);
$t15 = __loadI64($l1 + 8);
__storeI64($l4 + 32, $t15);
$t16 = __loadI64($l1 + 16);
$l11 = $t16;
__storeI64($l4 + 40, $l11);
$t17 = __loadF64((($l1 + 32) & 0xFFFFFFFF));
$l12 = $l3 + $t17;
$t18 = __loadF64((($l1 + 24) & 0xFFFFFFFF));
$l13 = $l2 + $t18;
do {
do {
$t19 = ($l11 > 0);
if ($t19) { break 1; }
$t20 = ($l11 !== -5764607523034234880);
if ($t20) { break 2; }
} while (false);
F179::run(($l4 + 24) & 0xFFFFFFFF);
} while (false);
__storeF64($l4 + 48, $l13);
__storeF64($l4 + 56, $l12);
$t21 = __loadI328U((($l1 + 64) & 0xFFFFFFFF));
__storeI328($l4 + 88, $t21);
$t22 = __loadF64((($l1 + 56) & 0xFFFFFFFF));
__storeF64($l4 + 80, $t22);
$t23 = __loadF64((($l1 + 48) & 0xFFFFFFFF));
__storeF64($l4 + 72, $t23);
$t24 = __loadF64((($l1 + 40) & 0xFFFFFFFF));
__storeF64($l4 + 64, $t24);
$t25 = __loadI32($l0);
$l1 = $t25;
do {
$t26 = __ltu64($l5, $l7);
if ($t26) { break 1; }
F68::run(($l4 + 8) & 0xFFFFFFFF, $l1, $l5, $l7, 72, 1505690587);
$t27 = __loadI32($l4 + 8);
$l1 = $t27;
$t28 = __loadI64($l4 + 16);
$l7 = $t28;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l7);
__storeI32($l0, $l1);
} while (false);
__copy($__bloodpdfEngineM, ((($l1 + $l6) & 0xFFFFFFFF) + $l10) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF, 72);
$l5 = __add64($l5, 1);
__storeI64($l0 + 8, $l5);
$l9 = __add64($l9, -1);
$l10 = ($l10 + 72) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l4 + 96) & 0xFFFFFFFF;
}
}
