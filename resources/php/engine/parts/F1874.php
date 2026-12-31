<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1874 {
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
$l13 = 0;
$l14 = 0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = __loadI64($l1 + 2840);
$l4 = $t0;
$t1 = ($l4 === 0);
if ($t1) { break 1; }
$l5 = 0;
do {
$t2 = __loadI64($l1 + 1344);
$l6 = $t2;
$t3 = !__ltu64($l2, $l6);
if ($t3) { break 1; }
$t4 = __loadI32($l1 + 1336);
$t5 = __loadI32((($t4 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l5 = $t5;
} while (false);
do {
$t6 = __loadI64($l1 + 264);
$l7 = $t6;
$t7 = !__ltu64($l5, $l7);
if ($t7) { break 1; }
$t8 = __loadI32($l1 + 256);
$l8 = $t8;
$l5 = ($l8 + (__mul32($l5, 2936))) & 0xFFFFFFFF;
$t9 = __loadI64((($l5 + 2248) & 0xFFFFFFFF));
$l9 = $t9;
$l10 = (__shru64($l9, 56)) & 31;
$t10 = __loadI64((($l5 + 2240) & 0xFFFFFFFF));
$l11 = $t10;
$t11 = (((($l9 < -6917529027641081856)) ? $l10 : $l11) === 0);
if ($t11) { break 2; }
F544::run(($l3 + 8) & 0xFFFFFFFF, ($l1 + 1360) & 0xFFFFFFFF, $l2);
do {
do {
$t12 = __loadI64($l3 + 8);
$l12 = $t12;
$t13 = (($l12 & 255) !== 1);
if ($t13) { break 1; }
$l2 = 0;
do {
$l12 = __shru64($l12, 32);
$t14 = !__ltu64($l12, $l6);
if ($t14) { break 1; }
$t15 = __loadI32($l1 + 1336);
$t16 = __loadI32((($t15 + (((($l12 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l2 = $t16;
} while (false);
do {
$t17 = !__ltu64($l2, $l7);
if ($t17) { break 1; }
__storeI32($l3 + 28, 0);
$l2 = ($l8 + (__mul32($l2, 2936))) & 0xFFFFFFFF;
$t18 = __loadI64($l2 + 2248);
$l7 = $t18;
$l13 = (int)(($l7 === 0));
$l6 = ($l13) ? 0 : -5764607523034234880;
__storeI64($l3 + 40, $l6);
$t19 = __loadI32($l2 + 2232);
$l14 = (int)(($l7 < -6917529027641081856));
$l8 = ($l14) ? (($l2 + 2232) & 0xFFFFFFFF) : $t19;
__storeI32($l3 + 24, $l8);
$t20 = __loadI64($l2 + 2240);
$l7 = ($l14) ? ((__shru64($l7, 56)) & 31) : $t20;
__storeI64($l3 + 32, $l7);
$t21 = $l13;
if ($t21) { break 3; }
F179::run(($l3 + 24) & 0xFFFFFFFF);
$t22 = __loadI64((($l5 + 2248) & 0xFFFFFFFF));
$l9 = $t22;
$l10 = (__shru64($l9, 56)) & 31;
$t23 = __loadI64((($l5 + 2240) & 0xFFFFFFFF));
$l11 = $t23;
$t24 = __loadI64($l3 + 40);
$l6 = $t24;
$t25 = __loadI64($l3 + 32);
$l7 = $t25;
$t26 = __loadI32($l3 + 24);
$l8 = $t26;
break 3;
} while (false);
F41::run(58792872, 41);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = 0;
__storeI64($l3 + 28, 0);
$l8 = 309776;
__storeI32($l3 + 24, 309776);
__storeI64($l3 + 36, 0);
__storeI32($l3 + 44, 0);
$l7 = 0;
} while (false);
$l13 = ($l5 + 2232) & 0xFFFFFFFF;
do {
do {
$l2 = (int)(($l9 < -6917529027641081856));
$l14 = (int)(($l6 < -6917529027641081856));
$l9 = ($l14) ? ((__shru64($l6, 56)) & 31) : $l7;
$t27 = ((($l2) ? $l10 : $l11) === $l9);
if ($t27) { break 1; }
$l8 = 0;
break 2;
} while (false);
do {
$t28 = (((int)(($l9 === 0))) === 0);
if ($t28) { break 1; }
$l8 = 1;
break 2;
} while (false);
$t29 = __loadI32($l13);
$t30 = F20::run(($l2) ? $l13 : $t29, ($l14) ? (($l3 + 24) & 0xFFFFFFFF) : $l8, ($l9 & 0xFFFFFFFF));
$l8 = (int)(($t30 === 0));
} while (false);
do {
$t31 = ($l6 < 1);
if ($t31) { break 1; }
F61::run(($l3 + 24) & 0xFFFFFFFF);
} while (false);
$l2 = 0;
$t32 = $l8;
if ($t32) { break 3; }
$t33 = __loadI64((($l5 + 2248) & 0xFFFFFFFF));
$l9 = $t33;
$t34 = __loadI64((($l5 + 2240) & 0xFFFFFFFF));
$l14 = (int)(($l9 < -6917529027641081856));
$l6 = ($l14) ? ((__shru64($l9, 56)) & 31) : $t34;
$l8 = ($l6 & 0xFFFFFFFF);
$t35 = __loadI32($l5 + 2232);
$l13 = ($l14) ? $l13 : $t35;
$t36 = __loadI32($l1 + 2832);
$l1 = $t36;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t37 = ($l4 === 0);
if ($t37) { break 4; }
do {
do {
$t38 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$l9 = $t38;
$t39 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
$l5 = (int)(($l9 < -6917529027641081856));
$t40 = ((($l5) ? ((__shru64($l9, 56)) & 31) : $t39) !== $l6);
if ($t40) { break 1; }
$t41 = ($l6 === 0);
if ($t41) { break 2; }
$t42 = __loadI32($l1);
$t43 = F20::run(($l5) ? $l1 : $t42, $l13, $l8);
$t44 = ($t43 === 0);
if ($t44) { break 2; }
} while (false);
$l4 = __add64($l4, -1);
$l1 = ($l1 + 40) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t45 = __loadF64($l1 + 32);
__storeF64($l0 + 16, $t45);
$t46 = __loadF64($l1 + 24);
__storeF64($l0 + 8, $t46);
$l2 = 1;
break 3;
} while (false);
F41::run(58792872, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = 0;
} while (false);
__storeI328($l0, $l2);
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
}
}
