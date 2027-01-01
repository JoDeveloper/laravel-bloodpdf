<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1481 {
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
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0;
do {
do {
do {
$t0 = __loadI64($l1 + 16);
$l7 = $t0;
$t1 = __loadI64($l1 + 8);
$l8 = (int)(($l7 < -6917529027641081856));
$l9 = ($l8) ? ((__shru64($l7, 56)) & 31) : $t1;
$t2 = ($l9 !== 0);
if ($t2) { break 1; }
do {
$t3 = (__s32($l0) <= __s32(0));
if ($t3) { break 1; }
$l7 = __add64($l0, -1);
break 4;
} while (false);
$l7 = 0;
$t4 = (__s32($l0) > __s32(4294967295));
if ($t4) { break 3; }
$l10 = __add64($l2, 1);
$t5 = ($l10 < $l2);
if ($t5) { break 2; }
$l7 = __s32($l0);
$t6 = (int)(($l7 < 0));
$l7 = __add64($l10, $l7);
$t7 = ($t6 === ((int)(($l7 < $l10))));
if ($t7) { break 3; }
F45::run(1244023243, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l5 + 24, 0);
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, 0);
$t8 = __loadI32($l1);
$l11 = ($l8) ? $l1 : $t8;
$l12 = ($l9 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t9 = ($l6 === $l4);
if ($t9) { break 1; }
$l13 = __add64($l6, 1);
$l14 = ($l3 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t10 = __loadI64($l14 + 8);
$l7 = $t10;
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t11 = ($l7 === 0);
if ($t11) { break 3; }
do {
do {
$t12 = __loadI32($l14);
$l8 = ($t12 + $l1) & 0xFFFFFFFF;
$t13 = __loadI64((($l8 + 16) & 0xFFFFFFFF));
$l10 = $t13;
$t14 = __loadI64((($l8 + 8) & 0xFFFFFFFF));
$l15 = (int)(($l10 < -6917529027641081856));
$t15 = ((($l15) ? ((__shru64($l10, 56)) & 31) : $t14) !== $l9);
if ($t15) { break 1; }
$t16 = __loadI32($l8);
$t17 = F21::run(($l15) ? $l8 : $t16, $l11, $l12);
$t18 = ($t17 === 0);
if ($t18) { break 2; }
} while (false);
$l7 = __add64($l7, -1);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t19 = F74::run(($l5 + 8) & 0xFFFFFFFF, 8, 2488046487);
__storeI64($t19, $l6);
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
$t20 = __loadI64($l5 + 16);
$l7 = $t20;
$t21 = ($l7 === 0);
if ($t21) { break 1; }
$t22 = (__s32($l0) < __s32(0));
if ($t22) { break 2; }
$l1 = (($l0 > 1)) ? $l0 : 1;
$l10 = $l1;
$t23 = __ltu64($l7, $l10);
if ($t23) { break 3; }
$t24 = __loadI32($l5 + 8);
$l8 = $t24;
$t25 = __loadI64((((($l8 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$l7 = $t25;
$t26 = __loadI64($l5 + 24);
$t27 = ($t26 === 0);
if ($t27) { break 10; }
F85::run($l8);
break 10;
} while (false);
$t28 = __loadI64($l5 + 24);
$t29 = ($t28 === 0);
if ($t29) { break 5; }
$t30 = __loadI6432U($l5 + 8);
F85::run($t30);
break 5;
} while (false);
$t31 = ($l0 === 2147483648);
if ($t31) { break 2; }
do {
$l10 = ((0 - $l0) & 0xFFFFFFFF);
$t32 = __ltu64($l7, $l10);
if ($t32) { break 1; }
$t33 = __loadI32($l5 + 8);
$l1 = $t33;
$t34 = __loadI64((((($l1 + (($l0 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + (((($l7 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $t34;
$t35 = __loadI64($l5 + 24);
$t36 = ($t35 === 0);
if ($t36) { break 9; }
F85::run($l1);
break 9;
} while (false);
do {
$t37 = __loadI64($l5 + 24);
$t38 = ($t37 === 0);
if ($t38) { break 1; }
$t39 = __loadI6432U($l5 + 8);
F85::run($t39);
} while (false);
$l7 = __sub64($l7, $l10);
break 8;
} while (false);
do {
$t40 = __loadI64($l5 + 24);
$t41 = ($t40 === 0);
if ($t41) { break 1; }
$t42 = __loadI6432U($l5 + 8);
F85::run($t42);
} while (false);
$l7 = __sub64($l10, $l7);
$l10 = __add64($l2, $l7);
$t43 = (((int)(($l7 < 0))) !== ((int)(($l10 < $l2))));
if ($t43) { break 2; }
$l7 = __add64($l10, -1);
$t44 = ($l7 < $l10);
if ($t44) { break 7; }
F45::run(1244023243, 107);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1244023243, 61);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1244023243, 108);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = $l2;
break 4;
} while (false);
$l6 = $l13;
continue 1;
}
} while (false);
F45::run(1244023243, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
return $l7;
}
}
