<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1462 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0.0;
$l26 = 0;
$l27 = 0.0;
$l28 = 0.0;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = ($l12 <= (0.001));
if ($t0) { break 1; }
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$t2 = F270::run($l3, 1, 2621328133);
$l15 = $t2;
do {
$t3 = (($l13 & 1) === 0);
if ($t3) { break 1; }
$l16 = ($l15 & 0xFFFFFFFF);
$l17 = __add64($l3, 1);
$l18 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l18 === $l17);
if ($t4) { break 3; }
$l18 = __add64($l18, 1);
$l19 = 0.0;
$l20 = 0;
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
$l21 = ($l20 & 0xFFFFFFFF);
$l13 = ($l16 + $l21) & 0xFFFFFFFF;
$l21 = ($l2 + (($l21 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l3 === $l20);
if ($t5) { break 2; }
do {
do {
$t6 = __loadI328U($l13);
$t7 = $t6;
if ($t7) { break 1; }
$t8 = __loadI64($l21);
$l22 = $t8;
$t9 = !__ltu64($l22, $l7);
if ($t9) { break 6; }
$l23 = ($l22 & 0xFFFFFFFF);
$t10 = __loadI328U((($l6 + $l23) & 0xFFFFFFFF));
$t11 = $t10;
if ($t11) { break 2; }
$t12 = !__ltu64($l22, $l5);
if ($t12) { break 7; }
$t13 = !__ltu64($l22, $l1);
if ($t13) { break 8; }
$l24 = ($l23 << (3 & 31)) & 0xFFFFFFFF;
$t14 = __loadF64((($l0 + $l24) & 0xFFFFFFFF));
$t15 = __loadF64((($l4 + $l24) & 0xFFFFFFFF));
$t16 = (((int)(($t14 >= ($t15 + (-0.0001))))) === 0);
if ($t16) { break 2; }
__storeI328($l13, 1);
} while (false);
$l20 = __add64($l20, 1);
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l21 = ($l21 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l20 = __add64($l20, 1);
$l25 = 1.0;
do {
$t17 = (($l14 & 1) === 0);
if ($t17) { break 1; }
$t18 = !__ltu64($l22, $l11);
if ($t18) { break 7; }
$t19 = __loadF64((($l10 + (($l23 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t20 = F152::run(0.0001, $t19);
$l25 = $t20;
} while (false);
$l19 = $l19 + $l25;
continue 2;
} while (false);
break;
}
$t21 = ($l19 <= (0.0));
if ($t21) { break 13; }
$t22 = ($l12 <= (0.001));
if ($t22) { break 13; }
$l26 = 0;
$l27 = 0.0;
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l21 = ($l20 & 0xFFFFFFFF);
$l13 = ($l16 + $l21) & 0xFFFFFFFF;
$l21 = ($l2 + (($l21 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t23 = ($l3 === $l20);
if ($t23) { break 2; }
do {
do {
$t24 = __loadI328U($l13);
$t25 = $t24;
if ($t25) { break 1; }
$t26 = __loadI64($l21);
$l22 = $t26;
$l25 = 1.0;
do {
$t27 = (($l14 & 1) === 0);
if ($t27) { break 1; }
$t28 = !__ltu64($l22, $l11);
if ($t28) { break 11; }
$t29 = __loadF64((($l10 + (((($l22 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t30 = F152::run(0.0001, $t29);
$l25 = $t30;
} while (false);
$t31 = !__ltu64($l22, $l7);
if ($t31) { break 11; }
$l23 = ($l22 & 0xFFFFFFFF);
$t32 = __loadI328U((($l6 + $l23) & 0xFFFFFFFF));
$t33 = $t32;
if ($t33) { break 1; }
$t34 = !__ltu64($l22, $l1);
if ($t34) { break 12; }
$t35 = !__ltu64($l22, $l5);
if ($t35) { break 13; }
$l23 = ($l23 << (3 & 31)) & 0xFFFFFFFF;
$l24 = ($l0 + $l23) & 0xFFFFFFFF;
$t36 = __loadF64($l24);
$l28 = $t36;
$t37 = __loadF64((($l4 + $l23) & 0xFFFFFFFF));
$t38 = ($l12 * (__fdiv($l25, $l19))) + $l28;
$l25 = $t37;
$t39 = ($t38 >= ($l25 + (-0.0001)));
if ($t39) { break 2; }
} while (false);
$l20 = __add64($l20, 1);
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l21 = ($l21 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l20 = __add64($l20, 1);
__storeF64($l24, $l25);
$l26 = 1;
__storeI328($l13, 1);
$t40 = F152::run(0.0, $l25 - $l28);
$l27 = $l27 + $t40;
continue 2;
} while (false);
break;
}
$t41 = $l26 & 1;
if ($t41) { break 9; }
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t42 = ($l3 === 0);
if ($t42) { break 2; }
do {
$t43 = __loadI328U($l16);
$t44 = $t43;
if ($t44) { break 1; }
$t45 = __loadI64($l2);
$l20 = $t45;
$l25 = 1.0;
do {
$t46 = (($l14 & 1) === 0);
if ($t46) { break 1; }
$t47 = !__ltu64($l20, $l11);
if ($t47) { break 14; }
$t48 = __loadF64((($l10 + (((($l20 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t49 = F152::run(0.0001, $t48);
$l25 = $t49;
} while (false);
$t50 = !__ltu64($l20, $l1);
if ($t50) { break 15; }
$l13 = ($l0 + (((($l20 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t51 = __loadF64($l13);
__storeF64($l13, ($l12 * (__fdiv($l25, $l19))) + $t51);
} while (false);
$l3 = __add64($l3, -1);
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F85::run($l15 & 4294967295);
break 14;
} while (false);
F48::run(1310664066, 49);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1310664066, 57);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1310664066, 53);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1310664066, 77);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1310664066, 116);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1310664066, 129);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1310664066, 134);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1310664066, 139);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = $l12 - $l27;
continue 2;
} while (false);
break;
}
F48::run(1310664066, 200);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1310664066, 209);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F85::run($l15 & 4294967295);
$t52 = (((int)(($l12 > (0.001)))) === 0);
if ($t52) { break 1; }
$l19 = 0.0;
$l20 = 0;
$l23 = $l14 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = ($l2 + (((($l20 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t53 = ($l3 === $l20);
if ($t53) { break 2; }
$t54 = __loadI64($l13);
$l22 = $t54;
$t55 = !__ltu64($l22, $l9);
if ($t55) { break 5; }
$l13 = ($l13 + 8) & 0xFFFFFFFF;
$l20 = __add64($l20, 1);
$l21 = ($l22 & 0xFFFFFFFF);
$t56 = __loadI328U((($l8 + $l21) & 0xFFFFFFFF));
$t57 = $t56;
if ($t57) { continue 1; }
break;
}
$l25 = 1.0;
do {
$t58 = ($l23 === 0);
if ($t58) { break 1; }
$t59 = !__ltu64($l22, $l11);
if ($t59) { break 6; }
$t60 = __loadF64((($l10 + (($l21 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t61 = F152::run(0.0001, $t60);
$l25 = $t61;
} while (false);
$l19 = $l19 + $l25;
continue 2;
} while (false);
break;
}
$l25 = 0.0;
do {
do {
$t62 = ($l19 > (0.0));
if ($t62) { break 1; }
$l21 = $l14 & 1;
$l20 = $l3;
$l13 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t63 = ($l20 === 0);
if ($t63) { break 3; }
$l19 = 1.0;
do {
$t64 = ($l21 === 0);
if ($t64) { break 1; }
$t65 = __loadI64($l13);
$l22 = $t65;
$t66 = !__ltu64($l22, $l11);
if ($t66) { break 11; }
$t67 = __loadF64((($l10 + (((($l22 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t68 = F152::run(0.0001, $t67);
$l19 = $t68;
} while (false);
$l20 = __add64($l20, -1);
$l13 = ($l13 + 8) & 0xFFFFFFFF;
$l25 = $l25 + $l19;
continue 1;
}
} while (false);
$l21 = $l14 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t69 = ($l3 === 0);
if ($t69) { break 3; }
$t70 = __loadI64($l2);
$l20 = $t70;
$t71 = !__ltu64($l20, $l9);
if ($t71) { break 6; }
do {
$l13 = ($l20 & 0xFFFFFFFF);
$t72 = __loadI328U((($l8 + $l13) & 0xFFFFFFFF));
$t73 = $t72;
if ($t73) { break 1; }
$l25 = 1.0;
do {
$t74 = ($l21 === 0);
if ($t74) { break 1; }
$t75 = !__ltu64($l20, $l11);
if ($t75) { break 9; }
$t76 = __loadF64((($l10 + (($l13 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t77 = F152::run(0.0001, $t76);
$l25 = $t77;
} while (false);
$t78 = !__ltu64($l20, $l1);
if ($t78) { break 9; }
$l13 = ($l0 + (($l13 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t79 = __loadF64($l13);
__storeF64($l13, ($l12 * (__fdiv($l25, $l19))) + $t79);
} while (false);
$l3 = __add64($l3, -1);
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t80 = (((int)(($l25 > (0.0)))) === 0);
if ($t80) { break 1; }
$l21 = $l14 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t81 = ($l3 === 0);
if ($t81) { break 2; }
$t82 = __loadI64($l2);
$l20 = $t82;
$l19 = 1.0;
do {
$t83 = ($l21 === 0);
if ($t83) { break 1; }
$t84 = !__ltu64($l20, $l11);
if ($t84) { break 10; }
$t85 = __loadF64((($l10 + (((($l20 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t86 = F152::run(0.0001, $t85);
$l19 = $t86;
} while (false);
$t87 = !__ltu64($l20, $l1);
if ($t87) { break 10; }
$l13 = ($l0 + (((($l20 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t88 = __loadF64($l13);
__storeF64($l13, ($l12 * (__fdiv($l19, $l25))) + $t88);
$l3 = __add64($l3, -1);
$l2 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
return;
} while (false);
F48::run(1310664066, 240);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1310664066, 251);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1310664066, 269);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1310664066, 277);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1310664066, 286);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1310664066, 313);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1310664066, 333);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1310664066, 342);
throw new \RuntimeException('wasm trap: unreachable');
}
}
