<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1221 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l10 = 0;
do {
$l11 = (int)(($l1 === 0));
$t0 = $l11;
if ($t0) { break 1; }
$t1 = F295::run($l1, 1, 3253753787);
$l10 = ($t1 & 0xFFFFFFFF);
$l12 = ($l1 & 0xFFFFFFFF);
$t2 = ($l12 === 0);
if ($t2) { break 1; }
__fill($__bloodpdfEngineM, $l10, 1, $l12);
} while (false);
$l13 = 0;
$l14 = 0;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = ($l13 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l1 === $l13);
if ($t3) { break 2; }
$t4 = ($l7 === $l13);
if ($t4) { break 5; }
do {
do {
$t5 = __loadI328U((($l6 + $l12) & 0xFFFFFFFF));
$t6 = $t5;
if ($t6) { break 1; }
$t7 = !__ltu64($l13, $l3);
if ($t7) { break 6; }
$t8 = __loadI328U((($l2 + $l12) & 0xFFFFFFFF));
$t9 = $t8;
if ($t9) { break 2; }
} while (false);
$l13 = __add64($l13, 1);
$l12 = ($l12 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l13 = __add64($l13, 1);
__storeI328((($l10 + $l12) & 0xFFFFFFFF), 0);
$l14 = 1;
continue 2;
} while (false);
break;
}
$t10 = (($l14 & 1) === 0);
if ($t10) { break 4; }
$l15 = $l8 - $l9;
$l16 = 0;
$l9 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t11 = ($l16 === 64);
if ($t11) { break 4; }
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l17 = 0.0;
$l18 = 0;
$l8 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = ($l18 & 0xFFFFFFFF);
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = $l14;
$l13 = $l18;
$t12 = ($l1 === $l13);
if ($t12) { break 2; }
$t13 = ($l7 === $l13);
if ($t13) { break 3; }
$l14 = ($l12 + 1) & 0xFFFFFFFF;
$l18 = __add64($l13, 1);
$t14 = __loadI328U((($l6 + $l12) & 0xFFFFFFFF));
$t15 = $t14;
if ($t15) { continue 1; }
break;
}
do {
$t16 = __loadI328U((($l10 + $l12) & 0xFFFFFFFF));
$t17 = ($t16 === 0);
if ($t17) { break 1; }
$t18 = __loadF64((($l0 + (($l12 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l8 = $l8 - $t18;
continue 6;
} while (false);
$t19 = __ltu64($l13, $l5);
if ($t19) { break 3; }
F48::run(1626876893, 78);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = 0.0;
$t20 = ($l8 <= (0.0));
if ($t20) { break 8; }
$t21 = ($l17 <= (0.0));
if ($t21) { break 8; }
$t22 = F152::run(1.0, $l17);
$l9 = __fdiv($l8, $t22);
$l19 = 0;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = ($l13 & 0xFFFFFFFF);
$l12 = ($l10 + $l14) & 0xFFFFFFFF;
$l20 = ($l14 << (3 & 31)) & 0xFFFFFFFF;
$l14 = ($l4 + $l20) & 0xFFFFFFFF;
$l20 = ($l0 + $l20) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t23 = ($l1 === $l13);
if ($t23) { break 2; }
do {
do {
$t24 = __loadI328U($l12);
$t25 = $t24;
if ($t25) { break 1; }
$t26 = !__ltu64($l13, $l5);
if ($t26) { break 8; }
$t27 = __loadF64($l14);
$t28 = F152::run(0.0, $t27);
$t29 = __loadF64($l20);
$t30 = (($l9 * $t28) < ($t29 + (-0.0001)));
if ($t30) { break 2; }
} while (false);
$l13 = __add64($l13, 1);
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$l14 = ($l14 + 8) & 0xFFFFFFFF;
$l20 = ($l20 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l13 = __add64($l13, 1);
$l19 = 1;
__storeI328($l12, 1);
continue 2;
} while (false);
break;
}
$t31 = $l19 & 1;
if ($t31) { continue 5; }
break 8;
} while (false);
F48::run(1626876893, 56);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t32 = __loadF64((($l4 + (($l12 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t33 = F152::run(0.0, $t32);
$l17 = $l17 + $t33;
continue 2;
} while (false);
break;
}
break;
}
F48::run(1626876893, 122);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1626876893, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1626876893, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l18 = 0;
$l21 = 0;
$l8 = 0.0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = ($l18 & 0xFFFFFFFF);
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = $l14;
$l13 = $l18;
$t34 = ($l1 === $l13);
if ($t34) { break 2; }
$t35 = ($l7 === $l13);
if ($t35) { break 3; }
$l14 = ($l12 + 1) & 0xFFFFFFFF;
$l18 = __add64($l13, 1);
$t36 = __loadI328U((($l6 + $l12) & 0xFFFFFFFF));
$t37 = $t36;
if ($t37) { continue 1; }
break;
}
do {
$t38 = __loadI328U((($l10 + $l12) & 0xFFFFFFFF));
$t39 = ($t38 === 0);
if ($t39) { break 1; }
$t40 = __loadF64((($l0 + (($l12 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $l15 - $t40;
continue 6;
} while (false);
$t41 = __ltu64($l13, $l5);
if ($t41) { break 3; }
F48::run(1626876893, 184);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t42 = !__ltu64(1, $l21);
if ($t42) { break 7; }
$t43 = (((int)(($l8 >= (1.0)))) === 0);
if ($t43) { break 7; }
$t44 = (((int)(($l15 > (0.0)))) === 0);
if ($t44) { break 7; }
$t45 = F1210::run($l15 * (85.33333333333333));
$l18 = __sat_s64($t45);
$l22 = 0;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = ($l13 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t46 = ($l1 === $l13);
if ($t46) { break 10; }
$t47 = ($l7 === $l13);
if ($t47) { break 5; }
do {
do {
$t48 = __loadI328U((($l6 + $l12) & 0xFFFFFFFF));
$t49 = $t48;
if ($t49) { break 1; }
$t50 = __loadI328U((($l10 + $l12) & 0xFFFFFFFF));
$t51 = ($t50 !== 1);
if ($t51) { break 2; }
} while (false);
$l13 = __add64($l13, 1);
$l12 = ($l12 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t52 = !__ltu64($l13, $l5);
if ($t52) { break 6; }
$l12 = ($l12 << (3 & 31)) & 0xFFFFFFFF;
$t53 = __loadF64((($l4 + $l12) & 0xFFFFFFFF));
$t54 = F152::run(0.0, $t53);
$l9 = $t54;
$l3 = $l18;
do {
$l22 = __add64($l22, 1);
$t55 = ($l22 === $l21);
if ($t55) { break 1; }
$l3 = $l18;
$t56 = ($l8 <= $l9);
if ($t56) { break 1; }
$l3 = __sat_s64((\floor((__fdiv(($l9 * ((float)$l18)), $l8)))));
} while (false);
$t57 = (int)(($l18 < $l3));
$l18 = __sub64($l18, $l3);
$t58 = ($t57 !== ((int)(($l18 < 0))));
if ($t58) { break 7; }
$l13 = __add64($l13, 1);
$l8 = $l8 - $l9;
$l9 = ((float)$l3) * (0.01171875);
$l12 = ($l0 + $l12) & 0xFFFFFFFF;
$t59 = __loadF64($l12);
$t60 = (((int)(($l9 > $t59))) === 0);
if ($t60) { continue 1; }
__storeF64($l12, $l9);
continue 1;
}
} while (false);
F48::run(1626876893, 161);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l21 = __add64($l21, 1);
$t61 = __loadF64((($l4 + (($l12 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t62 = F152::run(0.0, $t61);
$l8 = $l8 + $t62;
continue 2;
} while (false);
break;
}
F48::run(1626876893, 224);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1626876893, 240);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1626876893, 264);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t63 = $l11;
if ($t63) { break 1; }
F85::run($l10);
} while (false);
$l13 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t64 = ($l1 === $l13);
if ($t64) { break 5; }
do {
$t65 = ($l7 === $l13);
if ($t65) { break 1; }
do {
$t66 = __loadI328U($l6);
$t67 = $t66;
if ($t67) { break 1; }
$t68 = !__ltu64($l13, $l3);
if ($t68) { break 4; }
$t69 = __loadI328U($l2);
$t70 = ($t69 !== 1);
if ($t70) { break 1; }
$t71 = !__ltu64($l13, $l5);
if ($t71) { break 5; }
$t72 = __loadF64($l4);
$t73 = F152::run(0.0, $t72);
$t74 = F621::run($l9 * $t73);
$l8 = $t74;
$t75 = __loadF64($l0);
$t76 = (((int)(($l8 > $t75))) === 0);
if ($t76) { break 1; }
__storeF64($l0, $l8);
} while (false);
$l13 = __add64($l13, 1);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l0 = ($l0 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(1626876893, 298);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1626876893, 301);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1626876893, 309);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t77 = $l11;
if ($t77) { break 1; }
F85::run($l10);
} while (false);
}
}
