<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F156 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
__storeI64($l5 + 24, 0);
__storeI64($l5 + 16, 3);
__storeI32($l5 + 12, 0);
__storeI32($l5 + 8, 264303);
F157::run(($l5 + 32) & 0xFFFFFFFF, ($l1 + 1360) & 0xFFFFFFFF, $l3, ($l5 + 8) & 0xFFFFFFFF);
do {
do {
$t0 = __loadI328U($l5 + 32);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$l1 = ($l5 + 40) & 0xFFFFFFFF;
do {
$t2 = __loadI64($l5 + 56);
$l6 = $t2;
$t3 = __loadI64($l5 + 48);
$t4 = (((($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $t3) !== 0);
if ($t4) { break 1; }
do {
$t5 = ($l6 < 1);
if ($t5) { break 1; }
F61::run($l1);
} while (false);
__storeI64($l0, 0);
__storeI32($l0 + 48, 0);
__storeI64($l0 + 8, 0);
__storeI328($l0 + 16, 0);
break 3;
} while (false);
$t6 = __loadI32($l4 + 1848);
$t7 = __loadI64((($l4 + 1856) & 0xFFFFFFFF));
$t8 = __loadI3216U($l4 + 2828);
$t9 = __loadI328U($l4 + 2865);
$t10 = __loadF64($l4 + 2784);
$t11 = F158::run($l2, $t6, $t7, $t8, $t9, $t10);
$l3 = $t11;
$t12 = F159::run($l2, $l3, $l4);
$l7 = $t12;
$t13 = __loadF64($l4 + 2632);
$t14 = __loadF64($l4 + 2648);
$t15 = __loadI328U($l4 + 2916);
$t16 = F160::run($l2, $l3, $l1, $t13, $t14, $t15);
$l8 = $t16;
__storeI328($l0 + 16, 1);
__storeI32($l0 + 48, $l3);
__storeF64($l0 + 8, $l7);
__storeF64($l0, $l8);
$l0 = ($l0 + 24) & 0xFFFFFFFF;
$t17 = __loadI64($l1 + 16);
__storeI64($l0 + 16, $t17);
$t18 = __loadI64($l1 + 8);
__storeI64($l0 + 8, $t18);
$t19 = __loadI64($l1);
__storeI64($l0, $t19);
break 2;
} while (false);
__storeI32($l0 + 48, 0);
__storeI64($l0 + 8, 4622945017495814144);
__storeI64($l0, 4622945017495814144);
__storeI328($l0 + 16, 0);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 64) & 0xFFFFFFFF;
}
}
