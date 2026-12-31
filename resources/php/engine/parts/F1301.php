<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1301 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = __loadI3216U($l1 + 696);
$t1 = (($l2 & 65535) < $t0);
if ($t1) { break 1; }
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
$l4 = $l2 & 65535;
$t2 = F817::run($l1, $l4);
$l2 = $t2;
do {
do {
$t3 = F817::run($l1, __add64($l4, 1));
$l5 = $t3;
$t4 = ($l5 <= $l2);
if ($t4) { break 1; }
$l4 = $l5;
$l6 = $l2;
$t5 = __ltu64(9, (__sub64($l4, $l6)));
if ($t5) { break 2; }
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
do {
$t6 = __loadI6432U($l1 + 648);
$l7 = $t6;
$l8 = __add64($l7, $l4);
$t7 = __loadI64($l1 + 48);
$l9 = $t7;
$t8 = !__ltu64($l9, $l8);
if ($t8) { break 1; }
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
$l2 = 0;
do {
$t9 = __loadI32($l1 + 40);
$l1 = $t9;
$l4 = __add64($l7, $l6);
$t10 = F724::run($l1, $l9, $l4);
$t11 = (__s32((__s16_32($t10 & 65535))) < __s32(0));
if ($t11) { break 1; }
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
$l5 = (($l9 === 0)) ? 437376 : $l1;
$l4 = __add64($l4, 10);
$l6 = 0;
$l10 = 0;
$l11 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = __add64($l4, 4);
$t12 = __ltu64($l7, $l4);
if ($t12) { break 2; }
do {
$t13 = __ltu64($l8, $l7);
if ($t13) { break 1; }
$t14 = F724::run($l5, $l9, $l4);
$l1 = $t14;
$t15 = F724::run($l5, $l9, __add64($l4, 2));
$l12 = $t15;
do {
$t16 = __ltu64($l6, $l10);
if ($t16) { break 1; }
$t17 = ($l6 === -1);
if ($t17) { break 5; }
F68::run($l3, $l11, $l6, $l10, 2, 3951619271);
$t18 = __loadI32($l3);
$l11 = $t18;
$t19 = __loadI64($l3 + 8);
$l10 = $t19;
} while (false);
__storeI3216((($l11 + $l2) & 0xFFFFFFFF), $l12);
$l4 = __add64((($l1 & 1) ? 8 : 6), $l4);
do {
do {
$t20 = (($l1 & 8) === 0);
if ($t20) { break 1; }
$l7 = 2;
break 2;
} while (false);
do {
$t21 = (($l1 & 64) === 0);
if ($t21) { break 1; }
$l7 = 4;
break 2;
} while (false);
$l7 = (($l1 >> (4 & 31)) & 8);
} while (false);
$l6 = __add64($l6, 1);
$l2 = ($l2 + 2) & 0xFFFFFFFF;
$l4 = __add64($l4, $l7);
$t22 = $l1 & 32;
if ($t22) { continue 2; }
} while (false);
break;
}
__storeI64($l0 + 16, $l10);
__storeI64($l0 + 8, $l6);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l11);
break 3;
} while (false);
F38::run(1975809635, 86);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1975809635, 101);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
}
}
