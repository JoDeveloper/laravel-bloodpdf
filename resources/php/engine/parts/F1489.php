<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1489 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($l0 + 48) & 0xFFFFFFFF;
do {
$t0 = __loadI64($l0 + 8);
$l2 = $t0;
$t1 = ($l2 !== 0);
if ($t1) { break 1; }
do {
$t2 = __loadI64($l0 + 64);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = __loadI6432U($l1);
F70::run($t4);
} while (false);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
$l1 = ($l0 + 72) & 0xFFFFFFFF;
do {
$t5 = __loadI64($l0 + 88);
$t6 = ($t5 === 0);
if ($t6) { break 1; }
$t7 = __loadI6432U($l1);
F70::run($t7);
} while (false);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
$l1 = ($l0 + 96) & 0xFFFFFFFF;
do {
$t8 = __loadI64($l0 + 112);
$t9 = ($t8 === 0);
if ($t9) { break 1; }
$t10 = __loadI6432U($l1);
F70::run($t10);
} while (false);
__storeI64($l1 + 24, 0);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
return;
} while (false);
$t11 = __loadI64($l0 + 56);
$l3 = $t11;
do {
$t12 = F754::run($l2);
$l4 = $t12;
$t13 = __ltu64($l4, 17);
if ($t13) { break 1; }
$t14 = __ltu64(($l3 << (3 & 63)), $l4);
if ($t14) { break 1; }
$l3 = __sub64($l4, (__shru64($l4, ((__ltu64(262143, $l4)) ? 3 : 2))));
$t15 = __ltu64(3758096383, $l3);
if ($t15) { break 1; }
$t16 = __loadI64($l0 + 120);
$t17 = ($t16 > -1);
if ($t17) { break 1; }
$t18 = !__ltu64((__sub64($l3, $l2)), (__shru64($l4, 3)));
if ($t18) { break 1; }
$t19 = F754::run($l3);
$l4 = $t19;
} while (false);
$l3 = __shru64($l4, ((__ltu64(262143, $l4)) ? 3 : 2));
$l2 = __add64((__sub64($l4, (__add64($l3, $l2)))), 1);
F555::run($l0, $l2);
F1465::run(($l0 + 24) & 0xFFFFFFFF, $l2);
F555::run(($l0 + 96) & 0xFFFFFFFF, $l2);
$t20 = __loadI32($l0 + 96);
$t21 = __loadI64($l0 + 104);
F755::run($l1, ($l0 + 72) & 0xFFFFFFFF, ($l0 + 120) & 0xFFFFFFFF, $t20, $t21, $l4, __sub64($l4, $l3));
}
}
