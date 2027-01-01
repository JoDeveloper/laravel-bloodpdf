<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F580 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0;
$l26 = 0;
$l27 = 0.0;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l4 > 255);
if ($t0) { break 5; }
$t1 = __loadF64($l0 + 24);
$l5 = $t1;
$l6 = $l1 + (0.02);
$t2 = ($l5 <= $l6);
if ($t2) { break 5; }
do {
$t3 = (((int)(($l1 <= (0.02)))) === 0);
if ($t3) { break 1; }
$t4 = $l4;
if ($t4) { break 1; }
$s0 = 1;
return $s0;
} while (false);
do {
do {
do {
do {
$t5 = __loadI64($l2 + 264);
$l7 = $t5;
$t6 = __loadI32($l0 + 84);
$l8 = $t6;
$t7 = !__ltu64($l8, $l7);
if ($t7) { break 1; }
$t8 = __loadI32($l2 + 256);
$l9 = $t8;
$l10 = 1;
$t9 = __loadI328U($l0 + 102);
$l11 = $t9;
$t10 = F583::run($l11);
$t11 = $t10 & 1;
if ($t11) { break 10; }
$l12 = ($l9 + (__mul32($l8, 3128))) & 0xFFFFFFFF;
$t12 = __loadI328U($l12 + 3084);
$t13 = ($t12 === 2);
if ($t13) { break 10; }
$l10 = 0;
do {
$t14 = $l11;
if ($t14 === 0) { break 1; } elseif ($t14 === 1) { break 11; } elseif ($t14 === 2) { break 11; } elseif ($t14 === 3) { break 11; } elseif ($t14 === 4) { break 1; } else { break 11; }
} while (false);
$t15 = __loadI328U($l12 + 3085);
$t16 = $t15;
if ($t16) { break 9; }
$t17 = __loadI64($l3 + 136);
$l13 = $t17;
$t18 = __loadI32($l0 + 88);
$l10 = $t18;
$t19 = !__ltu64($l10, $l13);
if ($t19) { break 2; }
$t20 = __loadI32($l3 + 128);
$l14 = $t20;
$l10 = ($l14 + (__mul32($l10, 96))) & 0xFFFFFFFF;
$t21 = __loadF64($l10 + 32);
$t22 = __loadF64($l10 + 64);
$l15 = $t21 + $t22;
$t23 = __loadF64($l10 + 80);
$l16 = $t23;
$t24 = __loadF64($l10 + 48);
$l17 = $t24;
do {
$l8 = ($l0 + 40) & 0xFFFFFFFF;
$t25 = __loadI64($l8);
$t26 = ($t25 !== 0);
if ($t26) { break 1; }
do {
do {
$t27 = __loadI3216U($l0 + 100);
$t28 = ($t27 === 0);
if ($t28) { break 1; }
do {
$t29 = __loadI328U($l12 + 3050);
$t30 = ($t29 !== 1);
if ($t30) { break 1; }
$t31 = __loadF64($l12 + 2808);
$t32 = __loadF64($l12 + 2816);
$l1 = $t31 * $t32;
break 3;
} while (false);
$t33 = __loadF64($l12 + 2816);
$l1 = $t33;
break 2;
} while (false);
$t34 = F567::run($l12);
$l1 = ($t34 & 1) ? (0.0) : ($l17 + $l16);
} while (false);
$s0 = (int)((($l15 + $l1) > $l6));
return $s0;
} while (false);
$t35 = F606::run($l0, $l2);
$l18 = $t35;
do {
do {
do {
do {
do {
do {
$l19 = (int)(($l11 !== 4));
$t36 = $l19;
if ($t36) { break 1; }
$t37 = (($l18 & 1) === 0);
if ($t37) { break 2; }
} while (false);
$t38 = $l18 & 1;
if ($t38) { break 2; }
break 9;
} while (false);
$t39 = (($l17 + $l16) <= (0.0));
if ($t39) { break 2; }
break 3;
} while (false);
$t40 = F731::run($l0, $l2);
$t41 = $t40 & 1;
if ($t41) { break 3; }
} while (false);
$t42 = F567::run($l12);
$t43 = $t42 & 1;
if ($t43) { break 1; }
$t44 = __loadI64($l8);
$l20 = $t44;
$l21 = 0;
$t45 = __loadF64($l0 + 8);
$l22 = $t45;
$l23 = $l22;
$l24 = $l22;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = ((__mul32((($l21 & 0xFFFFFFFF)), 104)) + 84) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t46 = ($l20 === $l21);
if ($t46) { break 2; }
$l21 = __add64($l21, 1);
$t47 = __loadI32($l0 + 32);
$l25 = $t47;
$l11 = ($l25 + $l10) & 0xFFFFFFFF;
$l26 = ($l10 + 104) & 0xFFFFFFFF;
$l10 = $l26;
$t48 = __loadI32($l11);
$t49 = F732::run($t48, $l2);
$t50 = $t49 & 1;
if ($t50) { continue 1; }
break;
}
$l10 = ((($l25 + $l26) & 0xFFFFFFFF) + 4294967108) & 0xFFFFFFFF;
$t51 = __loadI32($l10 + 88);
$l11 = $t51;
$t52 = !__ltu64($l11, $l13);
if ($t52) { break 7; }
$t53 = __loadF64($l10 + 8);
$t54 = __loadF64($l10 + 24);
$l27 = $t53 + $t54;
$t55 = F152::run($l24, $l27);
$l24 = $t55;
$t56 = __loadF64((((($l14 + (__mul32($l11, 96))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF));
$t57 = F152::run($l23, $l27 + $t56);
$l23 = $t57;
continue 2;
} while (false);
break;
}
$t58 = (((int)((($l24 - $l22) <= $l6))) === 0);
if ($t58) { break 1; }
$l10 = 1;
$t59 = (((int)(($l5 > (($l16 + ($l17 + ($l23 - $l22))) + (0.02))))) === 0);
if ($t59) { break 12; }
} while (false);
$t60 = (($l18 & 1) === 0);
if ($t60) { break 5; }
} while (false);
$l25 = ($l4 + 1) & 0xFFFFFFFF;
$l5 = $l15 + (0.02);
$t61 = __loadI64((($l0 + 40) & 0xFFFFFFFF));
$l21 = $t61;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t62 = ($l21 === 0);
if ($t62) { break 10; }
$t63 = __loadI32($l0 + 32);
$l11 = ($t63 + $l8) & 0xFFFFFFFF;
$t64 = __loadF64((($l11 + 8) & 0xFFFFFFFF));
$l16 = $t64;
$t65 = __loadF64($l0 + 8);
$l17 = $t65;
do {
$t66 = __loadI32((($l11 + 84) & 0xFFFFFFFF));
$t67 = F732::run($t66, $l2);
$t68 = $t67 & 1;
if ($t68) { break 1; }
$l16 = $l16 - $l17;
$t69 = (((int)(($l15 > $l6))) ^ 4294967295) & (((int)(($l16 <= $l5))) ^ 1);
if ($t69) { break 1; }
$l10 = 1;
$t70 = F580::run($l11, $l1 - $l16, $l2, $l3, $l25);
$t71 = $t70 & 1;
if ($t71) { break 12; }
} while (false);
$l21 = __add64($l21, -1);
$l8 = ($l8 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(35298229, 28);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(35298229, 68);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(35298229, 187);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l21 = 0;
$l10 = 84;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t72 = __loadI64($l8);
$l20 = $t72;
$l11 = (int)(!__ltu64($l21, $l20));
$t73 = $l11;
if ($t73) { break 2; }
$t74 = __loadI32($l0 + 32);
$t75 = __loadI32((($t74 + $l10) & 0xFFFFFFFF));
$t76 = F732::run($t75, $l2);
$t77 = (($t76 & 1) === 0);
if ($t77) { break 2; }
$l10 = ($l10 + 104) & 0xFFFFFFFF;
$l21 = __add64($l21, 1);
continue 1;
}
} while (false);
$t78 = ($l21 === $l20);
if ($t78) { break 5; }
do {
do {
do {
$t79 = ($l19 === 0);
if ($t79) { break 1; }
do {
do {
$t80 = !__ltu64($l21, $l20);
if ($t80) { break 1; }
$t81 = __loadI32($l0 + 32);
$l10 = $t81;
$l8 = ($l21 & 0xFFFFFFFF);
$t82 = __loadI32((((($l10 + (__mul32($l8, 104))) & 0xFFFFFFFF) + 88) & 0xFFFFFFFF));
$l11 = $t82;
$t83 = __ltu64($l11, $l13);
if ($t83) { break 2; }
F48::run(35298229, 321);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(35298229, 327);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t84 = (((int)(($l15 <= $l6))) === 0);
if ($t84) { break 3; }
$t85 = __loadF64((($l14 + (__mul32($l11, 96))) & 0xFFFFFFFF));
$l15 = ($l15 + $t85) + (0.02);
break 2;
} while (false);
$t86 = (((int)(($l15 <= $l6))) === 0);
if ($t86) { break 2; }
$t87 = $l11;
if ($t87) { break 4; }
$l8 = ($l21 & 0xFFFFFFFF);
$t88 = __loadI32($l0 + 32);
$l10 = $t88;
$l15 = 0.02;
} while (false);
$t89 = __loadF64((((($l10 + (__mul32($l8, 104))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$t90 = __loadF64($l0 + 8);
$t91 = (($t89 - $t90) > $l15);
if ($t91) { break 6; }
} while (false);
do {
do {
$t92 = F575::run($l0);
$t93 = (($t92 & 1) === 0);
if ($t93) { break 1; }
$t94 = __loadI32($l12 + 2996);
$l10 = $t94;
$l21 = ((($l10 > 1)) ? $l10 : 1);
$l21 = (__ltu64($l20, $l21)) ? $l20 : $l21;
$l20 = __add64($l21, -1);
$t95 = !__ltu64($l21, $l20);
if ($t95) { break 2; }
F45::run(35298229, 364);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t96 = !__ltu64($l21, $l20);
if ($t96) { break 4; }
$t97 = __loadI32($l0 + 32);
$l8 = ($t97 + (__mul32((($l21 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t98 = __loadI32($l8 + 84);
$l11 = $t98;
$t99 = !__ltu64($l11, $l7);
if ($t99) { break 5; }
$l10 = 0;
$t100 = __loadI328U((((($l9 + (__mul32($l11, 3128))) & 0xFFFFFFFF) + 3087) & 0xFFFFFFFF));
$t101 = $t100;
if ($t101) { break 7; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t102 = __loadF64($l8 + 8);
$t103 = __loadF64($l0 + 8);
$l1 = $l1 - ($t102 - $t103);
$l0 = $l8;
continue 2;
} while (false);
break;
}
$t104 = __loadI32($l0 + 32);
$l10 = ($t104 + (__mul32((($l20 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$t105 = __loadF64($l10 + 8);
$t106 = __loadF64($l10 + 24);
$t107 = __loadF64($l0 + 8);
$s0 = (int)(((($t105 + $t106) - $t107) > $l6));
return $s0;
} while (false);
F48::run(35298229, 342);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(35298229, 393);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(35298229, 399);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = 0;
} while (false);
return $l10;
}
}
