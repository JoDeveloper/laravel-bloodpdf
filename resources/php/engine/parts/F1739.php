<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1739 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0.0;
$l36 = 0.0;
$l37 = 0.0;
$l38 = 0.0;
$l39 = 0.0;
$l13 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
$l14 = (__ltu64($l5, $l6)) ? $l6 : $l5;
$l15 = (__ltu64($l6, $l7)) ? $l7 : $l6;
$l16 = ($l4 + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l17 = 0;
$l18 = $l12 & 1;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 4294967295;
$l23 = 0;
$l7 = -1;
$l24 = 0;
$l25 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l26 = $l7;
do {
do {
do {
do {
do {
do {
do {
$t0 = ($l15 === $l6);
if ($t0) { break 1; }
$t1 = ($l14 === $l6);
if ($t1) { break 2; }
$t2 = __loadI64($l16);
$l27 = $t2;
$t3 = !__ltu64($l27, $l3);
if ($t3) { break 3; }
$l7 = $l26;
do {
do {
do {
$l12 = ($l2 + (__mul32((($l27 & 0xFFFFFFFF)), 304))) & 0xFFFFFFFF;
$t4 = __loadI328U($l12 + 72);
$l28 = $t4;
$t5 = ($l28 + 4294967291) & 0xFFFFFFFF;
if ($t5 === 0) { break 10; } elseif ($t5 === 1) { break 1; } elseif ($t5 === 2) { break 2; } else { break 3; }
} while (false);
$t6 = __loadI32($l12 + 80);
$t7 = F259::run($t6);
$l12 = $t7;
$t8 = __loadI328U($l12 + 237);
$l28 = $t8;
$t9 = __loadF64((($l12 + (($l28) ? 120 : 104)) & 0xFFFFFFFF));
$t10 = __loadF64((($l12 + (($l28) ? 112 : 96)) & 0xFFFFFFFF));
$l8 = $l8 + ($t9 + $t10);
$l7 = $l26;
break 9;
} while (false);
$t11 = __loadI328U($l12 + 121);
$l28 = $t11;
$t12 = __loadF64((($l12 + (($l28) ? 112 : 96)) & 0xFFFFFFFF));
$t13 = __loadF64((($l12 + (($l28) ? 104 : 88)) & 0xFFFFFFFF));
$l8 = $l8 + ($t12 + $t13);
$l7 = $l26;
break 8;
} while (false);
$l29 = 0.0;
do {
$t14 = __loadI328U($l12 + 300);
$t15 = ($t14 !== 1);
if ($t15) { break 1; }
$t16 = __loadF64($l12 + 224);
$t17 = __loadF64($l12 + 232);
$l29 = $t16 + $t17;
} while (false);
$t18 = __loadF64($l12 + 152);
$l30 = $l8 + $t18;
$t19 = ($l28 === 8);
if ($t19) { break 4; }
$l31 = 0;
$l32 = 0;
do {
$t20 = __loadI328U($l12 + 59);
$l33 = $t20;
$t21 = $l33;
if ($t21) { break 1; }
$l32 = 0;
$t22 = __loadI328U((($l12 + 16) & 0xFFFFFFFF));
$t23 = $t22;
if ($t23) { break 1; }
$l32 = 1;
$t24 = __loadI32($l12 + 280);
$t25 = ($t24 !== $l22);
if ($t25) { break 1; }
$t26 = __loadF64($l12 + 176);
$t27 = ($t26 != $l21);
if ($t27) { break 1; }
$t28 = __loadF64($l12 + 160);
$t29 = ($t28 != $l20);
if ($t29) { break 1; }
$t30 = __loadF64($l12 + 168);
$t31 = ($t30 == $l19);
if ($t31) { break 7; }
} while (false);
do {
$t32 = __loadI32($l12 + 280);
$l34 = $t32;
$t33 = ($l34 < 14);
if ($t33) { break 1; }
$t34 = __loadI64($l1 + 32);
$l31 = (int)(__ltu64(((($l34 + 4294967282) & 0xFFFFFFFF)), $t34));
} while (false);
$t35 = __loadF64($l12 + 176);
$l8 = $t35;
$t36 = __loadF64($l12 + 160);
$l35 = $t36;
$t37 = __loadF64($l12 + 168);
$l36 = $t37;
F229::run($l13, $l31, $l8, $l35, $l36);
$t38 = __loadF64($l13 + 8);
$l37 = $t38;
$t39 = __loadF64($l13);
$l38 = $t39;
break 5;
} while (false);
__storeI64($l0 + 48, $l23);
__storeI64($l0 + 40, $l24);
__storeI64($l0 + 32, $l25);
__storeF64($l0 + 24, $l11);
__storeF64($l0 + 16, $l10);
__storeF64($l0 + 8, $l9);
__storeF64($l0, $l8);
__storeI328($l0 + 56, $l17 & 1);
$__bloodpdfEngineG0 = ($l13 + 16) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1722380465, 31);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1722380465, 29);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t40 = __loadI328U($l12 + 59);
$l33 = $t40;
$l32 = 0;
$t41 = __loadF64($l12 + 176);
$l8 = $t41;
$t42 = __loadF64($l12 + 160);
$l35 = $t42;
$t43 = __loadF64($l12 + 168);
$l36 = $t43;
$l37 = ($l8 - ($l35 + $l36)) * (0.5);
$l38 = $l37;
} while (false);
$l31 = 1;
do {
do {
do {
do {
$t44 = (($l33 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t44 === 0) { break 1; } elseif ($t44 === 1) { break 2; } elseif ($t44 === 2) { break 2; } elseif ($t44 === 3) { break 1; } elseif ($t44 === 4) { break 2; } elseif ($t44 === 5) { break 3; } elseif ($t44 === 6) { break 3; } else { break 2; }
} while (false);
$t45 = F55::run($l11, $l8);
$l11 = $t45;
$l31 = $l17;
break 3;
} while (false);
$l31 = $l17;
} while (false);
$l38 = $l38 + $l35;
$l37 = $l37 + $l36;
$t46 = __loadF64($l12 + 184);
$l39 = $t46;
$t47 = __loadF64($l12 + 192);
$t48 = __loadF64($l12 + 200);
$t49 = __loadF64($l12 + 208);
$t50 = __loadF64($l12 + 216);
$t51 = F230::run($l33, $l12, $l38, $l37, (($l39 > (0.0))) ? $l39 : $l8, $t47, $t48, $t49, $t50);
$l39 = $t51;
$t52 = F55::run($l9, $l38 - $l39);
$l9 = $t52;
$t53 = F55::run($l10, $l37 + $l39);
$l10 = $t53;
} while (false);
do {
$t54 = ($l32 === 0);
if ($t54) { break 1; }
$t55 = __loadI32($l12 + 280);
$l22 = $t55;
$l19 = $l36;
$l20 = $l35;
$l21 = $l8;
} while (false);
$l17 = $l31;
} while (false);
$l8 = $l29 + $l30;
$l7 = -1;
do {
do {
do {
do {
do {
do {
$t56 = $l28;
if ($t56 === 0) { break 2; } elseif ($t56 === 1) { break 1; } elseif ($t56 === 2) { break 7; } elseif ($t56 === 3) { break 3; } else { break 7; }
} while (false);
$l25 = __add64($l25, 1);
$t57 = (((int)(($l25 === 0))) === 0);
if ($t57) { break 6; }
F38::run(1722380465, 294);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t58 = ($l18 === 0);
if ($t58) { break 1; }
$t59 = ($l26 === -1);
if ($t59) { break 1; }
$t60 = !__ltu64($l26, $l5);
if ($t60) { break 3; }
$t61 = __loadI64((($l4 + (((($l26 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $t61;
$t62 = !__ltu64($l7, $l3);
if ($t62) { break 4; }
do {
$t63 = F261::run(($l2 + (__mul32((($l7 & 0xFFFFFFFF)), 304))) & 0xFFFFFFFF);
$t64 = $t63 & 1;
if ($t64) { break 1; }
$t65 = F262::run($l12);
$t66 = (($t65 & 1) === 0);
if ($t66) { break 2; }
} while (false);
$l24 = __add64($l24, 1);
$t67 = ($l24 === 0);
if ($t67) { break 5; }
} while (false);
$l7 = $l6;
break 5;
} while (false);
$l23 = __add64($l23, 1);
$t68 = (((int)(($l23 === 0))) === 0);
if ($t68) { break 4; }
F38::run(1722380465, 337);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1722380465, 316);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1722380465, 316);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1722380465, 323);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = __add64($l6, 1);
$l16 = ($l16 + 8) & 0xFFFFFFFF;
continue 1;
}
}
}
