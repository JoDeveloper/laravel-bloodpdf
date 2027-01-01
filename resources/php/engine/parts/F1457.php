<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1457 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 368) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$t0 = __loadI64($l1 + 264);
$l10 = $t0;
$t1 = __loadI32($l3 + 44);
$l11 = $t1;
$l12 = $l11;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t2 = __loadI328U($l3 + 48);
$t3 = ($t2 !== 1);
if ($t3) { break 1; }
$t4 = !__ltu64($l12, $l10);
if ($t4) { break 5; }
$t5 = __loadI32($l1 + 256);
$l4 = $t5;
$t6 = __loadI32($l3 + 40);
F474::run(($l9 + 32) & 0xFFFFFFFF, ($l1 + 1472) & 0xFFFFFFFF, $t6);
$t7 = __loadI64($l9 + 48);
$l10 = $t7;
__storeI64($l9 + 128, $l10);
$t8 = __loadI64($l9 + 40);
__storeI64($l9 + 120, $t8);
$t9 = __loadI64($l9 + 32);
__storeI64($l9 + 112, $t9);
$l3 = ($l4 + (__mul32($l11, 3128))) & 0xFFFFFFFF;
$t10 = __loadI328U($l3 + 3055);
F1448::run(($l9 + 8) & 0xFFFFFFFF, ($l9 + 112) & 0xFFFFFFFF, $t10);
$t11 = __loadI64($l9 + 24);
$l12 = $t11;
__storeI64($l9 + 104, $l12);
$t12 = __loadI64($l9 + 16);
__storeI64($l9 + 96, $t12);
$t13 = __loadI64($l9 + 8);
__storeI64($l9 + 88, $t13);
do {
$t14 = ($l10 < 1);
if ($t14) { break 1; }
F64::run(($l9 + 112) & 0xFFFFFFFF);
} while (false);
F1501::run(($l9 + 328) & 0xFFFFFFFF, $l2, ($l9 + 88) & 0xFFFFFFFF, $l3);
do {
$t15 = ($l12 < 1);
if ($t15) { break 1; }
F64::run(($l9 + 88) & 0xFFFFFFFF);
} while (false);
$t16 = __loadF64($l9 + 336);
$l13 = $t16;
$t17 = __loadF64($l9 + 328);
$l5 = $t17;
break 2;
} while (false);
$t18 = !__ltu64($l12, $l10);
if ($t18) { break 5; }
$t19 = __loadI32($l1 + 256);
$l11 = ($t19 + (__mul32($l11, 3128))) & 0xFFFFFFFF;
$l14 = $l4 & 255;
$l13 = ($l14) ? $l5 : (0.0);
F142::run(($l9 + 296) & 0xFFFFFFFF, $l11, $l13);
F143::run(($l9 + 264) & 0xFFFFFFFF, $l11);
F510::run(($l9 + 328) & 0xFFFFFFFF, $l11, $l13);
$t20 = __loadF64($l9 + 272);
$l15 = $t20;
$t21 = __loadF64($l9 + 352);
$t22 = F152::run(0.0, $t21);
$l13 = $t22;
$t23 = __loadF64($l9 + 336);
$t24 = F152::run(0.0, $t23);
$l16 = $t24;
$t25 = __loadF64($l9 + 320);
$l17 = $t25;
$t26 = __loadF64($l9 + 304);
$l18 = $t26;
$t27 = __loadF64($l9 + 288);
$l19 = $t27;
$l20 = ($l17 + $l18) + $l19;
do {
do {
$t28 = ($l14 === 0);
if ($t28) { break 1; }
F511::run(($l9 + 72) & 0xFFFFFFFF, ($l11 + 1496) & 0xFFFFFFFF, $l5);
$t29 = __loadI64($l9 + 72);
$l14 = (int)(($t29 === 1));
$t30 = __loadI64($l9 + 80);
$l10 = $t30;
break 2;
} while (false);
$l14 = 1;
do {
$t31 = __loadI328U($l11 + 1512);
$t32 = ($t31 === 1);
if ($t32) { break 1; }
$l14 = 0;
$l10 = 0;
break 2;
} while (false);
$t33 = __loadI64($l11 + 1496);
$l10 = $t33;
} while (false);
$l16 = $l13 + $l16;
$l20 = $l20 + $l15;
$t34 = __loadI328U($l3 + 49);
$t35 = ($t34 !== 1);
if ($t35) { break 3; }
do {
do {
do {
$t36 = __loadI328U($l3 + 50);
$t37 = ($t36 !== 1);
if ($t37) { break 1; }
__storeI32($l9 + 140, 0);
$t38 = __loadI64($l6 + 16);
$l12 = $t38;
$l3 = (int)(($l12 === 0));
__storeI64($l9 + 152, ($l3) ? 0 : -5764607523034234880);
$t39 = __loadI32($l6);
$l1 = (int)(($l12 < -6917529027641081856));
__storeI32($l9 + 136, ($l1) ? $l6 : $t39);
$t40 = __loadI64($l6 + 8);
__storeI64($l9 + 144, ($l1) ? ((__shru64($l12, 56)) & 31) : $t40);
$t41 = ($l3 === 0);
if ($t41) { break 2; }
break 3;
} while (false);
__storeI32($l9 + 140, 0);
$t42 = __loadI64($l7 + 16);
$l12 = $t42;
$l3 = (int)(($l12 === 0));
__storeI64($l9 + 152, ($l3) ? 0 : -5764607523034234880);
$t43 = __loadI32($l7);
$l1 = (int)(($l12 < -6917529027641081856));
__storeI32($l9 + 136, ($l1) ? $l7 : $t43);
$t44 = __loadI64($l7 + 8);
__storeI64($l9 + 144, ($l1) ? ((__shru64($l12, 56)) & 31) : $t44);
$t45 = $l3;
if ($t45) { break 2; }
} while (false);
F73::run(($l9 + 136) & 0xFFFFFFFF);
} while (false);
$t46 = __loadI64($l9 + 152);
__storeI64($l9 + 256, $t46);
$t47 = __loadI64($l9 + 144);
__storeI64($l9 + 248, $t47);
$t48 = __loadI64($l9 + 136);
__storeI64($l9 + 240, $t48);
do {
do {
do {
do {
$t49 = (($l4 & 255) === 0);
if ($t49) { break 1; }
$t50 = __loadI64($l9 + 152);
$l12 = $t50;
$t51 = __loadI64($l9 + 144);
$t52 = (((($l12 < -6917529027641081856)) ? ((__shru64($l12, 56)) & 31) : $t51) === 0);
if ($t52) { break 2; }
F1501::run(($l9 + 200) & 0xFFFFFFFF, $l2, ($l9 + 240) & 0xFFFFFFFF, $l11);
$t53 = __loadI64($l9 + 256);
$t54 = ($t53 < 1);
if ($t54) { break 3; }
F64::run(($l9 + 240) & 0xFFFFFFFF);
break 3;
} while (false);
F1578::run(($l9 + 328) & 0xFFFFFFFF, $l2, $l11, ($l9 + 240) & 0xFFFFFFFF);
do {
$t55 = __loadI64($l9 + 256);
$t56 = ($t55 < 1);
if ($t56) { break 1; }
F64::run(($l9 + 240) & 0xFFFFFFFF);
} while (false);
$t57 = __loadF64($l9 + 336);
$l13 = $t57;
$t58 = __loadF64($l9 + 328);
$l5 = $t58;
break 3;
} while (false);
do {
$t59 = __loadI64($l9 + 256);
$t60 = ($t59 < 1);
if ($t60) { break 1; }
F64::run(($l9 + 240) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, ($l9 + 200) & 0xFFFFFFFF, 0, 40);
} while (false);
F511::run(($l9 + 56) & 0xFFFFFFFF, ($l11 + 1448) & 0xFFFFFFFF, $l5);
do {
$t61 = __loadI64($l9 + 56);
$t62 = ($t61 !== 1);
if ($t62) { break 1; }
$t63 = __loadI328U((($l11 + 3037) & 0xFFFFFFFF));
$t64 = __loadI64($l9 + 64);
$t65 = F512::run($t63, \unpack('e', \pack('q', $t64))[1], $l18, $l17, $l15, $l19);
$l5 = $l16 + ($l20 + $t65);
$l13 = $l5;
break 2;
} while (false);
$t66 = __loadF64($l9 + 208);
$l13 = $l16 + ($l20 + $t66);
$t67 = __loadF64($l9 + 200);
$l5 = $l16 + ($l20 + $t67);
} while (false);
$t68 = $l14;
if ($t68) { break 2; }
} while (false);
$l15 = $l5;
break 7;
} while (false);
$t69 = __loadI328U((($l11 + 3037) & 0xFFFFFFFF));
$t70 = F512::run($t69, \unpack('e', \pack('q', $l10))[1], $l18, $l17, $l15, $l19);
$l15 = $l16 + ($l20 + $t70);
break 6;
} while (false);
$t71 = __loadI32($l3 + 40);
F888::run(($l9 + 160) & 0xFFFFFFFF, $l1, $l2, $t71, $l8);
do {
$t72 = ($l14 === 0);
if ($t72) { break 1; }
$t73 = __loadI328U((($l11 + 3037) & 0xFFFFFFFF));
$t74 = F512::run($t73, \unpack('e', \pack('q', $l10))[1], $l18, $l17, $l15, $l19);
$l15 = $l16 + ($l20 + $t74);
break 5;
} while (false);
$t75 = F867::run($l11);
$t76 = (($t75 & 1) === 0);
if ($t76) { break 3; }
do {
do {
$t77 = __loadI328U((($l11 + 1464) & 0xFFFFFFFF));
$l3 = $t77;
$t78 = $l3;
if ($t78 === 0) { break 2; } elseif ($t78 === 1) { break 1; } elseif ($t78 === 2) { break 2; } else { break 1; }
} while (false);
$t79 = ($l3 !== 3);
if ($t79) { break 4; }
$t80 = __loadF64((($l11 + 1456) & 0xFFFFFFFF));
$t81 = ($t80 == (0.0));
if ($t81) { break 4; }
} while (false);
$l15 = $l20 + $l16;
break 4;
} while (false);
F48::run(1525738678, 5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1525738678, 35);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t82 = __loadF64($l9 + 160);
$l15 = $t82;
} while (false);
$t83 = __loadF64($l9 + 168);
$l13 = $t83;
$t84 = __loadF64($l9 + 160);
$l5 = $t84;
} while (false);
__storeF64($l0 + 16, $l15);
__storeF64($l0 + 8, $l13);
__storeF64($l0, $l5);
$__bloodpdfEngineG0 = ($l9 + 368) & 0xFFFFFFFF;
}
}
