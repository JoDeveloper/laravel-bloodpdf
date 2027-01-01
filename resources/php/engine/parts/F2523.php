<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2523 {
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
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
do {
do {
do {
do {
$t0 = !__ltu64($l2, $l3);
if ($t0) { break 1; }
$l6 = __sub64($l3, $l2);
F2544::run($l0, $l6);
$l7 = 1;
do {
$t1 = __loadI32($l0 + 544);
$t2 = __loadI32($l0 + 548);
$l8 = ((int)(($t1 !== 0))) & ((int)(($t2 === 0)));
$t3 = $l8;
if ($t3) { break 1; }
$t4 = __loadI32($l0 + 556);
$t5 = $t4;
if ($t5) { break 1; }
$t6 = F2540::run($l0);
$l7 = (int)((($t6 & 255) === 0));
} while (false);
$t7 = F2529::run($l0);
$l9 = $t7;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t8 = __loadI64($l0 + 304);
$t9 = !__ltu64($l9, $t8);
if ($t9) { break 1; }
do {
$t10 = __loadI32($l0 + 296);
$t11 = __loadI32((($t10 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t11;
$t12 = (($l7 & ((int)(($l9 !== 4294967295)))) !== 1);
if ($t12) { break 1; }
$t13 = __loadI64($l0 + 280);
$l10 = $l9;
$t14 = !__ltu64($l10, $t13);
if ($t14) { break 3; }
$t15 = __loadI32($l0 + 272);
$l7 = ($t15 + (__mul32($l9, 28))) & 0xFFFFFFFF;
$t16 = __loadI328U((($l7 + 26) & 0xFFFFFFFF));
$t17 = ($t16 !== 2);
if ($t17) { break 1; }
$t18 = __loadI6432U($l7 + 16);
$l11 = $t18;
$t19 = __loadI6432U($l7 + 12);
$l12 = __add64($l11, $t19);
$t20 = __loadI64($l0 + 376);
$t21 = ($l12 !== $t20);
if ($t21) { break 1; }
$l7 = ($l0 + 368) & 0xFFFFFFFF;
do {
$t22 = (($l4 & 1) === 0);
if ($t22) { break 1; }
F2542::run($l1, $l2, $l3, 0, $l7);
break 12;
} while (false);
$t23 = __loadI64($l1 + 16);
$l13 = $t23;
$t24 = __loadI64($l1 + 8);
$l4 = (int)(($l13 < -6917529027641081856));
$l13 = ($l4) ? ((__shru64($l13, 56)) & 31) : $t24;
$t25 = !__ltu64($l13, $l3);
if ($t25) { break 10; }
F48::run(827890246, 101);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = ($l0 + 368) & 0xFFFFFFFF;
$t26 = __loadI64($l0 + 376);
$l10 = $t26;
do {
$t27 = $l4 & 1;
if ($t27) { break 1; }
$t28 = __loadI64($l1 + 16);
$l11 = $t28;
$t29 = __loadI64($l1 + 8);
$l4 = (int)(($l11 < -6917529027641081856));
$l11 = ($l4) ? ((__shru64($l11, 56)) & 31) : $t29;
$t30 = !__ltu64($l11, $l3);
if ($t30) { break 4; }
F48::run(827890246, 145);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F2542::run($l1, $l2, $l3, 0, $l9);
break 4;
} while (false);
F48::run(827890246, 39);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(827890246, 55);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t31 = __loadI32($l1);
$l4 = ($l4) ? $l1 : $t31;
$l1 = ($l4 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t32 = __loadI328S($l1);
$t33 = (__s32($t32) <= __s32(4294967231));
if ($t33) { break 2; }
do {
$t34 = ($l3 === $l11);
if ($t34) { break 1; }
$t35 = __loadI328S((($l4 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t36 = (__s32($t35) <= __s32(4294967231));
if ($t36) { break 4; }
} while (false);
F98::run($l9, $l1, $l6);
} while (false);
$t37 = __loadI64($l0 + 376);
$l3 = $t37;
$l2 = __sub64($l3, $l10);
$t38 = __ltu64($l3, $l2);
if ($t38) { break 3; }
$t39 = ($l2 === 0);
if ($t39) { break 7; }
do {
$t40 = __loadI32($l0 + 556);
$t41 = ($t40 === 0);
if ($t41) { break 1; }
$t42 = !__ltu64($l10, $l3);
if ($t42) { break 8; }
__storeI64($l0 + 376, $l10);
break 8;
} while (false);
do {
$t43 = $l8;
if ($t43) { break 1; }
$l3 = (__ltu64($l3, $l2)) ? 0 : $l2;
$t44 = __loadI32($l9);
$l4 = ($l10 & 0xFFFFFFFF);
$l1 = ($t44 + $l4) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t45 = ($l3 === 0);
if ($t45) { break 2; }
$t46 = ($l3 === 0);
if ($t46) { break 6; }
do {
$t47 = __loadI328U($l1);
$l9 = ($t47 + 4294967287) & 0xFFFFFFFF;
$t48 = ($l9 > 23);
if ($t48) { break 1; }
$t49 = ((((1 << ($l9 & 31)) & 0xFFFFFFFF) & 8388635) === 0);
if ($t49) { break 1; }
$l3 = __add64($l3, -1);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t50 = F2540::run($l0);
$l3 = $t50;
$t51 = (($l3 & 255) !== 1);
if ($t51) { break 1; }
$t52 = F2541::run($l0, ((__shru64($l3, 32)) & 0xFFFFFFFF), 2, 0, 0, $l4, ($l2 & 0xFFFFFFFF));
break 8;
} while (false);
$t53 = F2531::run($l0, 2, 0, $l8, ($l10 & 0xFFFFFFFF), ($l2 & 0xFFFFFFFF));
break 7;
} while (false);
F52::run(827890246, 145);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(827890246, 145);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(827890246, 154);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(974986058, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t54 = __loadI32($l1);
$l4 = ($l4) ? $l1 : $t54;
$l1 = ($l4 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t55 = __loadI328S($l1);
$t56 = (__s32($t55) <= __s32(4294967231));
if ($t56) { break 3; }
do {
$t57 = ($l3 === $l13);
if ($t57) { break 1; }
$t58 = __loadI328S((($l4 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t59 = (__s32($t58) <= __s32(4294967231));
if ($t59) { break 5; }
} while (false);
F98::run($l7, $l1, $l6);
} while (false);
$t60 = __loadI64($l0 + 376);
$l3 = $t60;
$l2 = __sub64($l3, $l12);
$t61 = __ltu64($l3, $l2);
if ($t61) { break 4; }
$l3 = __add64($l11, $l2);
$t62 = __ltu64($l3, $l11);
if ($t62) { break 5; }
$t63 = __loadI64($l0 + 280);
$l2 = $t63;
$t64 = !__ltu64($l10, $l2);
if ($t64) { break 6; }
$t65 = __loadI32($l0 + 272);
$l1 = $t65;
$l4 = ($l3 & 0xFFFFFFFF);
do {
$t66 = __loadI64($l0 + 288);
$t67 = ($t66 !== 0);
if ($t67) { break 1; }
__storeI64($l5 + 24, 0);
__storeI64($l5 + 16, $l2);
__storeI32($l5 + 12, 0);
__storeI32($l5 + 8, $l1);
F680::run(($l5 + 8) & 0xFFFFFFFF, $l2, $l2, 1655780493);
$t68 = __loadI32($l5 + 8);
$l1 = $t68;
$t69 = __loadI64($l5 + 16);
$l3 = $t69;
$t70 = __loadI64($l5 + 24);
__storeI64($l0 + 288, $t70);
__storeI64($l0 + 280, $l3);
__storeI32($l0 + 276, 0);
__storeI32($l0 + 272, $l1);
} while (false);
__storeI32((((($l1 + (__mul32($l9, 28))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF), $l4);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
return;
} while (false);
F52::run(827890246, 101);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(827890246, 101);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(827890246, 110);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(827890246, 123);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(827890246, 116);
throw new \RuntimeException('wasm trap: unreachable');
}
}
