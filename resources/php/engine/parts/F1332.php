<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1332 {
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
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l6 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F120::run(($l6 + 72) & 0xFFFFFFFF, $l4, $l5);
$t0 = __loadI32($l6 + 72);
$l7 = $t0;
$t1 = __loadI64($l6 + 80);
$l8 = $t1;
$t2 = F2312::run($l4, $l7, $l8);
$l9 = $t2;
$t3 = __loadI64($l4 + 8);
$l10 = $t3;
$t4 = __loadI64($l4 + 16);
$l11 = $t4;
F160::run(($l6 + 176) & 0xFFFFFFFF, $l4, $l5);
$l12 = (($l11 < -6917529027641081856)) ? ((__shru64($l11, 56)) & 31) : $l10;
$l13 = ($l6 + 176) & 0xFFFFFFFF;
$t5 = __loadI64($l6 + 184);
$l14 = $t5;
$l15 = $l5;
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
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = __loadI32($l13);
$l13 = $t6;
$t7 = (($l13 & 4294967294) !== 8204);
if ($t7) { break 2; }
$l10 = __add64($l15, $l14);
$t8 = __ltu64($l10, $l15);
if ($t8) { break 3; }
$t9 = !__ltu64($l10, $l12);
if ($t9) { break 2; }
F160::run(($l6 + 120) & 0xFFFFFFFF, $l4, $l10);
$l13 = ($l6 + 120) & 0xFFFFFFFF;
$t10 = __loadI64($l6 + 128);
$l14 = $t10;
$l15 = $l10;
continue 1;
}
} while (false);
$t11 = __loadI32($l3 + 1952);
$l16 = $t11;
$t12 = __loadI64((($l3 + 1960) & 0xFFFFFFFF));
$l17 = $t12;
$t13 = __loadI3216U($l3 + 3012);
$l18 = $t13;
$t14 = __loadI328U($l3 + 3049);
$l19 = $t14;
$t15 = F1173::run($l1, $l2, $l16, $l17, $l18, $l19, $l13);
$l20 = $t15;
$t16 = !__ltu64($l8, $l9);
if ($t16) { break 6; }
$t17 = __ltu64($l9, $l5);
if ($t17) { break 2; }
$t18 = __ltu64($l12, $l9);
if ($t18) { break 2; }
$t19 = __loadI32($l4);
$l13 = (($l11 < -6917529027641081856)) ? $l4 : $t19;
do {
$t20 = ($l5 === $l12);
if ($t20) { break 1; }
$t21 = __loadI328S((($l13 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t22 = (__s32($t21) <= __s32(4294967231));
if ($t22) { break 4; }
} while (false);
do {
$t23 = ($l9 === $l12);
if ($t23) { break 1; }
$t24 = __loadI328S((($l13 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t25 = (__s32($t24) <= __s32(4294967231));
if ($t25) { break 5; }
} while (false);
__storeI64($l6 + 16, -5764607523034234880);
__storeI32($l6 + 4, 0);
__storeI64($l6 + 8, __sub64($l9, $l5));
__storeI32($l6, ($l13 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF);
F976::run(($l6 + 248) & 0xFFFFFFFF, $l6);
$t26 = F344::run($l6, 1233280);
$l13 = $t26;
__storeI3216($l6 + 246, 1);
$t27 = __loadI32($l6 + 248);
$l21 = $t27;
$t28 = __loadI64($l6 + 256);
$l14 = $t28;
$l22 = (($l14 === 0)) ? 1298368 : $l21;
$l23 = ($l6 + 184) & 0xFFFFFFFF;
$t29 = __loadI64($l1 + 32);
$l15 = $t29;
$l24 = $l13 ^ 4294967295;
$l5 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t30 = ($l5 === 2);
if ($t30) { break 8; }
$l11 = __add64($l5, 1);
$l10 = 0;
$l13 = 0;
$t31 = __loadI328U((((($l6 + 246) & 0xFFFFFFFF) + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l25 = $t31;
$l26 = $l25 & 255;
$l27 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t32 = ($l15 !== $l10);
if ($t32) { break 1; }
$l5 = $l11;
continue 3;
} while (false);
do {
do {
$t33 = __loadI32($l1 + 24);
$l3 = ($t33 + $l13) & 0xFFFFFFFF;
$t34 = __loadI328U((($l3 + 1609) & 0xFFFFFFFF));
$t35 = ($t34 !== $l26);
if ($t35) { break 1; }
do {
$t36 = F2318::run($l3, $l22, $l14, 0);
$l28 = $t36;
$t37 = ($l24 | ((int)((($l28 & 65535) !== 0)))) & 1;
if ($t37) { break 1; }
$t38 = F2318::run($l3, $l22, $l14, 1);
$l28 = $t38;
} while (false);
$t39 = (($l28 & 65535) === 0);
if ($t39) { break 1; }
$t40 = F279::run($l3, $l28);
$t41 = (($t40 & 65535) === 0);
if ($t41) { break 1; }
$t42 = (($l25 & 1) === 0);
if ($t42) { break 2; }
F296::run(($l6 + 176) & 0xFFFFFFFF, $l3, $l10);
$t43 = __loadI328U($l6 + 176);
$t44 = ($t43 !== 1);
if ($t44) { break 1; }
__copy($__bloodpdfEngineM, ($l6 + 120) & 0xFFFFFFFF, $l23, 56);
__storeI64($l6 + 96, 0);
__storeI64($l6 + 104, 0);
__storeI64($l6 + 112, 0);
__storeI32($l6 + 92, 4278190080);
$t45 = F2038::run(($l6 + 96) & 0xFFFFFFFF, ($l6 + 120) & 0xFFFFFFFF, $l3, $l28, 0.0, 0.0, 1.0, ($l6 + 92) & 0xFFFFFFFF);
$l3 = $t45;
$t46 = __loadI32($l6 + 96);
$t47 = __loadI64($l6 + 104);
$t48 = __loadI64($l6 + 112);
F2314::run($t46, $t47, $t48);
$t49 = (($l3 & 1) === 0);
if ($t49) { break 1; }
$t50 = __loadI64($l6 + 264);
$t51 = (((int)(($t50 === 0))) === 0);
if ($t51) { break 5; }
break 6;
} while (false);
$l10 = __add64($l10, 1);
$l13 = ($l13 + 1624) & 0xFFFFFFFF;
$l27 = ($l27 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
break;
}
$t52 = __loadI64($l6 + 264);
$t53 = ($t52 === 0);
if ($t53) { break 2; }
} while (false);
F85::run($l21);
} while (false);
$l20 = ($l27 + 14) & 0xFFFFFFFF;
$t54 = ($l20 >= $l27);
if ($t54) { break 9; }
F45::run(1237494333, 93);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(817526842, 21);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1226677753, 26);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1226677753, 26);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(1226677753, 26);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t55 = __loadI64($l6 + 264);
$t56 = ($t55 === 0);
if ($t56) { break 1; }
F85::run($l21);
} while (false);
F120::run(($l6 + 56) & 0xFFFFFFFF, $l4, $l8);
$t57 = __loadI64($l6 + 64);
$l10 = $t57;
do {
do {
$t58 = __loadI32($l6 + 56);
$l13 = $t58;
$t59 = ($l13 === 65039);
if ($t59) { break 1; }
$l9 = $l10;
break 2;
} while (false);
$t60 = !__ltu64($l10, $l9);
if ($t60) { break 2; }
F120::run(($l6 + 40) & 0xFFFFFFFF, $l4, $l10);
$t61 = __loadI64($l6 + 48);
$l9 = $t61;
$t62 = __loadI32($l6 + 40);
$l13 = $t62;
} while (false);
do {
$t63 = ((($l13 + 4294839301) & 0xFFFFFFFF) < 5);
if ($t63) { break 1; }
$t64 = ($l13 !== 8419);
if ($t64) { break 2; }
} while (false);
$l28 = 0;
$t65 = ($l20 < 14);
if ($t65) { break 3; }
$t66 = F1257::run($l1, $l20, $l7);
$t67 = (($t66 & 1) === 0);
if ($t67) { break 3; }
$l10 = __add64($l20, -14);
$t68 = !__ltu64($l10, $l15);
if ($t68) { break 2; }
$t69 = __loadI32($l1 + 24);
$t70 = F79::run(($t69 + (__mul32((($l10 & 0xFFFFFFFF)), 1624))) & 0xFFFFFFFF, $l7);
$l28 = $t70;
break 4;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l28 = 0;
$l9 = $l8;
$t71 = !__ltu64($l9, $l12);
if ($t71) { break 4; }
F120::run(($l6 + 24) & 0xFFFFFFFF, $l4, $l9);
$t72 = __loadI32($l6 + 24);
$l13 = $t72;
$t73 = __loadI64($l6 + 32);
$l8 = $t73;
$t74 = F2312::run($l4, $l13, $l8);
$t75 = __ltu64($l8, $t74);
if ($t75) { break 4; }
$t76 = ((($l13 + 4294839301) & 0xFFFFFFFF) < 5);
if ($t76) { break 4; }
$t77 = ($l13 === 8419);
if ($t77) { break 4; }
$t78 = ((($l13 + 4294959090) & 0xFFFFFFFF) > 4294967293);
if ($t78) { continue 1; }
do {
$t79 = F80::run($l13);
$t80 = (($t79 & 1) === 0);
if ($t80) { break 1; }
$t81 = F1257::run($l1, $l20, $l13);
$t82 = $t81 & 1;
if ($t82) { continue 2; }
} while (false);
$t83 = F1173::run($l1, $l2, $l16, $l17, $l18, $l19, $l13);
$t84 = ($t83 !== $l20);
if ($t84) { break 4; }
continue 1;
}
} while (false);
F48::run(1226677753, 85);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = $l8;
} while (false);
__storeI3216($l0 + 16, $l28);
__storeI64($l0 + 8, $l9);
__storeI32($l0, $l20);
$__bloodpdfEngineG0 = ($l6 + 272) & 0xFFFFFFFF;
}
}
