<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1844 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = __loadF64($l0 + 24);
$t1 = __loadF64($l1 + 24);
$t2 = F152::run($t0, $l2 + $t1);
__storeF64($l0 + 24, $t2);
$t3 = __loadF64($l0 + 32);
$t4 = __loadF64($l1 + 32);
$t5 = F152::run($t3, $t4 - $l3);
__storeF64($l0 + 32, $t5);
$t6 = __loadF64($l0 + 40);
$t7 = __loadF64($l1 + 40);
$t8 = F152::run($t6, $l3 + $t7);
__storeF64($l0 + 40, $t8);
$t9 = __loadI32($l1);
$l5 = $t9;
$t10 = __loadI64($l1 + 8);
$l6 = $t10;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t11 = ($l6 === 0);
if ($t11) { break 2; }
$t12 = __loadI64($l5);
__storeI64($l4 + 8, $t12);
$t13 = __loadI64($l5 + 8);
__storeI64($l4 + 16, $t13);
$t14 = __loadI64($l5 + 16);
$l7 = $t14;
__storeI64($l4 + 24, $l7);
$t15 = __loadF64((($l5 + 32) & 0xFFFFFFFF));
$l8 = $l3 + $t15;
$t16 = __loadF64((($l5 + 24) & 0xFFFFFFFF));
$l9 = $l2 + $t16;
do {
do {
$t17 = ($l7 > 0);
if ($t17) { break 1; }
$t18 = ($l7 !== -5764607523034234880);
if ($t18) { break 2; }
} while (false);
F73::run(($l4 + 8) & 0xFFFFFFFF);
} while (false);
__storeF64($l4 + 40, $l8);
__storeF64($l4 + 32, $l9);
$t19 = __loadI328U((($l5 + 64) & 0xFFFFFFFF));
__storeI328($l4 + 72, $t19);
$t20 = __loadF64((($l5 + 56) & 0xFFFFFFFF));
__storeF64($l4 + 64, $t20);
$t21 = __loadF64((($l5 + 48) & 0xFFFFFFFF));
__storeF64($l4 + 56, $t21);
$t22 = __loadF64((($l5 + 40) & 0xFFFFFFFF));
__storeF64($l4 + 48, $t22);
$t23 = F74::run($l0, 72, 1505690587);
__copy($__bloodpdfEngineM, $t23, ($l4 + 8) & 0xFFFFFFFF, 72);
$l6 = __add64($l6, -1);
$l5 = ($l5 + 72) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
}
}
