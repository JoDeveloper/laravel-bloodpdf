<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F545 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
do {
$t0 = ($l2 !== 0);
if ($t0) { break 1; }
do {
$t1 = __loadI64($l1 + 16);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$t3 = __loadI6432U($l1);
F85::run($t3);
} while (false);
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 0);
__storeI64($l1, 0);
$l3 = ($l1 + 24) & 0xFFFFFFFF;
do {
$t4 = __loadI64($l1 + 40);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$t6 = __loadI6432U($l3);
F85::run($t6);
} while (false);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$l3 = ($l1 + 48) & 0xFFFFFFFF;
do {
$t7 = __loadI64($l1 + 64);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$t9 = __loadI6432U($l3);
F85::run($t9);
} while (false);
$l4 = 0;
__storeI64($l3 + 24, 0);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
$l2 = 0;
break 2;
} while (false);
$t10 = __loadI64($l1 + 8);
$l5 = $t10;
do {
$t11 = F2693::run($l2);
$l4 = $t11;
$t12 = __ltu64($l4, 17);
if ($t12) { break 1; }
$t13 = __ltu64(($l5 << (3 & 63)), $l4);
if ($t13) { break 1; }
$t14 = __loadI64($l1 + 72);
$t15 = ($t14 > -1);
if ($t15) { break 1; }
$l5 = __sub64($l4, (__shru64($l4, ((__ltu64(262143, $l4)) ? 3 : 2))));
$t16 = __ltu64(3758096383, $l5);
if ($t16) { break 1; }
$t17 = !__ltu64((__sub64($l5, $l2)), (__shru64($l4, 3)));
if ($t17) { break 1; }
$t18 = F2693::run($l5);
$l4 = $t18;
} while (false);
$l2 = __add64((__sub64($l4, (__add64($l2, (__shru64($l4, ((__ltu64(262143, $l4)) ? 3 : 2))))))), 1);
} while (false);
__storeI64($l0, $l4);
__storeI64($l0 + 8, $l2);
}
}
