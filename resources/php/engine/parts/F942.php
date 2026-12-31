<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F942 {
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
$l12 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
do {
$l13 = __add64($l10, 1);
$t0 = ($l13 === 0);
if ($t0) { break 1; }
F19::run(($l12 + 16) & 0xFFFFFFFF, $l13, 0, $l9, 0);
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
$t5 = F720::run($l14, 24, 4015475511);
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
__storeI64($l12 + 40, 0);
__storeI64($l12 + 56, $l14);
__storeI64($l12 + 48, $l14);
__storeI32($l12 + 40, $l15);
} while (false);
F19::run($l12, $l10, 0, __add64($l9, 1), 0);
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
$t11 = F720::run($l14, 24, 4015475511);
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
__storeI64($l12 + 64, 0);
__storeI64($l12 + 80, $l14);
__storeI64($l12 + 72, $l14);
__storeI32($l12 + 64, $l15);
} while (false);
__storeI328($l12 + 104, $l11);
__storeI64($l12 + 96, $l9);
__storeI64($l12 + 88, $l10);
$l13 = 0;
$l17 = 0;
$l15 = 1;
do {
do {
do {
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
$l11 = (((($l3 & 0xFFFFFFFF)) ^ 4294967295) - $l15) & 0xFFFFFFFF;
$l14 = ($l15 ^ 4294967295);
$l13 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t15 = ($l3 !== 0);
if ($t15) { break 1; }
$l19 = $l11;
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
$l13 = $l11;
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
$l16 = ($t23 + (__mul32($l16, 2936))) & 0xFFFFFFFF;
$t24 = F941::run($l16);
$t25 = (($t24 & 1) === 0);
if ($t25) { break 1; }
$t26 = !__ltu64($l14, $l9);
if ($t26) { break 1; }
$l18 = __sub64($l9, $l14);
F1895::run(($l12 + 40) & 0xFFFFFFFF, 0, $l14, $l10, (__ltu64($l18, $l21)) ? $l18 : $l21, $l16, $l15, 0);
} while (false);
$t27 = ($l13 === 0);
if ($t27) { break 9; }
$l7 = __add64($l7, -1);
$l6 = ($l6 + 24) & 0xFFFFFFFF;
$l13 = __add64($l13, -1);
$l15 = ($l15 + 1) & 0xFFFFFFFF;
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
$l16 = ($t33 + (__mul32($l22, 2936))) & 0xFFFFFFFF;
$t34 = F941::run($l16);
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
F1895::run(($l12 + 40) & 0xFFFFFFFF, 0, $l14, $l10, 1, $l16, $l15, 0);
} while (false);
$l13 = __add64($l13, 1);
continue 1;
}
} while (false);
$t39 = ($l20 === $l19);
if ($t39) { break 5; }
$l20 = __add64($l20, 1);
$l11 = ($l11 + 4294967295) & 0xFFFFFFFF;
$l15 = ($l15 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t40 = F941::run($l8);
$t41 = (($t40 & 1) === 0);
if ($t41) { break 1; }
F1895::run(($l12 + 40) & 0xFFFFFFFF, 0, 0, $l10, $l9, $l8, $l15, 0);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l12 + 40) & 0xFFFFFFFF, 72);
$__bloodpdfEngineG0 = ($l12 + 112) & 0xFFFFFFFF;
return;
} while (false);
F41::run(2007737755, 263);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(2007737755, 278);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(2007737755, 298);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2007737755, 310);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(2007737755, 343);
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
$l22 = ($t49 + (__mul32($l22, 2936))) & 0xFFFFFFFF;
$t50 = F941::run($l22);
$t51 = (($t50 & 1) === 0);
if ($t51) { break 1; }
F1895::run(($l12 + 40) & 0xFFFFFFFF, $l13, 0, $l21, $l9, $l22, $l15, 0);
} while (false);
$t52 = ($l14 === 0);
if ($t52) { break 3; }
$l21 = __add64($l13, $l21);
$t53 = __ltu64($l21, $l13);
if ($t53) { break 4; }
$l3 = __add64($l3, -1);
$l16 = ($l16 + 40) & 0xFFFFFFFF;
$l14 = __add64($l14, -1);
$l15 = ($l15 + 1) & 0xFFFFFFFF;
$l13 = $l21;
continue 2;
} while (false);
break;
}
F41::run(2007737755, 220);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(2007737755, 246);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(2007737755, 251);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l19 = __add64($l13, 1);
$l21 = ($l15 ^ 4294967295);
$l23 = ($l2 + (__mul32((($l13 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$t54 = __loadI64($l23 + 8);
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
$t56 = __loadI32($l23);
$t57 = __loadI32((($t56 + $l16) & 0xFFFFFFFF));
$l22 = $t57;
$t58 = ($l22 === 4294967295);
if ($t58) { break 1; }
$l11 = 0;
do {
$t59 = __loadI64($l1 + 1344);
$t60 = !__ltu64($l22, $t59);
if ($t60) { break 1; }
$t61 = __loadI32($l1 + 1336);
$t62 = __loadI32((($t61 + (($l22 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l11 = $t62;
} while (false);
$t63 = __loadI64($l1 + 264);
$t64 = !__ltu64($l11, $t63);
if ($t64) { break 4; }
$t65 = __loadI32($l1 + 256);
$l11 = ($t65 + (__mul32($l11, 2936))) & 0xFFFFFFFF;
$t66 = F941::run($l11);
$t67 = (($t66 & 1) === 0);
if ($t67) { break 1; }
$l20 = __add64($l18, $l13);
$t68 = __ltu64($l20, $l18);
if ($t68) { break 6; }
F1895::run(($l12 + 40) & 0xFFFFFFFF, $l20, 0, 1, $l9, $l11, $l15, 0);
} while (false);
$t69 = ($l21 === $l13);
if ($t69) { break 6; }
$l13 = __add64($l13, 1);
$l16 = ($l16 + 32) & 0xFFFFFFFF;
$l15 = ($l15 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l14 = __add64($l18, $l14);
$t70 = __ltu64($l14, $l18);
if ($t70) { break 5; }
$l13 = $l19;
$l18 = $l14;
continue 2;
} while (false);
break;
}
F41::run(2007737755, 161);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(2007737755, 173);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(2007737755, 186);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(2007737755, 191);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l24 = __add64($l13, 1);
$l25 = ($l2 + (__mul32((($l13 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$t71 = __loadI64($l25 + 8);
$l26 = $t71;
$l13 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t72 = ($l26 === $l13);
if ($t72) { break 2; }
$l27 = __sub64($l26, $l13);
$l28 = __add64($l13, 1);
$l29 = __add64($l17, $l13);
$l30 = (int)(__ltu64($l29, $l17));
$l14 = ($l15 ^ 4294967295);
$t73 = __loadI32($l25);
$l23 = ($t73 + (((($l13 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t74 = __loadI64($l23 + 8);
$l13 = $t74;
$l11 = 25;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t75 = (((int)(($l13 === 0))) === 0);
if ($t75) { break 1; }
$l13 = $l28;
continue 3;
} while (false);
do {
$t76 = __loadI32($l23);
$l16 = ($t76 + $l11) & 0xFFFFFFFF;
$t77 = __loadI6416U((($l16 + 4294967293) & 0xFFFFFFFF));
$l21 = $t77;
$t78 = ($l21 === 0);
if ($t78) { break 1; }
$t79 = __loadI328U($l16);
$t80 = $t79 & 1;
if ($t80) { break 1; }
$t81 = __loadI6432U((($l16 + 4294967275) & 0xFFFFFFFF));
$l19 = $t81;
$l18 = __sub64($l9, $l19);
$l18 = (__ltu64($l9, $l18)) ? 0 : $l18;
$t82 = __loadI6416U((($l16 + 4294967291) & 0xFFFFFFFF));
$l20 = $t82;
$l18 = (__ltu64($l18, $l20)) ? $l18 : $l20;
$t83 = ($l18 === 0);
if ($t83) { break 1; }
$l22 = 0;
do {
$t84 = __loadI64($l1 + 1344);
$t85 = __loadI32((($l16 + 4294967271) & 0xFFFFFFFF));
$l16 = $t85;
$t86 = !__ltu64($l16, $t84);
if ($t86) { break 1; }
$t87 = __loadI32($l1 + 1336);
$t88 = __loadI32((($t87 + (($l16 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l22 = $t88;
} while (false);
$t89 = __loadI64($l1 + 264);
$t90 = !__ltu64($l22, $t89);
if ($t90) { break 5; }
$t91 = $l30;
if ($t91) { break 7; }
$t92 = __loadI32($l1 + 256);
F1895::run(($l12 + 40) & 0xFFFFFFFF, $l29, $l19, (__ltu64($l27, $l21)) ? $l27 : $l21, $l18, ($t92 + (__mul32($l22, 2936))) & 0xFFFFFFFF, $l15, 1);
} while (false);
$t93 = ($l14 === 0);
if ($t93) { break 7; }
$l13 = __add64($l13, -1);
$l11 = ($l11 + 28) & 0xFFFFFFFF;
$l14 = __add64($l14, -1);
$l15 = ($l15 + 1) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
$l14 = __add64($l17, $l26);
$t94 = __ltu64($l14, $l17);
if ($t94) { break 5; }
$l13 = $l24;
$l17 = $l14;
continue 2;
} while (false);
break;
}
F41::run(2007737755, 98);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(2007737755, 107);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(2007737755, 119);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(2007737755, 124);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(2007737755, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(2007737755, 3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(2007737755, 4);
throw new \RuntimeException('wasm trap: unreachable');
}
}
