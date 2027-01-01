<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2474 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
$t0 = ($l4 > 15);
if ($t0) { break 1; }
$t1 = __loadI64($l2 + 40);
$l6 = $t1;
$t2 = ($l6 === 0);
if ($t2) { break 1; }
$t3 = __loadI64($l0 + 264);
$t4 = __loadI32($l2 + 84);
$l7 = $t4;
$t5 = !__ltu64($l7, $t3);
if ($t5) { break 1; }
$t6 = __loadI32($l0 + 256);
$t7 = __loadI328U((((($t6 + (__mul32($l7, 3128))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF));
$t8 = (($t7 & 28) === 4);
if ($t8) { break 1; }
do {
$t9 = __loadI64($l0 + 2136);
$t10 = __loadI32($l2 + 88);
$l7 = $t10;
$t11 = !__ltu64($l7, $t9);
if ($t11) { break 1; }
$t12 = __loadI32($l0 + 2128);
$l7 = ($t12 + (__mul32($l7, 96))) & 0xFFFFFFFF;
$t13 = __loadF64($l7 + 64);
$t14 = __loadF64($l7 + 80);
$t15 = __loadF64($l7 + 32);
$t16 = __loadF64($l7 + 48);
$t17 = F152::run(0.0, ((($l3 - $t13) - $t14) - $t15) - $t16);
$l8 = $t17;
$t18 = ($l8 <= (0.0));
if ($t18) { break 2; }
$t19 = __loadI32($l2 + 32);
$l9 = $t19;
do {
$t20 = __loadI64($l2 + 48);
$t21 = ($t20 !== 0);
if ($t21) { break 1; }
__storeI64($l5 + 24, 0);
__storeI64($l5 + 16, $l6);
__storeI32($l5 + 12, 0);
__storeI32($l5 + 8, $l9);
F477::run(($l5 + 8) & 0xFFFFFFFF, $l6, $l6, 2110436227);
$t22 = __loadI32($l5 + 8);
$l9 = $t22;
$t23 = __loadI64($l5 + 16);
$l10 = $t23;
$t24 = __loadI64($l5 + 24);
__storeI64($l2 + 48, $t24);
__storeI64($l2 + 40, $l10);
__storeI32($l2 + 36, 0);
__storeI32($l2 + 32, $l9);
} while (false);
$l11 = ($l4 + 1) & 0xFFFFFFFF;
$l10 = 0;
$l12 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = ($l9 + (__mul32((($l10 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
$l13 = \abs($l12);
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t25 = ($l6 === $l10);
if ($t25) { break 2; }
do {
do {
$t26 = __loadI64($l0 + 264);
$t27 = __loadI32((($l4 + 84) & 0xFFFFFFFF));
$l7 = $t27;
$t28 = !__ltu64($l7, $t26);
if ($t28) { break 1; }
$t29 = __loadI32($l0 + 256);
$l7 = ($t29 + (__mul32($l7, 3128))) & 0xFFFFFFFF;
$t30 = __loadI328U($l7 + 3036);
$t31 = (($t30 & 6) === 2);
if ($t31) { break 1; }
$t32 = __loadI328U($l7 + 3087);
$t33 = $t32;
if ($t33) { break 1; }
do {
$t34 = (((int)(($l13 > (0.001)))) === 0);
if ($t34) { break 1; }
F113::run($l0, $l4, 0.0, $l12);
} while (false);
do {
$t35 = __loadI328U((($l7 + 1488) & 0xFFFFFFFF));
$l14 = $t35;
$t36 = ($l14 === 2);
if ($t36) { break 1; }
$t37 = ($l14 !== 3);
if ($t37) { break 2; }
$t38 = __loadF64((($l7 + 1480) & 0xFFFFFFFF));
$t39 = ($t38 == (0.0));
if ($t39) { break 2; }
} while (false);
$t40 = __loadI64($l0 + 2136);
$t41 = __loadI32((($l4 + 88) & 0xFFFFFFFF));
$l14 = $t41;
$t42 = !__ltu64($l14, $t40);
if ($t42) { break 5; }
do {
$t43 = __loadI32($l0 + 2128);
$l14 = ($t43 + (__mul32($l14, 96))) & 0xFFFFFFFF;
$t44 = __loadF64($l14 + 32);
$l15 = $t44;
$t45 = __loadF64($l14 + 48);
$l16 = $t45;
$t46 = __loadF64($l14 + 64);
$l17 = $t46;
$t47 = __loadF64($l14 + 80);
$l18 = $t47;
$l19 = (($l15 + $l16) + $l17) + $l18;
$t48 = __loadI328U((($l7 + 3037) & 0xFFFFFFFF));
$t49 = F255::run(($l7 + 1472) & 0xFFFFFFFF, $l8);
$t50 = F1141::run($t48, $t49, $l15, $l16, $l17, $l18);
$t51 = F1066::run($l7, $t50, $l8, $l15, $l16, $l17, $l18);
$l15 = $l19 + $t51;
$t52 = __loadF64((($l4 + 24) & 0xFFFFFFFF));
$l16 = $t52;
$t53 = (((int)(($l15 > ($l16 + (0.01))))) === 0);
if ($t53) { break 1; }
F1478::run($l0, $l1, $l4, $l15);
break 7;
} while (false);
$t54 = (((int)(($l15 < ($l16 + (-0.01))))) === 0);
if ($t54) { break 1; }
$t55 = __loadI328U($l7 + 3038);
$t56 = $t55;
if ($t56) { break 2; }
} while (false);
$l10 = __add64($l10, 1);
$l4 = ($l4 + 104) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
__storeF64($l4 + 24, $l15);
$t57 = __loadI32($l4 + 92);
$l7 = $t57;
$t58 = ($l7 === 4294967295);
if ($t58) { break 3; }
$t59 = __loadI64($l0 + 3088);
$l20 = $t59;
$t60 = !__ltu64($l7, $l20);
if ($t60) { break 3; }
$t61 = __loadI32($l0 + 3080);
$l14 = $t61;
$l21 = __mul32($l7, 696);
$l7 = ($l14 + $l21) & 0xFFFFFFFF;
$t62 = __loadI328U((($l7 + 112) & 0xFFFFFFFF));
$t63 = ($t62 !== 1);
if ($t63) { break 3; }
$t64 = __loadF64((($l7 + 136) & 0xFFFFFFFF));
$l17 = $t64;
$t65 = __loadF64((($l7 + 128) & 0xFFFFFFFF));
$l18 = $t65;
$t66 = __loadF64((($l7 + 120) & 0xFFFFFFFF));
$l13 = $t66;
$t67 = F152::run(0.0, $l15 - $l19);
$l19 = $t67;
do {
$t68 = __loadI64($l0 + 3096);
$t69 = (((int)(($t68 === 0))) === 0);
if ($t69) { break 1; }
__storeI64($l5 + 24, 0);
__storeI64($l5 + 16, $l20);
__storeI32($l5 + 12, 0);
__storeI32($l5 + 8, $l14);
F148::run(($l5 + 8) & 0xFFFFFFFF, $l20, $l20, 2110436227);
$t70 = __loadI32($l5 + 8);
$l14 = $t70;
$t71 = __loadI64($l5 + 16);
$l20 = $t71;
$t72 = __loadI64($l5 + 24);
__storeI64($l0 + 3096, $t72);
__storeI64($l0 + 3088, $l20);
__storeI32($l0 + 3084, 0);
__storeI32($l0 + 3080, $l14);
} while (false);
$l7 = ($l14 + $l21) & 0xFFFFFFFF;
__storeF64((($l7 + 144) & 0xFFFFFFFF), $l19);
__storeF64((($l7 + 136) & 0xFFFFFFFF), $l17);
__storeF64((($l7 + 128) & 0xFFFFFFFF), $l18);
__storeF64((($l7 + 120) & 0xFFFFFFFF), $l13);
__storeI328((($l7 + 112) & 0xFFFFFFFF), 1);
break 3;
} while (false);
$t73 = (((int)(($l12 > (0.0)))) === 0);
if ($t73) { break 5; }
$t74 = __loadF64($l2 + 24);
$l15 = $t74;
$t75 = F157::run($l3, $l12 + $l15);
$l3 = $t75;
$t76 = (((int)(($l3 > $l15))) === 0);
if ($t76) { break 5; }
__storeF64($l2 + 24, $l3);
F907::run($l0, $l1, $l2);
break 5;
} while (false);
F48::run(1055218113, 160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = __add64($l10, 1);
F2474::run($l0, $l1, $l4, $l15, $l11);
$l12 = $l12 + ($l15 - $l16);
continue 1;
}
} while (false);
F48::run(1055218113, 60);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
}
}
