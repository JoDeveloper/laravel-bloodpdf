<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1184 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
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
$l4 = ($l0 + 72) & 0xFFFFFFFF;
do {
$t5 = __loadI64($l0 + 88);
$t6 = ($t5 === 0);
if ($t6) { break 1; }
$t7 = __loadI6432U($l4);
F70::run($t7);
} while (false);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
$l4 = ($l0 + 96) & 0xFFFFFFFF;
do {
$t8 = __loadI64($l0 + 112);
$t9 = ($t8 === 0);
if ($t9) { break 1; }
$t10 = __loadI6432U($l4);
F70::run($t10);
} while (false);
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, 0);
__storeI64($l4 + 8, 0);
__storeI64($l4, 0);
break 2;
} while (false);
$t11 = __loadI64($l0 + 56);
$l5 = $t11;
do {
$t12 = F754::run($l3);
$l6 = $t12;
$t13 = __ltu64($l6, 17);
if ($t13) { break 1; }
$t14 = __ltu64(($l5 << (3 & 63)), $l6);
if ($t14) { break 1; }
$l5 = __sub64($l6, (__shru64($l6, ((__ltu64(262143, $l6)) ? 3 : 2))));
$t15 = __ltu64(3758096383, $l5);
if ($t15) { break 1; }
$t16 = __loadI64($l0 + 120);
$t17 = ($t16 > -1);
if ($t17) { break 1; }
$t18 = !__ltu64((__sub64($l5, $l3)), (__shru64($l6, 3)));
if ($t18) { break 1; }
$t19 = F754::run($l5);
$l6 = $t19;
} while (false);
$l7 = __shru64($l6, ((__ltu64(262143, $l6)) ? 3 : 2));
$l8 = __add64((__sub64($l6, (__add64($l7, $l3)))), 1);
F285::run($l0, $l8);
do {
$t20 = ($l8 === 0);
if ($t20) { break 1; }
$t21 = __loadI64($l0 + 32);
$l5 = $t21;
$l9 = __add64($l5, $l8);
$t22 = __ltu64($l9, $l5);
if ($t22) { break 3; }
$t23 = __loadI32($l0 + 24);
$l4 = $t23;
do {
$t24 = __loadI64($l0 + 32);
$l3 = $t24;
$l9 = (__ltu64($l3, $l9)) ? $l9 : $l3;
$t25 = ($l9 === 0);
if ($t25) { break 1; }
$t26 = __loadI64($l0 + 40);
$l10 = $t26;
$t27 = !__ltu64($l10, $l9);
if ($t27) { break 1; }
$l11 = $l10 << (1 & 63);
F138::run(($l1 + 8) & 0xFFFFFFFF, $l4, $l3, $l10, 80, (($l10 < 1)) ? $l9 : ((__ltu64($l11, $l9)) ? $l9 : $l11), 0, 2508137829);
$t28 = __loadI32($l1 + 8);
$l4 = $t28;
$t29 = __loadI64($l1 + 24);
__storeI64($l0 + 40, $t29);
__storeI64($l0 + 32, $l3);
__storeI32($l0 + 24, $l4);
} while (false);
$t30 = ($l4 === 0);
if ($t30) { break 1; }
$t31 = !__ltu64($l5, $l3);
if ($t31) { break 1; }
$l4 = ($l4 + (__mul32((($l5 & 0xFFFFFFFF)), 80))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t32 = ($l5 === $l3);
if ($t32) { break 2; }
$l3 = __add64($l3, -1);
F1070::run($l4);
$l4 = ($l4 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l0 + 32, $l5);
} while (false);
F555::run(($l0 + 96) & 0xFFFFFFFF, $l8);
$t33 = __loadI32($l0 + 96);
$t34 = __loadI64($l0 + 104);
F755::run($l2, ($l0 + 72) & 0xFFFFFFFF, ($l0 + 120) & 0xFFFFFFFF, $t33, $t34, $l6, __sub64($l6, $l7));
} while (false);
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
return;
} while (false);
F38::run(1254068914, 11);
throw new \RuntimeException('wasm trap: unreachable');
}
}
