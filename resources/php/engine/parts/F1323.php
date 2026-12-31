<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1323 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$l2 = ($l0 + 48) & 0xFFFFFFFF;
do {
do {
do {
$t0 = __loadI64($l0 + 8);
$l3 = $t0;
$t1 = ($l3 !== 0);
if ($t1) { break 1; }
do {
$t2 = __loadI64($l0 + 64);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = __loadI6432U($l2);
F70::run($t4);
} while (false);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, 0);
__storeI64($l2, 0);
$l2 = ($l0 + 72) & 0xFFFFFFFF;
do {
$t5 = __loadI64($l0 + 88);
$t6 = ($t5 === 0);
if ($t6) { break 1; }
$t7 = __loadI6432U($l2);
F70::run($t7);
} while (false);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, 0);
__storeI64($l2, 0);
$l2 = ($l0 + 96) & 0xFFFFFFFF;
do {
$t8 = __loadI64($l0 + 112);
$t9 = ($t8 === 0);
if ($t9) { break 1; }
$t10 = __loadI6432U($l2);
F70::run($t10);
} while (false);
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, 0);
__storeI64($l2, 0);
break 2;
} while (false);
$t11 = __loadI64($l0 + 56);
$l4 = $t11;
do {
$t12 = F754::run($l3);
$l5 = $t12;
$t13 = __ltu64($l5, 17);
if ($t13) { break 1; }
$t14 = __ltu64(($l4 << (3 & 63)), $l5);
if ($t14) { break 1; }
$l4 = __sub64($l5, (__shru64($l5, ((__ltu64(262143, $l5)) ? 3 : 2))));
$t15 = __ltu64(3758096383, $l4);
if ($t15) { break 1; }
$t16 = __loadI64($l0 + 120);
$t17 = ($t16 > -1);
if ($t17) { break 1; }
$t18 = !__ltu64((__sub64($l4, $l3)), (__shru64($l5, 3)));
if ($t18) { break 1; }
$t19 = F754::run($l4);
$l5 = $t19;
} while (false);
$l4 = __sub64($l5, (__shru64($l5, ((__ltu64(262143, $l5)) ? 3 : 2))));
$l3 = __add64((__sub64($l4, $l3)), 1);
F555::run($l0, $l3);
do {
$t20 = ($l3 === 0);
if ($t20) { break 1; }
$t21 = __loadI64($l0 + 32);
$l6 = $t21;
$l7 = __add64($l6, $l3);
$t22 = __ltu64($l7, $l6);
if ($t22) { break 3; }
$t23 = __loadI32($l0 + 24);
$l8 = $t23;
do {
$t24 = __loadI64($l0 + 32);
$l9 = $t24;
$l7 = (__ltu64($l9, $l7)) ? $l7 : $l9;
$t25 = ($l7 === 0);
if ($t25) { break 1; }
$t26 = __loadI64($l0 + 40);
$l10 = $t26;
$t27 = !__ltu64($l10, $l7);
if ($t27) { break 1; }
$l11 = $l10 << (1 & 63);
F138::run(($l1 + 8) & 0xFFFFFFFF, $l8, $l9, $l10, 24, (($l10 < 1)) ? $l7 : ((__ltu64($l11, $l7)) ? $l7 : $l11), 0, 747189093);
$t28 = __loadI32($l1 + 8);
$l8 = $t28;
$t29 = __loadI64($l1 + 24);
__storeI64($l0 + 40, $t29);
__storeI64($l0 + 32, $l9);
__storeI32($l0 + 24, $l8);
} while (false);
$t30 = ($l8 === 0);
if ($t30) { break 1; }
$t31 = !__ltu64($l6, $l9);
if ($t31) { break 1; }
__storeI64($l0 + 32, $l6);
} while (false);
F555::run(($l0 + 96) & 0xFFFFFFFF, $l3);
$t32 = __loadI32($l0 + 96);
$t33 = __loadI64($l0 + 104);
F755::run($l2, ($l0 + 72) & 0xFFFFFFFF, ($l0 + 120) & 0xFFFFFFFF, $t32, $t33, $l5, $l4);
} while (false);
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
return;
} while (false);
F38::run(373594546, 11);
throw new \RuntimeException('wasm trap: unreachable');
}
}
