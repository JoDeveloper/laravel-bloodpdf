<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F891 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l12 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
do {
$l13 = __add64($l10, 1);
$t0 = ($l13 === 0);
if ($t0) { break 1; }
F20::run(($l12 + 16) & 0xFFFFFFFF, $l13, 0, $l9, 0);
do {
$t1 = __loadI64($l12 + 24);
$t2 = (((int)(($t1 === 0))) === 0);
if ($t2) { break 1; }
do {
do {
$t3 = __loadI64($l12 + 16);
$l14 = $t3;
$t4 = ($l14 !== 0);
if ($t4) { break 1; }
__storeI64($l12 + 56, 0);
__storeI64($l12 + 48, 0);
__storeI64($l12 + 40, 0);
break 2;
} while (false);
$t5 = F295::run($l14, 24, 4015475511);
$l15 = ($t5 & 0xFFFFFFFF);
$l16 = $l15;
$l13 = $l14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
__storeI64($l16 + 7, 0);
__storeI64($l16, 0);
__storeI3216((($l16 + 20) & 0xFFFFFFFF), 0);
__storeI32((($l16 + 16) & 0xFFFFFFFF), 4294967295);
$l16 = ($l16 + 24) & 0xFFFFFFFF;
$l13 = __add64($l13, -1);
$t6 = ($l13 !== 0);
if ($t6) { continue 1; }
break;
}
__storeI64($l12 + 56, $l14);
__storeI64($l12 + 48, $l14);
__storeI32($l12 + 44, 0);
__storeI32($l12 + 40, $l15);
} while (false);
F20::run($l12, $l10, 0, __add64($l9, 1), 0);
do {
$t7 = __loadI64($l12 + 8);
$t8 = (((int)(($t7 === 0))) === 0);
if ($t8) { break 1; }
$l11 = $l11 & 1;
do {
do {
$t9 = __loadI64($l12);
$l14 = $t9;
$t10 = ($l14 !== 0);
if ($t10) { break 1; }
$l16 = ($l12 + 64) & 0xFFFFFFFF;
__storeI64($l16 + 16, 0);
__storeI64($l16 + 8, 0);
__storeI64($l16, 0);
break 2;
} while (false);
$t11 = F295::run($l14, 24, 4015475511);
$l15 = ($t11 & 0xFFFFFFFF);
$l16 = $l15;
$l13 = $l14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
__storeI64($l16 + 7, 0);
__storeI64($l16, 0);
__storeI3216((($l16 + 20) & 0xFFFFFFFF), 0);
__storeI32((($l16 + 16) & 0xFFFFFFFF), 4294967295);
$l16 = ($l16 + 24) & 0xFFFFFFFF;
$l13 = __add64($l13, -1);
$t12 = ($l13 !== 0);
if ($t12) { continue 1; }
break;
}
__storeI64($l12 + 80, $l14);
__storeI64($l12 + 72, $l14);
__storeI32($l12 + 68, 0);
__storeI32($l12 + 64, $l15);
} while (false);
__storeI328($l12 + 104, $l11);
__storeI64($l12 + 96, $l9);
__storeI64($l12 + 88, $l10);
$l13 = 0;
$l17 = 0;
$l11 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t13 = ($l13 !== $l3);
if ($t13) { break 1; }
$l13 = 0;
$l18 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t14 = ($l13 !== $l3);
if ($t14) { break 1; }
$l16 = ($l2 + 32) & 0xFFFFFFFF;
$l15 = (((($l3 & 0xFFFFFFFF)) ^ 4294967295) - $l11) & 0xFFFFFFFF;
$l14 = ($l11 ^ 4294967295);
$l13 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t15 = ($l3 !== 0);
if ($t15) { break 1; }
$l19 = $l15;
$l20 = 0;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t16 = ($l20 !== $l5);
if ($t16) { break 1; }
$l13 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t17 = ($l7 === 0);
if ($t17) { break 4; }
$t18 = __loadI64($l1 + 264);
$t19 = __loadI32((($l6 + 16) & 0xFFFFFFFF));
$l16 = $t19;
$t20 = !__ltu64($l16, $t18);
if ($t20) { break 8; }
$t21 = __loadI64((($l6 + 8) & 0xFFFFFFFF));
$l21 = $t21;
$t22 = __loadI64($l6);
$l14 = $t22;
do {
$t23 = __loadI32($l1 + 256);
$l16 = ($t23 + (__mul32($l16, 3128))) & 0xFFFFFFFF;
$t24 = F890::run($l16);
$t25 = (($t24 & 1) === 0);
if ($t25) { break 1; }
$t26 = !__ltu64($l14, $l9);
if ($t26) { break 1; }
$l18 = __sub64($l9, $l14);
F2451::run(($l12 + 40) & 0xFFFFFFFF, 0, $l14, $l10, (__ltu64($l18, $l21)) ? $l18 : $l21, $l16, $l11, 0);
} while (false);
$t27 = ($l13 === 0);
if ($t27) { break 9; }
$l7 = __add64($l7, -1);
$l6 = ($l6 + 24) & 0xFFFFFFFF;
$l13 = __add64($l13, -1);
$l11 = ($l11 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t28 = __loadI64($l1 + 264);
$l16 = ($l4 + (__mul32((($l20 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t29 = __loadI32($l16 + 16);
$l22 = $t29;
$t30 = !__ltu64($l22, $t28);
if ($t30) { break 3; }
$t31 = __loadI64($l16 + 8);
$l18 = $t31;
$t32 = __loadI64($l16);
$l21 = $t32;
do {
$t33 = __loadI32($l1 + 256);
$l16 = ($t33 + (__mul32($l22, 3128))) & 0xFFFFFFFF;
$t34 = F890::run($l16);
$t35 = (($t34 & 1) === 0);
if ($t35) { break 1; }
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t36 = ($l18 === $l13);
if ($t36) { break 2; }
$l14 = __add64($l21, $l13);
$t37 = __ltu64($l14, $l21);
if ($t37) { break 6; }
do {
$t38 = !__ltu64($l14, $l9);
if ($t38) { break 1; }
F2451::run(($l12 + 40) & 0xFFFFFFFF, 0, $l14, $l10, 1, $l16, $l11, 0);
} while (false);
$l13 = __add64($l13, 1);
continue 1;
}
} while (false);
$t39 = ($l20 === $l19);
if ($t39) { break 5; }
$l20 = __add64($l20, 1);
$l15 = ($l15 + 4294967295) & 0xFFFFFFFF;
$l11 = ($l11 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t40 = F890::run($l8);
$t41 = (($t40 & 1) === 0);
if ($t41) { break 1; }
F2451::run(($l12 + 40) & 0xFFFFFFFF, 0, 0, $l10, $l9, $l8, $l11, 0);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l12 + 40) & 0xFFFFFFFF, 72);
$__bloodpdfEngineG0 = ($l12 + 112) & 0xFFFFFFFF;
return;
} while (false);
F48::run(2007737755, 350);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2007737755, 365);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2007737755, 385);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2007737755, 397);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2007737755, 430);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t42 = __loadI64((($l16 + 4294967272) & 0xFFFFFFFF));
$l21 = $t42;
$t43 = ($l21 === 0);
if ($t43) { break 1; }
$t44 = __loadI328U((($l16 + 4294967288) & 0xFFFFFFFF));
$t45 = ($t44 === 0);
if ($t45) { break 1; }
$t46 = __loadI64($l1 + 264);
$t47 = __loadI32($l16);
$l22 = $t47;
$t48 = !__ltu64($l22, $t46);
if ($t48) { break 2; }
$t49 = __loadI32($l1 + 256);
$l22 = ($t49 + (__mul32($l22, 3128))) & 0xFFFFFFFF;
$t50 = F890::run($l22);
$t51 = (($t50 & 1) === 0);
if ($t51) { break 1; }
F2451::run(($l12 + 40) & 0xFFFFFFFF, $l13, 0, $l21, $l9, $l22, $l11, 0);
} while (false);
$t52 = ($l14 === 0);
if ($t52) { break 3; }
$l21 = __add64($l13, $l21);
$t53 = __ltu64($l21, $l13);
if ($t53) { break 4; }
$l3 = __add64($l3, -1);
$l16 = ($l16 + 40) & 0xFFFFFFFF;
$l14 = __add64($l14, -1);
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$l13 = $l21;
continue 2;
} while (false);
break;
}
F48::run(2007737755, 307);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2007737755, 333);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2007737755, 338);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l19 = __add64($l13, 1);
$l21 = ($l11 ^ 4294967295);
$l22 = ($l2 + (__mul32((($l13 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$t54 = __loadI64($l22 + 8);
$l14 = $t54;
$l13 = 0;
$l16 = 24;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t55 = ($l14 === $l13);
if ($t55) { break 2; }
do {
$t56 = __loadI32($l22);
$l15 = ($t56 + $l16) & 0xFFFFFFFF;
$t57 = __loadI328U((($l15 + 4) & 0xFFFFFFFF));
$t58 = $t57;
if ($t58) { break 1; }
$t59 = __loadI32($l15);
$l23 = $t59;
$t60 = ($l23 === 4294967295);
if ($t60) { break 1; }
$l15 = 0;
do {
$t61 = __loadI64($l1 + 1424);
$t62 = !__ltu64($l23, $t61);
if ($t62) { break 1; }
$t63 = __loadI32($l1 + 1416);
$t64 = __loadI32((($t63 + (($l23 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t64;
} while (false);
$t65 = __loadI64($l1 + 264);
$t66 = !__ltu64($l15, $t65);
if ($t66) { break 4; }
$t67 = __loadI32($l1 + 256);
$l15 = ($t67 + (__mul32($l15, 3128))) & 0xFFFFFFFF;
$t68 = F890::run($l15);
$t69 = (($t68 & 1) === 0);
if ($t69) { break 1; }
$l20 = __add64($l18, $l13);
$t70 = __ltu64($l20, $l18);
if ($t70) { break 6; }
F2451::run(($l12 + 40) & 0xFFFFFFFF, $l20, 0, 1, $l9, $l15, $l11, 0);
} while (false);
$t71 = ($l21 === $l13);
if ($t71) { break 6; }
$l13 = __add64($l13, 1);
$l16 = ($l16 + 32) & 0xFFFFFFFF;
$l11 = ($l11 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l14 = __add64($l18, $l14);
$t72 = __ltu64($l14, $l18);
if ($t72) { break 5; }
$l13 = $l19;
$l18 = $l14;
continue 2;
} while (false);
break;
}
F48::run(2007737755, 248);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2007737755, 260);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2007737755, 273);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2007737755, 278);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l24 = __add64($l13, 1);
$l25 = ($l2 + (__mul32((($l13 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$t73 = __loadI64($l25 + 8);
$l26 = $t73;
$l27 = 0;
$l28 = 60;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t74 = ($l26 === $l27);
if ($t74) { break 1; }
$l29 = __sub64($l26, $l27);
$l30 = __add64($l27, 1);
$l31 = __add64($l17, $l27);
$l32 = (int)(__ltu64($l31, $l17));
$t75 = __loadI32($l25);
$l16 = $t75;
$l33 = ($l16 + $l28) & 0xFFFFFFFF;
$l34 = ($l11 ^ 4294967295);
$l15 = ($l16 + (((($l27 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t76 = __loadI64($l15 + 8);
$l19 = $t76;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t77 = ($l13 === $l19);
if ($t77) { break 3; }
do {
$t78 = __loadI32($l15);
$l16 = ($t78 + (__mul32((($l13 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
$t79 = __loadI6416U($l16 + 22);
$l14 = $t79;
$t80 = ($l14 === 0);
if ($t80) { break 1; }
$t81 = __loadI328U($l16 + 25);
$t82 = $t81 & 1;
if ($t82) { break 1; }
$t83 = __loadI6432U($l16 + 4);
$l20 = $t83;
$l21 = __sub64($l9, $l20);
$l21 = (__ltu64($l9, $l21)) ? 0 : $l21;
$t84 = __loadI6416U($l16 + 20);
$l18 = $t84;
$l18 = (__ltu64($l21, $l18)) ? $l21 : $l18;
$t85 = ($l18 === 0);
if ($t85) { break 1; }
$t86 = __loadI32($l16);
$l23 = $t86;
$t87 = __loadI328U((($l15 + 28) & 0xFFFFFFFF));
$l16 = $t87;
do {
$l14 = (__ltu64($l29, $l14)) ? $l29 : $l14;
$t88 = __ltu64(1, $l14);
if ($t88) { break 1; }
$t89 = (($l16 & 1) === 0);
if ($t89) { break 1; }
$t90 = __loadI328U($l1 + 3659);
$t91 = ($t90 !== 1);
if ($t91) { break 2; }
} while (false);
$l22 = 0;
do {
$t92 = __loadI64($l1 + 1424);
$t93 = !__ltu64($l23, $t92);
if ($t93) { break 1; }
$t94 = __loadI32($l1 + 1416);
$t95 = __loadI32((($t94 + (($l23 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l22 = $t95;
} while (false);
do {
do {
do {
do {
do {
$t96 = __loadI64($l1 + 264);
$t97 = !__ltu64($l22, $t96);
if ($t97) { break 1; }
$t98 = $l32;
if ($t98) { break 2; }
$t99 = __loadI32($l1 + 256);
$l23 = $t99;
$t100 = (($l16 & 1) === 0);
if ($t100) { break 4; }
$t101 = __loadI328U($l1 + 3659);
$t102 = $t101;
if ($t102) { break 4; }
$l21 = __add64($l14, $l27);
$l16 = $l33;
$l14 = $l30;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t103 = !__ltu64($l14, $l21);
if ($t103) { break 7; }
do {
$t104 = __loadI328U($l16);
$t105 = ($t104 !== 1);
if ($t105) { break 1; }
$l16 = ($l16 + 32) & 0xFFFFFFFF;
$l14 = __add64($l14, 1);
continue 2;
} while (false);
break;
}
$l35 = __add64($l17, $l14);
$t106 = __ltu64($l35, $l17);
if ($t106) { break 3; }
$l14 = __sub64($l21, $l14);
break 5;
} while (false);
F48::run(2007737755, 111);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2007737755, 119);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2007737755, 169);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l35 = $l31;
} while (false);
F2451::run(($l12 + 40) & 0xFFFFFFFF, $l35, $l20, $l14, $l18, ($l23 + (__mul32($l22, 3128))) & 0xFFFFFFFF, $l11, 1);
} while (false);
do {
$t107 = ($l13 === $l34);
if ($t107) { break 1; }
$l13 = __add64($l13, 1);
$l11 = ($l11 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F45::run(2007737755, 200);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l14 = __add64($l17, $l26);
$t108 = __ltu64($l14, $l17);
if ($t108) { break 1; }
$l13 = $l24;
$l17 = $l14;
continue 4;
} while (false);
F45::run(2007737755, 205);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l28 = ($l28 + 32) & 0xFFFFFFFF;
$l27 = $l30;
continue 1;
}
break;
}
} while (false);
F45::run(2007737755, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2007737755, 3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2007737755, 4);
throw new \RuntimeException('wasm trap: unreachable');
}
}
