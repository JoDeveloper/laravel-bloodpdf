<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1844 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0;
$l30 = 0;
$l14 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l14;
do {
do {
do {
do {
do {
do {
$t0 = $l9 & 1;
if ($t0) { break 1; }
$l15 = (__ltu64($l3, $l4)) ? $l4 : $l3;
$l16 = (__ltu64($l4, $l5)) ? $l5 : $l4;
$l17 = ($l2 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t1 = ($l16 !== $l4);
if ($t1) { break 1; }
$l4 = $l16;
break 5;
} while (false);
$t2 = ($l15 === $l4);
if ($t2) { break 3; }
$t3 = __loadI32($l17);
$t4 = ($t3 !== 32);
if ($t4) { break 4; }
$l17 = ($l17 + 4) & 0xFFFFFFFF;
$l4 = __add64($l4, 1);
continue 1;
}
} while (false);
$t5 = __ltu64($l4, $l5);
if ($t5) { break 3; }
$l18 = $l11 & 1;
$l12 = ($l11 ^ 4294967295) & 1;
$t6 = __loadI32($l13);
$l17 = $t6;
$t7 = __loadF64($l8 + 2656);
$l7 = $t7;
do {
$t8 = __loadI64($l13 + 8);
$l4 = $t8;
$t9 = __loadI64($l13 + 16);
$l5 = $t9;
$t10 = __ltu64($l4, $l5);
if ($t10) { break 1; }
F68::run($l14, $l17, $l4, $l5, 48, 384703843);
$t11 = __loadI32($l14);
$l17 = $t11;
$t12 = __loadI64($l14 + 8);
$l5 = $t12;
__storeI64($l13, 0);
__storeI64($l13 + 16, $l5);
__storeI32($l13, $l17);
} while (false);
__storeI64($l13 + 8, __add64($l4, 1));
$l17 = ($l17 + (__mul32((($l4 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
__storeI64($l17 + 4, 0);
__storeI32($l17, 309776);
__storeI64($l17 + 12, 0);
__storeI64($l17 + 20, 0);
__storeI32($l17 + 28, 0);
__storeI328($l17 + 41, $l12);
__storeI328($l17 + 40, $l18);
__storeF64($l17 + 32, $l7);
break 5;
} while (false);
F41::run(192351921, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l16 = (__ltu64($l4, $l5)) ? $l4 : $l5;
$l17 = ((((((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t13 = __ltu64($l4, $l5);
if ($t13) { break 1; }
$l5 = $l16;
break 3;
} while (false);
$l5 = __add64($l5, -1);
$t14 = !__ltu64($l5, $l3);
if ($t14) { break 4; }
$t15 = __loadI32($l17);
$l18 = $t15;
$l17 = ($l17 + 4294967292) & 0xFFFFFFFF;
$t16 = ($l18 === 32);
if ($t16) { continue 1; }
break;
}
$l5 = __add64($l5, 1);
} while (false);
$t17 = !__ltu64($l4, $l5);
if ($t17) { break 3; }
} while (false);
do {
do {
$t18 = ($l7 <= (0.0));
if ($t18) { break 1; }
$t19 = $l10 & 1;
if ($t19) { break 2; }
} while (false);
F1729::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l11, $l11 ^ 1, $l9, 0, $l13);
break 3;
} while (false);
$t20 = __loadF64($l8 + 2648);
$l19 = $t20;
$t21 = __loadI328U($l8 + 2916);
$l20 = ((int)(($l19 == (0.0)))) & ((int)(($t21 !== 1)));
$l21 = $l11 ^ 1;
$l22 = -1.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t22 = !__ltu64($l4, $l5);
if ($t22) { break 3; }
do {
$l23 = $l9 & 1;
$t23 = $l23;
if ($t23) { break 1; }
$l16 = (__ltu64($l3, $l4)) ? $l4 : $l3;
$l17 = ($l2 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t24 = ($l5 === $l4);
if ($t24) { break 5; }
do {
$t25 = ($l16 === $l4);
if ($t25) { break 1; }
$t26 = __loadI32($l17);
$t27 = ($t26 !== 32);
if ($t27) { break 3; }
$l17 = ($l17 + 4) & 0xFFFFFFFF;
$l4 = __add64($l4, 1);
continue 2;
} while (false);
break;
}
F41::run(192351921, 128);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l24 = $l4;
$l25 = 0.0;
$l26 = 0.0;
do {
$t28 = (($l12 & 1) === 0);
if ($t28) { break 1; }
$t29 = __loadF64($l8 + 2664);
$l26 = $t29;
} while (false);
$l27 = (($l7 > $l26)) ? ($l7 - $l26) : $l7;
$l28 = $l27 + (0.001);
$l18 = 0;
$l11 = 0;
$l4 = $l24;
$l16 = $l24;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l29 = (int)(($l11 === 45));
$l10 = $l18;
$l30 = $l16;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l15 = (__ltu64($l3, $l4)) ? $l4 : $l3;
$l16 = (__ltu64($l5, $l4)) ? $l4 : $l5;
$l18 = ($l2 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l12 = 0;
$t30 = ($l16 === $l4);
if ($t30) { break 7; }
$t31 = ($l15 === $l4);
if ($t31) { break 3; }
do {
do {
$t32 = __loadI32($l18);
$l17 = $t32;
$t33 = ($l17 === 8203);
if ($t33) { break 1; }
$t34 = ($l17 !== 173);
if ($t34) { break 2; }
do {
$t35 = __loadI328U($l8 + 2880);
$t36 = $t35;
if ($t36) { break 1; }
$t37 = ($l11 === 0);
if ($t37) { break 1; }
$t38 = ($l11 === 32);
if ($t38) { break 1; }
$t39 = $l29;
if ($t39) { break 1; }
$l16 = __add64($l4, 1);
$t40 = !__ltu64($l16, $l5);
if ($t40) { break 1; }
$t41 = !__ltu64($l16, $l3);
if ($t41) { break 7; }
$t42 = __loadI32((($l2 + (((($l16 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l17 = $t42;
$t43 = ($l17 === 32);
if ($t43) { break 1; }
$t44 = ($l17 === 173);
if ($t44) { break 1; }
$t45 = ($l17 === 8288);
if ($t45) { break 1; }
do {
$t46 = (((int)(($l22 < (0.0)))) === 0);
if ($t46) { break 1; }
$t47 = F1281::run($l0, $l1, 45, $l6, $l20);
$l22 = $l19 + $t47;
} while (false);
$l17 = ((int)((($l25 + $l22) <= $l28))) | ((int)(($l30 === $l24)));
$l30 = ($l17) ? $l16 : $l30;
$l10 = $l17 | $l10;
} while (false);
$l4 = __add64($l4, 1);
continue 4;
} while (false);
$l4 = __add64($l4, 1);
$t48 = !__ltu64($l4, $l5);
if ($t48) { continue 3; }
$t49 = !__ltu64($l4, $l3);
if ($t49) { break 6; }
$t50 = __loadI32((($l2 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l17 = (int)(($t50 === 8288));
$l30 = ($l17) ? $l30 : $l4;
$l10 = $l17 & $l10;
continue 3;
} while (false);
do {
$t51 = F186::run($l17);
$t52 = (($t51 & 1) === 0);
if ($t52) { break 1; }
$l18 = ($l18 + 4) & 0xFFFFFFFF;
$l4 = __add64($l4, 1);
continue 2;
} while (false);
break;
}
break;
}
$t53 = F1281::run($l0, $l1, $l17, $l6, $l20);
$l26 = $l19 + $t53;
do {
$t54 = ($l17 !== 32);
if ($t54) { break 1; }
$t55 = __loadF64($l8 + 2656);
$l26 = $l26 + $t55;
} while (false);
do {
$t56 = $l11;
if ($t56) { break 1; }
$l25 = $l25 + $l26;
break 7;
} while (false);
$t57 = F1282::run($l0, $l1, $l11, $l17, $l6, $l20);
$l25 = $l25 + ($l26 + $t57);
$t58 = (((int)(($l25 > $l28))) === 0);
if ($t58) { break 6; }
do {
$t59 = $l23;
if ($t59) { break 1; }
$t60 = ($l17 === 32);
if ($t60) { break 5; }
} while (false);
$t61 = __loadI328U($l8 + 2878);
$t62 = $t61;
if ($t62) { break 4; }
$l17 = (int)(__ltu64($l24, $l30));
$l16 = ($l17) ? $l30 : $l4;
$l12 = $l17 & $l10;
break 5;
} while (false);
F41::run(192351921, 185);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(192351921, 220);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(192351921, 300);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l16 = $l4;
} while (false);
$l4 = __add64($l24, 1);
$l4 = (__ltu64($l4, $l16)) ? $l16 : $l4;
$l17 = (int)(!__ltu64($l4, $l5));
do {
do {
$t63 = $l23;
if ($t63) { break 1; }
$t64 = !__ltu64($l4, $l5);
if ($t64) { break 1; }
$l17 = ($l2 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l16 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t65 = __ltu64($l16, $l5);
if ($t65) { break 1; }
$l17 = 1;
$l12 = 0;
$l4 = $l5;
break 3;
} while (false);
$t66 = !__ltu64($l16, $l3);
if ($t66) { break 3; }
$l16 = __add64($l16, 1);
$t67 = __loadI32($l17);
$l18 = $t67;
$l17 = ($l17 + 4) & 0xFFFFFFFF;
$t68 = ($l18 === 32);
if ($t68) { continue 1; }
break;
}
$l17 = 0;
} while (false);
F1729::run($l0, $l1, $l2, $l3, $l24, $l4, $l6, $l27, $l8, $l17, $l17 & $l21, $l9, $l12, $l13);
$l12 = 0;
continue 4;
} while (false);
F41::run(192351921, 518);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = 32;
$l18 = 0;
$l4 = __add64($l4, 1);
$l16 = $l4;
$t69 = ($l17 === 32);
if ($t69) { continue 1; }
$l18 = $l10;
$l11 = $l17;
$l16 = $l30;
$t70 = !__ltu64($l4, $l5);
if ($t70) { continue 1; }
do {
do {
$t71 = !__ltu64($l4, $l3);
if ($t71) { break 1; }
$l18 = $l10;
$l11 = $l17;
$l16 = $l30;
$t72 = __loadI32((($l2 + (((($l4 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l12 = $t72;
$t73 = ($l12 === 8288);
if ($t73) { continue 3; }
$l18 = $l10;
$l11 = $l17;
$l16 = $l30;
$t74 = F184::run($l12);
$t75 = $t74 & 1;
if ($t75) { continue 3; }
$l29 = ($l17 + 4294959088) & 0xFFFFFFFF;
$t76 = ($l29 > 4);
if ($t76) { break 2; }
$l18 = 0;
$l11 = $l17;
$l16 = $l4;
$t77 = ((1 << ($l29 & 31)) & 0xFFFFFFFF) & 25;
if ($t77) { continue 3; }
break 2;
} while (false);
F41::run(192351921, 443);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l18 = 0;
$l11 = $l17;
$l16 = $l4;
do {
$t78 = ($l17 + 4294967251) & 0xFFFFFFFF;
if ($t78 === 0) { continue 2; } elseif ($t78 === 1) { break 1; } elseif ($t78 === 2) { continue 2; } else { break 1; }
} while (false);
$l18 = $l10;
$l11 = $l17;
$l16 = $l30;
$t79 = __loadI328U($l8 + 2879);
$t80 = $t79;
if ($t80) { continue 1; }
do {
$t81 = F274::run($l17);
$t82 = $t81 & 1;
if ($t82) { break 1; }
$l18 = $l10;
$l11 = $l17;
$l16 = $l30;
$t83 = F274::run($l12);
$t84 = (($t83 & 1) === 0);
if ($t84) { continue 2; }
} while (false);
$l18 = $l10;
$l11 = $l17;
$l16 = $l30;
$t85 = F275::run($l17);
$t86 = $t85 & 1;
if ($t86) { continue 1; }
$t87 = F276::run($l12);
$l18 = $t87;
$l16 = ($l18 & 1) ? $l30 : $l4;
$l18 = $l18 & $l10;
$l11 = $l17;
continue 1;
}
break;
}
} while (false);
F41::run(192351921, 36);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l14 + 16) & 0xFFFFFFFF;
}
}
