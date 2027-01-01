<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F729 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0;
$l6 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
do {
do {
do {
do {
do {
$t0 = __loadI64($l0 + 5672);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 6020);
$t3 = $t2;
if ($t3) { break 1; }
$t4 = __loadI64($l0 + 5744);
$l7 = $t4;
$t5 = __loadI64($l0 + 5976);
$l8 = $t5;
$l7 = (__ltu64($l7, $l8)) ? $l7 : $l8;
$l9 = (__ltu64($l7, $l1)) ? $l1 : $l7;
$l10 = ((int)(($l2 !== 2294967296))) & ((int)((__s32($l2) < __s32(0))));
$l11 = ($l0 + 2808) & 0xFFFFFFFF;
$l12 = ($l0 + 4704) & 0xFFFFFFFF;
$l13 = ($l0 + 4952) & 0xFFFFFFFF;
$l14 = ($l0 + 4112) & 0xFFFFFFFF;
$l15 = ($l0 + 5616) & 0xFFFFFFFF;
$l16 = ($l0 + 5424) & 0xFFFFFFFF;
$l17 = ($l1 & 0xFFFFFFFF);
$l2 = __mul32($l17, 920);
$l17 = __mul32($l17, 248);
$l18 = ((($l6 + 24) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l19 = ($l6 + 8) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l9 === $l1);
if ($t6) { break 2; }
$t7 = __loadI64($l0 + 5456);
$l7 = $t7;
$t8 = !__ltu64($l1, $l7);
if ($t8) { break 3; }
do {
$t9 = __loadI32($l0 + 5448);
$l20 = $t9;
$t10 = __loadI64((((($l20 + $l2) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF));
$t11 = ($t10 === 0);
if ($t11) { break 1; }
do {
$t12 = __loadI64($l0 + 5464);
$t13 = ($t12 !== 0);
if ($t13) { break 1; }
__storeI64($l6 + 120, 0);
__storeI64($l6 + 112, $l7);
__storeI32($l6 + 108, 0);
__storeI32($l6 + 104, $l20);
F562::run(($l6 + 104) & 0xFFFFFFFF, $l7, $l7, 1760136909);
$t14 = __loadI32($l6 + 104);
$l20 = $t14;
$t15 = __loadI64($l6 + 112);
$l7 = $t15;
$t16 = __loadI64($l6 + 120);
__storeI64($l0 + 5464, $t16);
__storeI64($l0 + 5456, $l7);
__storeI32($l0 + 5452, 0);
__storeI32($l0 + 5448, $l20);
} while (false);
$l20 = ($l20 + $l2) & 0xFFFFFFFF;
$l21 = ($l20 + 592) & 0xFFFFFFFF;
$t17 = __loadI64($l21);
$l7 = $t17;
__storeI64($l21, 0);
$l21 = ($l20 + 600) & 0xFFFFFFFF;
$t18 = __loadI64($l21);
$l8 = $t18;
__storeI64($l21, 0);
$l20 = ($l20 + 608) & 0xFFFFFFFF;
$t19 = __loadI64($l20);
$l22 = $t19;
__storeI64($l20, 0);
__storeI64($l6 + 96, $l22);
__storeI64($l6 + 88, $l8);
__storeI64($l6 + 80, $l7);
$t20 = __loadI64($l0 + 5432);
$l7 = $t20;
F455::run($l15, 0);
$t21 = __loadI64($l0 + 5456);
$t22 = !__ltu64($l1, $t21);
if ($t22) { break 5; }
$t23 = __loadI32($l0 + 5448);
F696::run(($l6 + 48) & 0xFFFFFFFF, ($t23 + $l2) & 0xFFFFFFFF);
F333::run($l15, ($l6 + 80) & 0xFFFFFFFF, $l14, $l13, $l12, $l16, $l3, $l4, $l5, ($l6 + 48) & 0xFFFFFFFF);
do {
$t24 = __loadI64($l0 + 5672);
$l8 = $t24;
$t25 = ($l8 === 0);
if ($t25) { break 1; }
$t26 = __loadI64($l0 + 5456);
$t27 = !__ltu64($l1, $t26);
if ($t27) { break 7; }
$t28 = __loadI32($l0 + 5664);
$l20 = $t28;
$t29 = __loadI32($l0 + 5448);
$l21 = ($t29 + $l2) & 0xFFFFFFFF;
$t30 = __loadF64((($l21 + 472) & 0xFFFFFFFF));
$l23 = $t30;
$t31 = __loadF64((($l21 + 464) & 0xFFFFFFFF));
$l24 = $t31;
$t32 = __loadI328U($l0 + 6044);
$l21 = $t32;
do {
$t33 = __loadI64($l0 + 5680);
$t34 = ($t33 !== 0);
if ($t34) { break 1; }
__storeI64($l6 + 120, 0);
__storeI64($l6 + 112, $l8);
__storeI32($l6 + 108, 0);
__storeI32($l6 + 104, $l20);
F698::run(($l6 + 104) & 0xFFFFFFFF, $l8, $l8, 1760136909);
$t35 = __loadI32($l6 + 104);
$l20 = $t35;
$t36 = __loadI64($l6 + 112);
$l8 = $t36;
$t37 = __loadI64($l6 + 120);
__storeI64($l0 + 5680, $t37);
__storeI64($l0 + 5672, $l8);
__storeI32($l0 + 5668, 0);
__storeI32($l0 + 5664, $l20);
} while (false);
$t38 = F699::run($l11, $l20, $l24, $l23, $l15, $l3, $l21);
$l20 = $t38;
$t39 = __loadI64($l0 + 5744);
$l8 = $t39;
do {
do {
do {
$t40 = ($l10 === 0);
if ($t40) { break 1; }
$t41 = !__ltu64($l1, $l8);
if ($t41) { break 11; }
__storeI64($l18, 0);
__storeI64($l18 + 8, 0);
__storeI32($l6 + 24, $l20);
$t42 = __loadI32($l0 + 5736);
$l20 = $t42;
$l21 = ($l6 + 24) & 0xFFFFFFFF;
$l25 = 120;
$t43 = __loadI64($l0 + 5752);
$t44 = ($t43 === 0);
if ($t44) { break 2; }
break 3;
} while (false);
$t45 = !__ltu64($l1, $l8);
if ($t45) { break 11; }
__storeI64($l19, 0);
__storeI64($l19 + 8, 0);
__storeI32($l6, $l20);
$t46 = __loadI32($l0 + 5736);
$l20 = $t46;
$l21 = $l6;
$l25 = 144;
$t47 = __loadI64($l0 + 5752);
$t48 = (((int)(($t47 === 0))) === 0);
if ($t48) { break 2; }
} while (false);
__storeI64($l6 + 120, 0);
__storeI64($l6 + 112, $l8);
__storeI32($l6 + 108, 0);
__storeI32($l6 + 104, $l20);
F700::run(($l6 + 104) & 0xFFFFFFFF, $l8, $l8, 1760136909);
$t49 = __loadI32($l6 + 104);
$l20 = $t49;
$t50 = __loadI64($l6 + 112);
$l8 = $t50;
$t51 = __loadI64($l6 + 120);
__storeI64($l0 + 5752, $t51);
__storeI64($l0 + 5744, $l8);
__storeI32($l0 + 5740, 0);
__storeI32($l0 + 5736, $l20);
} while (false);
F701::run(((($l20 + $l25) & 0xFFFFFFFF) + $l17) & 0xFFFFFFFF, $l21);
} while (false);
F461::run($l16, $l7);
} while (false);
$l1 = __add64($l1, 1);
$l2 = ($l2 + 920) & 0xFFFFFFFF;
$l17 = ($l17 + 248) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l6 + 128) & 0xFFFFFFFF;
return;
} while (false);
F48::run(880068454, 31);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(880068454, 69);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(880068454, 87);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(880068454, 111);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(880068454, 121);
throw new \RuntimeException('wasm trap: unreachable');
}
}
