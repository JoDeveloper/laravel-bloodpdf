<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F858 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0.0;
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
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = F152::run(1.0E-6, $l1);
$l3 = $t0;
$t1 = __loadI64($l0 + 8);
$l4 = $t1;
$l5 = 0;
$l6 = 0;
$l7 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = $l7;
$l9 = $l5;
$t2 = ($l9 === $l4);
if ($t2) { break 2; }
$l10 = 1;
do {
$t3 = __loadI32($l0);
$l11 = $t3;
$l12 = __mul32((($l9 & 0xFFFFFFFF)), 40);
$l13 = ($l11 + $l12) & 0xFFFFFFFF;
$t4 = __loadI328U($l13 + 38);
$t5 = $t4;
if ($t5) { break 1; }
$t6 = __loadI328U($l13 + 36);
$l10 = ((int)(($t6 !== 0))) | $l6;
} while (false);
$l5 = __add64($l9, 1);
$l6 = $l10;
$l7 = $l8;
$t7 = __loadI328U($l13 + 37);
$t8 = $t7;
if ($t8) { continue 1; }
$t9 = __loadF64($l13 + 8);
$l1 = __fdiv($t9, $l3);
$t10 = __loadF64($l13);
$l14 = $t10;
do {
$t11 = __loadI64($l0 + 16);
$l15 = $t11;
$t12 = ($l15 !== 0);
if ($t12) { break 1; }
$t13 = __loadI64($l0 + 8);
$l15 = $t13;
__storeI64($l2 + 264, 0);
__storeI64($l2 + 256, $l15);
__storeI32($l2 + 252, 0);
__storeI32($l2 + 248, $l11);
F1631::run(($l2 + 248) & 0xFFFFFFFF, $l15, $l15, 2212467323);
$t14 = __loadI32($l2 + 248);
$l11 = $t14;
$t15 = __loadI64($l2 + 256);
$l7 = $t15;
$t16 = __loadI64($l2 + 264);
$l15 = $t16;
__storeI64($l0 + 16, $l15);
__storeI64($l0 + 8, $l7);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l11);
} while (false);
$l1 = $l14 + $l1;
__storeI64((((($l11 + $l12) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF), 0);
do {
$t17 = ($l9 === 0);
if ($t17) { break 1; }
$t18 = __loadI64($l0 + 8);
$t19 = !__ltu64($l8, $t18);
if ($t19) { break 4; }
$t20 = __loadF64((($l11 + (__mul32((($l8 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF));
$t21 = F152::run($l1, $t20);
$l1 = $t21;
} while (false);
do {
$t22 = ($l15 !== 0);
if ($t22) { break 1; }
$t23 = __loadI64($l0 + 8);
$l15 = $t23;
__storeI64($l2 + 264, 0);
__storeI64($l2 + 256, $l15);
__storeI32($l2 + 252, 0);
__storeI32($l2 + 248, $l11);
F1631::run(($l2 + 248) & 0xFFFFFFFF, $l15, $l15, 2212467323);
$t24 = __loadI32($l2 + 248);
$l11 = $t24;
$t25 = __loadI64($l2 + 256);
$l7 = $t25;
$t26 = __loadI64($l2 + 264);
$l15 = $t26;
__storeI64($l0 + 16, $l15);
__storeI64($l0 + 8, $l7);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l11);
} while (false);
__storeF64((($l11 + $l12) & 0xFFFFFFFF), $l1);
$l6 = $l10;
$l7 = $l9;
$t27 = !__ltu64((__add64($l8, 1)), $l9);
if ($t27) { continue 1; }
$l12 = __mul32((($l8 & 0xFFFFFFFF)), 40);
$t28 = __loadF64((($l11 + $l12) & 0xFFFFFFFF));
$l7 = __sub64($l9, $l8);
$l14 = __fdiv(($l1 - $t28), (__u64tof($l7)));
$l13 = ($l12 + 77) & 0xFFFFFFFF;
$t29 = __loadI64($l0 + 8);
$l16 = $t29;
$l8 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t30 = ($l7 !== $l8);
if ($t30) { break 1; }
$l6 = $l10;
$l7 = $l9;
continue 3;
} while (false);
$t31 = __loadF64((($l11 + $l12) & 0xFFFFFFFF));
$l1 = ($l14 * (__u64tof($l8))) + $t31;
do {
$t32 = ($l15 !== 0);
if ($t32) { break 1; }
__storeI64($l2 + 264, 0);
__storeI64($l2 + 256, $l16);
__storeI32($l2 + 252, 0);
__storeI32($l2 + 248, $l11);
F1631::run(($l2 + 248) & 0xFFFFFFFF, $l16, $l16, 2212467323);
$t33 = __loadI32($l2 + 248);
$l11 = $t33;
$t34 = __loadI64($l2 + 256);
$l16 = $t34;
$t35 = __loadI64($l2 + 264);
$l15 = $t35;
__storeI64($l0 + 16, $l15);
__storeI64($l0 + 8, $l16);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l11);
} while (false);
$l6 = ($l11 + $l13) & 0xFFFFFFFF;
__storeI328($l6, 0);
__storeF64((($l6 + 4294967259) & 0xFFFFFFFF), $l1);
$l13 = ($l13 + 40) & 0xFFFFFFFF;
$l8 = __add64($l8, 1);
continue 1;
}
break;
}
} while (false);
$t36 = __loadI64($l0 + 8);
$l7 = $t36;
$t37 = (($l6 & ((int)(__ltu64(1, $l7)))) !== 1);
if ($t37) { break 2; }
F78::run($l2, 0, 0, 0, 40, $l7 << (2 & 63), 0, 2212467323);
__storeI64($l2 + 232, 0);
__storeI32($l2 + 228, 0);
$t38 = __loadI64($l2 + 16);
__storeI64($l2 + 240, $t38);
$t39 = __loadI64($l2);
__storeI6432($l2 + 224, $t39);
$t40 = __loadI32($l0);
$l17 = $t40;
$t41 = __loadI32($l17 + 32);
$l11 = $t41;
$t42 = __loadF64($l17);
$l1 = $t42;
$t43 = F74::run(($l2 + 224) & 0xFFFFFFFF, 40, 2212467323);
$l13 = $t43;
__storeI64($l13 + 8, 0);
__storeF64($l13, $l1);
__storeI64($l13 + 16, 0);
__storeI64($l13 + 24, 0);
__storeI328($l13 + 38, 0);
__storeI3216($l13 + 36, 0);
__storeI32($l13 + 32, $l11);
__storeI64($l2 + 216, 4606912202822375178);
__storeI64($l2 + 208, 4606461842859638129);
__storeI64($l2 + 200, 4605831338911806259);
__storeI64($l2 + 192, 4604930618986332160);
__storeI64($l2 + 184, 4603939827068310651);
__storeI64($l2 + 176, 4602858963157741732);
__storeI64($l2 + 168, 4601237667291888353);
__storeI64($l2 + 160, 4599436227440940155);
__storeI64($l2 + 152, 4597094355634707497);
__storeI64($l2 + 144, 4594212051873190380);
__storeI64($l2 + 136, 4590429028186199163);
__storeI64($l2 + 128, 4585925428558828667);
__storeI64($l2 + 120, 4579800533065604792);
$l12 = ((($l2 + 80) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l10 = ((($l2 + 40) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
$l15 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t44 = ($l15 === $l7);
if ($t44) { break 1; }
$l11 = ($l17 + (__mul32((($l15 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l2 + 80) & 0xFFFFFFFF, $l11, 40);
$t45 = __loadI328U($l2 + 118);
$l13 = $t45;
do {
do {
do {
$t46 = __loadI328U($l2 + 116);
$l6 = $t46;
$t47 = ($l6 === 0);
if ($t47) { break 1; }
$t48 = (($l13 & 1) === 0);
if ($t48) { break 2; }
} while (false);
$t49 = __loadF64($l2 + 80);
$l18 = $t49;
$t50 = (($l13 & 1) === 0);
if ($t50) { break 5; }
$t51 = __loadI32($l2 + 112);
$l19 = $t51;
__storeI32($l2 + 28, $l19);
$t52 = __loadI32((($l11 + 4294967288) & 0xFFFFFFFF));
$l13 = $t52;
__storeI32($l2 + 32, $l13);
$t53 = __loadF64((($l11 + 4294967256) & 0xFFFFFFFF));
$l20 = $t53;
$l14 = $l18 - $l20;
$t54 = (((int)(($l14 > (1.0E-6)))) === 0);
if ($t54) { break 5; }
$t55 = __loadF64($l2 + 96);
$t56 = __loadF64($l2 + 104);
$l1 = __fdiv((($t55 + (__fdiv($t56, $l3))) - $l20), $l14);
$t57 = (((int)(($l1 <= (0.0001)))) === 0);
if ($t57) { break 2; }
$l1 = $l20 + ($l14 * (0.0001));
break 4;
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 40) & 0xFFFFFFFF, ($l11 + 4294967256) & 0xFFFFFFFF, 40);
$t58 = __loadF64($l2 + 80);
$l18 = $t58;
$t59 = __loadF64($l2 + 40);
$l14 = $t59;
$t60 = (((int)(($l18 > ($l14 + (1.0E-6))))) === 0);
if ($t60) { break 4; }
$l20 = $l18 - $l14;
$l8 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t61 = ($l8 === 16);
if ($t61) { break 5; }
$l1 = (__u64tof($l8)) * (0.0625);
F1632::run(($l2 + 36) & 0xFFFFFFFF, $l10, $l12, $l1, $l6);
$t62 = __loadI32($l2 + 36);
$l11 = $t62;
$t63 = F74::run(($l2 + 224) & 0xFFFFFFFF, 40, 2212467323);
$l13 = $t63;
__storeI64($l13 + 8, 0);
__storeF64($l13, $l14 + ($l1 * $l20));
__storeI64($l13 + 16, 0);
__storeI64($l13 + 24, 0);
__storeI32($l13 + 36, 0);
__storeI32($l13 + 32, $l11);
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
do {
$t64 = (((int)(($l1 >= (0.9999)))) === 0);
if ($t64) { break 1; }
$l1 = $l18 + ($l14 * (-0.0001));
$l19 = $l13;
break 3;
} while (false);
$t65 = (((int)(((\abs(($l1 + (-0.5)))) > (0.001)))) === 0);
if ($t65) { break 3; }
$t66 = F1633::run($l1);
$l21 = __fdiv((-1.0), $t66);
$l11 = ($l2 + 120) & 0xFFFFFFFF;
$l8 = 13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t67 = ($l8 === 0);
if ($t67) { break 4; }
$t68 = __loadF64($l11);
$l1 = $t68;
$t69 = F1633::run($l1);
$t70 = F1634::run($l21 * $t69);
$t71 = F375::run($t70, 0.0, 1.0);
F1632::run(($l2 + 24) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF, ($l2 + 28) & 0xFFFFFFFF, $t71, $l6);
$t72 = __loadI32($l2 + 24);
$l19 = $t72;
$t73 = F74::run(($l2 + 224) & 0xFFFFFFFF, 40, 2212467323);
$l13 = $t73;
__storeI64($l13 + 8, 0);
__storeF64($l13, $l20 + ($l14 * $l1));
__storeI64($l13 + 16, 0);
__storeI64($l13 + 24, 0);
__storeI32($l13 + 36, 0);
__storeI32($l13 + 32, $l19);
$l8 = __add64($l8, -1);
$l11 = ($l11 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t74 = __loadI64($l0 + 16);
$t75 = ($t74 === 0);
if ($t75) { break 1; }
F85::run($l17);
} while (false);
$t76 = __loadI64($l2 + 240);
__storeI64($l0 + 16, $t76);
$t77 = __loadI64($l2 + 232);
__storeI64($l0 + 8, $t77);
$t78 = __loadI64($l2 + 224);
__storeI64($l0, $t78);
break 5;
} while (false);
$t79 = F74::run(($l2 + 224) & 0xFFFFFFFF, 40, 2212467323);
$l13 = $t79;
__storeI64($l13 + 8, 0);
__storeF64($l13, $l1);
__storeI64($l13 + 16, 0);
__storeI64($l13 + 24, 0);
__storeI328($l13 + 38, 0);
__storeI3216($l13 + 36, 0);
__storeI32($l13 + 32, $l19);
} while (false);
$l15 = __add64($l15, 1);
$t80 = __loadI32($l2 + 112);
$l11 = $t80;
$t81 = F74::run(($l2 + 224) & 0xFFFFFFFF, 40, 2212467323);
$l13 = $t81;
__storeI64($l13 + 8, 0);
__storeF64($l13, $l18);
__storeI64($l13 + 16, 0);
__storeI64($l13 + 24, 0);
__storeI328($l13 + 38, 0);
__storeI3216($l13 + 36, 0);
__storeI32($l13 + 32, $l11);
continue 1;
}
} while (false);
F48::run(1106233661, 68);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l2 + 272) & 0xFFFFFFFF;
}
}
