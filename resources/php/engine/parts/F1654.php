<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1654 {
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
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l5 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
$t0 = __loadI64($l1 + 16);
$l6 = $t0;
$t1 = __loadI64($l1 + 8);
$l7 = (int)(($l6 < -6917529027641081856));
$l8 = ($l7) ? ((__shru64($l6, 56)) & 31) : $t1;
$t2 = ($l8 === 0);
if ($t2) { break 1; }
$t3 = __loadI32($l1);
$l9 = ($l7) ? $l1 : $t3;
$l10 = ($l8 & 0xFFFFFFFF);
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
$t4 = ($l11 === $l4);
if ($t4) { break 1; }
$l15 = __add64($l11, 1);
$l16 = ($l3 + (__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t5 = __loadI64($l16 + 8);
$l6 = $t5;
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l6 === 0);
if ($t6) { break 7; }
do {
do {
$t7 = __loadI32($l16);
$l7 = ($t7 + $l1) & 0xFFFFFFFF;
$t8 = __loadI64((($l7 + 16) & 0xFFFFFFFF));
$l17 = $t8;
$t9 = __loadI64((($l7 + 8) & 0xFFFFFFFF));
$l18 = (int)(($l17 < -6917529027641081856));
$t10 = ((($l18) ? ((__shru64($l17, 56)) & 31) : $t9) !== $l8);
if ($t10) { break 1; }
$t11 = __loadI32($l7);
$t12 = F20::run(($l18) ? $l7 : $t11, $l9, $l10);
$t13 = ($t12 === 0);
if ($t13) { break 2; }
} while (false);
$l6 = __add64($l6, -1);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t14 = __ltu64($l13, $l14);
if ($t14) { break 1; }
$t15 = ($l13 === -1);
if ($t15) { break 3; }
F68::run($l5, $l12, $l13, $l14, 8, 2488046487);
$t16 = __loadI32($l5);
$l12 = $t16;
$t17 = __loadI64($l5 + 8);
$l14 = $t17;
} while (false);
__storeI64((($l12 + (((($l13 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l11);
$l13 = __add64($l13, 1);
break 6;
} while (false);
do {
do {
do {
$t18 = ($l13 === 0);
if ($t18) { break 1; }
$t19 = (__s32($l0) < __s32(0));
if ($t19) { break 2; }
$l1 = (($l0 > 1)) ? $l0 : 1;
$l6 = $l1;
$t20 = __ltu64($l13, $l6);
if ($t20) { break 3; }
$t21 = __loadI64((((($l12 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF));
$l6 = $t21;
$t22 = ($l14 === 0);
if ($t22) { break 11; }
F70::run($l12);
break 11;
} while (false);
$t23 = ($l14 === 0);
if ($t23) { break 6; }
F70::run($l12);
break 6;
} while (false);
$t24 = ($l0 === 2147483648);
if ($t24) { break 3; }
do {
$l6 = ((0 - $l0) & 0xFFFFFFFF);
$t25 = __ltu64($l13, $l6);
if ($t25) { break 1; }
$t26 = __loadI64((((($l12 + (($l0 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + (((($l13 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l6 = $t26;
$t27 = ($l14 === 0);
if ($t27) { break 10; }
F70::run($l12);
break 10;
} while (false);
do {
$t28 = ($l14 === 0);
if ($t28) { break 1; }
F70::run($l12);
} while (false);
$l6 = __sub64($l13, $l6);
break 9;
} while (false);
do {
$t29 = ($l14 === 0);
if ($t29) { break 1; }
F70::run($l12);
} while (false);
$l6 = __sub64($l6, $l13);
$l17 = __add64($l2, $l6);
$t30 = (((int)(($l6 < 0))) !== ((int)(($l17 < $l2))));
if ($t30) { break 3; }
$l6 = __add64($l17, -1);
$t31 = ($l6 < $l17);
if ($t31) { break 8; }
F38::run(1244023243, 107);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F44::run(1244023243, 44);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1244023243, 61);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1244023243, 108);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = $l2;
break 4;
} while (false);
$l11 = $l15;
continue 1;
}
} while (false);
do {
$t32 = (__s32($l0) > __s32(0));
if ($t32) { break 1; }
$l6 = 0;
$t33 = (__s32($l0) > __s32(4294967295));
if ($t33) { break 2; }
do {
$l17 = __add64($l2, 1);
$t34 = ($l17 < $l2);
if ($t34) { break 1; }
$l6 = __s32($l0);
$t35 = (int)(($l6 < 0));
$l6 = __add64($l17, $l6);
$t36 = ($t35 === ((int)(($l6 < $l17))));
if ($t36) { break 3; }
F38::run(1244023243, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1244023243, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = __add64($l0, -1);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 16) & 0xFFFFFFFF;
return $l6;
}
}
