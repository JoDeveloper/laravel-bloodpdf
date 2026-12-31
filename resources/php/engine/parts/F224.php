<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F224 {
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
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
do {
$t0 = __loadI64((($l0 + 240) & 0xFFFFFFFF));
$l4 = $t0;
$t1 = ($l4 === 0);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 40);
$l5 = $t2;
$t3 = __loadI64($l0 + 48);
$l6 = $t3;
$t4 = __loadI32($l0 + 232);
$l7 = $t4;
$l8 = -1;
do {
$t5 = __loadI64($l0 + 576);
$t6 = !__ltu64(($l1 & 65535), $t5);
if ($t6) { break 1; }
$t7 = __loadI32($l0 + 568);
$t8 = __loadI64((($t7 + ((($l1 & 65535) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l8 = $t8;
$t9 = ($l8 === 0);
if ($t9) { break 3; }
} while (false);
$l9 = (($l6 === 0)) ? 437376 : $l5;
$l10 = ($l7 + 20) & 0xFFFFFFFF;
$l11 = $l1 & 65535;
$l12 = 0;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t10 = !__ltu64($l12, $l4);
if ($t10) { break 4; }
do {
$l0 = __mul32((($l12 & 0xFFFFFFFF)), 36);
$l5 = ($l7 + $l0) & 0xFFFFFFFF;
$t11 = __loadI3216U($l5 + 20);
$l14 = $t11;
$t12 = (((__shru64($l8, $l14)) & 0xFFFFFFFF)) & 1;
if ($t12) { break 1; }
$l5 = ($l5 + 20) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t13 = ($l4 !== $l12);
if ($t13) { break 1; }
$l12 = $l4;
continue 4;
} while (false);
$t14 = __loadI3216U($l5);
$t15 = ($t14 !== $l14);
if ($t15) { continue 3; }
$l5 = ($l5 + 36) & 0xFFFFFFFF;
$l12 = __add64($l12, 1);
continue 1;
}
} while (false);
do {
$t16 = __loadI3216U($l5 + 32);
$t17 = ($l11 < $t16);
if ($t17) { break 1; }
$t18 = __loadI3216U($l5 + 34);
$t19 = ($l11 > $t18);
if ($t19) { break 1; }
$t20 = __loadI6432U($l5 + 16);
$l15 = $t20;
do {
do {
do {
do {
do {
$t21 = __loadI3216U($l5 + 22);
$t22 = ($t21 + 4294967295) & 0xFFFFFFFF;
if ($t22 === 0) { break 1; } elseif ($t22 === 1) { break 2; } else { break 6; }
} while (false);
$t23 = __loadI6432U($l5 + 4);
$t24 = F739::run($l9, $l6, $t23, $l15, $l1);
$l16 = $t24;
$t25 = (($l16 & 255) !== 1);
if ($t25) { break 5; }
$l16 = __shru64($l16, 32);
$t26 = __loadI6416U($l5 + 24);
$t27 = !__ltu64($l16, $t26);
if ($t27) { break 5; }
$t28 = __loadI6432U($l5);
$l17 = $t28;
$t29 = F724::run($l9, $l6, __add64((__add64($l17, ($l16 << (1 & 63)))), 10));
$l17 = __add64($l17, ($t29 & 65535));
$l16 = __add64($l17, 2);
$t30 = __ltu64($l15, $l16);
if ($t30) { break 5; }
$t31 = __ltu64($l6, $l16);
if ($t31) { break 5; }
$t32 = F724::run($l9, $l6, $l17);
$l18 = $t32;
$t33 = __loadI6416U($l5 + 28);
$l19 = $t33;
$l17 = $l18 & 65535;
$l20 = __add64((__mul64($l19, $l17)), $l16);
$t34 = __ltu64($l15, $l20);
if ($t34) { break 5; }
$t35 = __ltu64($l6, $l20);
if ($t35) { break 5; }
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t36 = !__ltu64($l15, $l17);
if ($t36) { break 6; }
$l21 = __add64((__shru64((__sub64($l17, $l15)), 1)), $l15);
F19::run(($l3 + 16) & 0xFFFFFFFF, $l21, 0, $l19, 0);
do {
do {
do {
$t37 = __loadI64($l3 + 24);
$t38 = (((int)(($t37 === 0))) === 0);
if ($t38) { break 1; }
$t39 = __loadI64($l3 + 16);
$l20 = __add64($l16, $t39);
$t40 = __ltu64($l20, $l16);
if ($t40) { break 2; }
do {
$l18 = $l2 & 65535;
$t41 = F724::run($l9, $l6, $l20);
$l22 = $t41 & 65535;
$t42 = ($l18 >= $l22);
if ($t42) { break 1; }
$l17 = $l21;
continue 5;
} while (false);
$t43 = ($l18 > $l22);
if ($t43) { break 3; }
$l15 = __add64($l20, 2);
$t44 = !__ltu64($l15, $l20);
if ($t44) { break 6; }
F38::run(2081852927, 240);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(2081852927, 207);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(2081852927, 203);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = __add64($l21, 1);
$t45 = ($l15 !== 0);
if ($t45) { continue 1; }
break;
}
F38::run(2081852927, 228);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t46 = __loadI6432U($l5 + 4);
$t47 = F739::run($l9, $l6, $t46, $l15, $l1);
$t48 = (($t47 & 255) === 0);
if ($t48) { break 4; }
$t49 = __loadI6432U($l5 + 8);
$t50 = F937::run($l9, $l6, $t49, $l15, $l1);
$l18 = $t50;
$t51 = __loadI6432U($l5 + 12);
$t52 = F937::run($l9, $l6, $t51, $l15, $l2);
$l22 = $t52;
do {
$t53 = __loadI3216U($l5 + 24);
$t54 = (($l18 & 65535) >= $t53);
if ($t54) { break 1; }
$t55 = __loadI3216U($l5 + 26);
$l23 = $t55;
$t56 = (($l22 & 65535) >= $l23);
if ($t56) { break 1; }
$t57 = __loadI6432U($l5);
$t58 = __loadI6416U($l5 + 28);
$t59 = __loadI6416U($l5 + 30);
$l17 = __add64((__add64($t57, (__mul64((__add64((__mul64($l23, ($l18 & 65535))), ($l22 & 65535))), $t58)))), $t59);
$l16 = __add64($l17, 18);
$t60 = __ltu64($l15, $l16);
if ($t60) { break 1; }
$t61 = __ltu64($l6, $l16);
if ($t61) { break 1; }
$t62 = F724::run($l9, $l6, __add64($l17, 16));
$l5 = __s16_32($t62 & 65535);
$l18 = ($l13 + $l5) & 0xFFFFFFFF;
$t63 = (((int)((__s32($l5) < __s32(0)))) === ((int)((__s32($l18) < __s32($l13)))));
if ($t63) { break 3; }
F38::run(2081852927, 340);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l18 = $l13;
break 2;
} while (false);
$t64 = __loadI6416U($l5 + 30);
$l16 = __add64($l15, $t64);
$t65 = __ltu64($l16, $l15);
if ($t65) { break 2; }
$t66 = F724::run($l9, $l6, $l16);
$l5 = __s16_32($t66 & 65535);
$l18 = ($l13 + $l5) & 0xFFFFFFFF;
$t67 = (((int)((__s32($l5) < __s32(0)))) === ((int)((__s32($l18) < __s32($l13)))));
if ($t67) { break 1; }
F38::run(2081852927, 234);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = ($l10 + $l0) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t68 = ($l4 !== $l12);
if ($t68) { break 1; }
$l12 = $l4;
break 2;
} while (false);
$t69 = __loadI3216U($l5);
$t70 = ($t69 === $l14);
if ($t70) { break 2; }
} while (false);
$l13 = $l18;
continue 5;
} while (false);
$l5 = ($l5 + 36) & 0xFFFFFFFF;
$l12 = __add64($l12, 1);
continue 1;
}
} while (false);
F38::run(2081852927, 239);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = __add64($l12, 1);
continue 1;
}
} while (false);
$t71 = __loadI64((($l0 + 216) & 0xFFFFFFFF));
$l21 = $t71;
$t72 = ($l21 === 0);
if ($t72) { break 1; }
$t73 = __loadI32($l0 + 40);
$t74 = __loadI64($l0 + 48);
$l15 = $t74;
$l5 = (($l15 === 0)) ? 437376 : $t73;
$l14 = (($l1 << (16 & 31)) & 0xFFFFFFFF) | ($l2 & 65535);
$t75 = __loadI32($l0 + 208);
$l11 = $t75;
$l0 = 0;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t76 = ($l12 === $l21);
if ($t76) { break 1; }
$l20 = __add64($l12, 1);
$l7 = ($l11 + (((($l12 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t77 = __loadI6416U($l7 + 4);
$l8 = $t77;
$t78 = __loadI6432U($l7);
$l6 = $t78;
do {
$t79 = __loadI328U($l7 + 6);
$t80 = ($t79 !== 1);
if ($t80) { break 1; }
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t81 = !__ltu64($l4, $l8);
if ($t81) { break 6; }
$l17 = __add64((__shru64((__sub64($l8, $l4)), 1)), $l4);
F19::run($l3, $l17, 0, 6, 0);
do {
do {
do {
do {
$t82 = __loadI64($l3 + 8);
$t83 = (((int)(($t82 === 0))) === 0);
if ($t83) { break 1; }
$t84 = __loadI64($l3);
$l12 = __add64($l6, $t84);
$t85 = __ltu64($l12, $l6);
if ($t85) { break 2; }
$t86 = F724::run($l5, $l15, $l12);
$l7 = $t86;
$l16 = __add64($l12, 2);
$t87 = __ltu64($l16, $l12);
if ($t87) { break 3; }
do {
$t88 = F724::run($l5, $l15, $l16);
$l7 = (($l7 << (16 & 31)) & 0xFFFFFFFF) | ($t88 & 65535);
$t89 = ($l14 >= $l7);
if ($t89) { break 1; }
$l8 = $l17;
continue 6;
} while (false);
$t90 = ($l14 > $l7);
if ($t90) { break 4; }
$l4 = __add64($l12, 4);
$t91 = !__ltu64($l4, $l12);
if ($t91) { break 9; }
F38::run(1116377085, 79);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1116377085, 42);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1116377085, 40);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1116377085, 56);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = __add64($l17, 1);
continue 1;
}
} while (false);
$l4 = 0;
break 2;
} while (false);
$l13 = __s16_32($l0 & 65535);
break 6;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l16 = __add64($l6, (__mul64($l4, 6)));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = $l16;
$t92 = ($l8 === $l4);
if ($t92) { break 4; }
$l16 = __add64($l12, 6);
$l4 = __add64($l4, 1);
$t93 = F724::run($l5, $l15, $l12);
$t94 = F724::run($l5, $l15, __add64($l12, 2));
$t95 = (((($t93 << (16 & 31)) & 0xFFFFFFFF) | ($t94 & 65535)) !== $l14);
if ($t95) { continue 1; }
break;
}
$t96 = F724::run($l5, $l15, __add64($l12, 4));
$l7 = $t96;
$l0 = ($l7 & 65535) ? $l7 : $l0;
continue 1;
}
} while (false);
$t97 = F724::run($l5, $l15, $l4);
$l7 = $t97;
$l0 = ($l7 & 65535) ? $l7 : $l0;
} while (false);
$l12 = $l20;
continue 1;
}
} while (false);
$l13 = 0;
} while (false);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
return $l13;
}
}
