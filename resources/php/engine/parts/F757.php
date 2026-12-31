<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F757 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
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
$l2 = ($__bloodpdfEngineG0 - 2784) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
do {
do {
$t0 = __loadI32($l0 + 5168);
$l3 = ($t0 + 1) & 0xFFFFFFFF;
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$l4 = ($l0 + 4800) & 0xFFFFFFFF;
$t2 = __loadI32($l1);
$t3 = __loadI64($l1 + 16);
$l5 = $t3;
$l6 = (int)(($l5 < -6917529027641081856));
$l7 = ($l6) ? $l1 : $t2;
$l8 = 0;
do {
$t4 = __loadI64($l1 + 8);
$l9 = ($l6) ? ((__shru64($l5, 56)) & 31) : $t4;
$t5 = __loadI64($l0 + 4816);
$l5 = $t5;
$t6 = __loadI64($l0 + 4808);
$l6 = (int)(($l5 < -6917529027641081856));
$t7 = ($l9 !== (($l6) ? ((__shru64($l5, 56)) & 31) : $t6));
if ($t7) { break 1; }
do {
$t8 = ($l9 === 0);
if ($t8) { break 1; }
$t9 = __loadI32($l0 + 4800);
$t10 = F20::run($l7, ($l6) ? $l4 : $t9, ($l9 & 0xFFFFFFFF));
$t11 = $t10;
if ($t11) { break 2; }
} while (false);
$t12 = __loadI32($l0 + 5172);
$l8 = ($t12 + 1) & 0xFFFFFFFF;
$t13 = ($l8 === 0);
if ($t13) { break 3; }
} while (false);
do {
$t14 = __loadI64($l0 + 4760);
$l10 = $t14;
$l11 = $l3;
$l12 = (int)(($l10 !== $l11));
$t15 = $l12;
if ($t15) { break 1; }
$l13 = ($l2 + 72) & 0xFFFFFFFF;
$l14 = ($l0 + 4608) & 0xFFFFFFFF;
$t16 = __loadI64($l0 + 4640);
$l5 = __add64($t16, 1);
$t17 = __loadI32($l0 + 4632);
$l6 = ($t17 + 911) & 0xFFFFFFFF;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = __add64($l5, -1);
$t18 = ($l5 === 0);
if ($t18) { break 2; }
$t19 = __loadI328U($l6);
$l15 = $t19;
$l6 = ($l6 + 920) & 0xFFFFFFFF;
$t20 = ($l15 === 0);
if ($t20) { continue 1; }
break;
}
$t21 = __loadI328U($l0 + 5208);
$t22 = __loadI32($l0 + 4752);
$l6 = $t22;
$t23 = __loadF64($l6 + 848);
F558::run(($l2 + 1864) & 0xFFFFFFFF, $l14, ($l0 + 3776) & 0xFFFFFFFF, $l3, $l1, $t21, $t23, $l8);
break 2;
} while (false);
$t24 = __loadI64($l0 + 4784);
$l10 = $t24;
$l15 = $l3 & 1;
$t25 = !__ltu64($l15, $l10);
if ($t25) { break 6; }
do {
$t26 = __loadI32($l0 + 4776);
$l16 = $t26;
$l6 = ($l16 + (__mul32($l15, 904))) & 0xFFFFFFFF;
$t27 = __loadI328U($l6);
$t28 = ($t27 === 0);
if ($t28) { break 1; }
$t29 = __loadI64($l6 + 592);
$l5 = $t29;
$t30 = __loadI64($l6 + 584);
$l17 = (int)(($l5 < -6917529027641081856));
$t31 = ((($l17) ? ((__shru64($l5, 56)) & 31) : $t30) !== $l9);
if ($t31) { break 1; }
do {
$t32 = ($l9 === 0);
if ($t32) { break 1; }
$t33 = __loadI32($l6 + 576);
$t34 = F20::run(($l17) ? (($l6 + 576) & 0xFFFFFFFF) : $t33, $l7, ($l9 & 0xFFFFFFFF));
$t35 = $t34;
if ($t35) { break 2; }
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 968) & 0xFFFFFFFF, ($l6 + 8) & 0xFFFFFFFF, 896);
F415::run(($l2 + 968) & 0xFFFFFFFF);
$t36 = __loadI32($l0 + 4752);
$l6 = $t36;
do {
$t37 = __loadI64($l0 + 4768);
$l5 = $t37;
$t38 = __ltu64($l11, $l5);
if ($t38) { break 1; }
F180::run(($l2 + 24) & 0xFFFFFFFF, $l6, $l11, $l5, 896, 3509579253);
$t39 = __loadI32($l2 + 24);
$l6 = $t39;
$t40 = __loadI64($l2 + 32);
$l5 = $t40;
__storeI64($l0 + 4752, 0);
__storeI64($l0 + 4768, $l5);
__storeI32($l0 + 4752, $l6);
} while (false);
__copy($__bloodpdfEngineM, ($l6 + (__mul32($l3, 896))) & 0xFFFFFFFF, ($l2 + 968) & 0xFFFFFFFF, 896);
break 3;
} while (false);
$t41 = __loadI328U($l0 + 5208);
$t42 = __loadI32($l0 + 4752);
$l6 = $t42;
$t43 = __loadF64($l6 + 848);
F558::run(($l2 + 1864) & 0xFFFFFFFF, $l14, ($l0 + 3776) & 0xFFFFFFFF, $l3, $l1, $t41, $t43, $l8);
__copy($__bloodpdfEngineM, $l13, ($l2 + 1864) & 0xFFFFFFFF, 896);
F415::run($l13);
__storeI328($l2 + 64, 1);
do {
$t44 = __loadI64($l0 + 4792);
$t45 = ($t44 !== 0);
if ($t45) { break 1; }
__storeI64($l2 + 2760, 0);
__storeI64($l2 + 2776, 0);
__storeI64($l2 + 2768, $l10);
__storeI32($l2 + 2760, $l16);
F758::run(($l2 + 2760) & 0xFFFFFFFF, $l10, $l10);
$t46 = __loadI32($l2 + 2760);
$l16 = $t46;
__storeI32($l0 + 4776, $l16);
$t47 = __loadI64($l2 + 2768);
__storeI64($l0 + 4784, $t47);
$t48 = __loadI64($l2 + 2776);
__storeI64($l0 + 4792, $t48);
} while (false);
do {
$l15 = ($l16 + (__mul32($l15, 904))) & 0xFFFFFFFF;
$t49 = __loadI328U($l15);
$t50 = ($t49 !== 1);
if ($t50) { break 1; }
F759::run($l15);
} while (false);
__copy($__bloodpdfEngineM, $l15, ($l2 + 64) & 0xFFFFFFFF, 904);
} while (false);
do {
$t51 = __loadI64($l0 + 4768);
$l5 = $t51;
$t52 = __ltu64($l11, $l5);
if ($t52) { break 1; }
F180::run(($l2 + 8) & 0xFFFFFFFF, $l6, $l11, $l5, 896, 3509579253);
$t53 = __loadI32($l2 + 8);
$l6 = $t53;
$t54 = __loadI64($l2 + 16);
$l5 = $t54;
__storeI64($l0 + 4752, 0);
__storeI64($l0 + 4768, $l5);
__storeI32($l0 + 4752, $l6);
} while (false);
__copy($__bloodpdfEngineM, ($l6 + (__mul32($l3, 896))) & 0xFFFFFFFF, ($l2 + 1864) & 0xFFFFFFFF, 896);
} while (false);
$l10 = __add64($l11, 1);
__storeI64($l0 + 4760, $l10);
} while (false);
__storeI32($l0 + 5168, $l3);
$t55 = __loadI64($l1);
__storeI64($l2 + 40, $t55);
$t56 = __loadI64($l1 + 8);
__storeI64($l2 + 48, $t56);
$t57 = __loadI64($l1 + 16);
$l5 = $t57;
__storeI64($l2 + 56, $l5);
do {
do {
$t58 = ($l5 > 0);
if ($t58) { break 1; }
$t59 = ($l5 !== -5764607523034234880);
if ($t59) { break 2; }
} while (false);
F179::run(($l2 + 40) & 0xFFFFFFFF);
} while (false);
do {
$t60 = __loadI64($l0 + 4816);
$t61 = ($t60 < 1);
if ($t61) { break 1; }
F61::run($l4);
} while (false);
$t62 = __loadI64($l2 + 56);
__storeI64($l4 + 16, $t62);
$t63 = __loadI64($l2 + 48);
__storeI64($l4 + 8, $t63);
$t64 = __loadI64($l2 + 40);
__storeI64($l4, $t64);
__storeI328($l0 + 5204, 0);
__storeI32($l0 + 5172, $l8);
__storeI3216($l0 + 5205, 1);
$t65 = __loadF64($l0 + 5120);
__storeF64($l0 + 5112, $t65);
do {
$t66 = $l12;
if ($t66) { break 1; }
$t67 = !__ltu64($l11, $l10);
if ($t67) { break 5; }
$t68 = __loadI32($l0 + 4752);
$t69 = __loadI328U((($t68 + (__mul32($l3, 896))) & 0xFFFFFFFF) + 563);
$t70 = ($t69 !== 1);
if ($t70) { break 1; }
__storeI32($l0 + 5196, 0);
} while (false);
do {
$t71 = __loadI64($l0 + 5072);
$l5 = $t71;
$t72 = ($l5 === 0);
if ($t72) { break 1; }
__storeI64($l0 + 5072, 0);
$t73 = __loadI32($l0 + 5064);
$l6 = $t73;
__storeI64($l0 + 5064, 0);
$t74 = __loadI64($l0 + 5080);
$l11 = $t74;
__storeI64($l0 + 5080, 0);
F760::run($l0, $l6, $l5, $l3, 1);
$t75 = ($l11 === 0);
if ($t75) { break 1; }
F70::run($l6);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 2784) & 0xFFFFFFFF;
return;
} while (false);
F38::run(1754789626, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1754789626, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1754789626, 49);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1754789626, 130);
throw new \RuntimeException('wasm trap: unreachable');
}
}
