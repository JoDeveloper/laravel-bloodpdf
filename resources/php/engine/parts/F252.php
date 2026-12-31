<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F252 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0.0;
$l4 = 0.0;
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
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadF64($l1 + 8);
$l3 = $t0;
do {
do {
do {
do {
$t1 = __loadF64($l1);
$l4 = $t1;
$t2 = ($l4 != (0.0));
if ($t2) { break 1; }
$t3 = ($l3 != (0.0));
if ($t3) { break 1; }
$t4 = __loadF64($l1 + 16);
$t5 = ($t4 != (0.0));
if ($t5) { break 1; }
$t6 = __loadF64($l1 + 24);
$t7 = ($t6 != (0.0));
if ($t7) { break 1; }
$t8 = __loadF64($l1 + 32);
$t9 = ($t8 != (0.0));
if ($t9) { break 1; }
$t10 = __loadF64($l1 + 40);
$t11 = ($t10 != (0.0));
if ($t11) { break 1; }
$t12 = __loadF64($l1 + 48);
$t13 = ($t12 != (0.0));
if ($t13) { break 1; }
$t14 = __loadF64($l1 + 56);
$t15 = ($t14 != (0.0));
if ($t15) { break 1; }
$t16 = __loadF64($l1 + 64);
$t17 = ($t16 != (0.0));
if ($t17) { break 1; }
$t18 = __loadF64($l1 + 72);
$t19 = ($t18 != (0.0));
if ($t19) { break 1; }
$t20 = __loadF64($l1 + 80);
$t21 = ($t20 != (0.0));
if ($t21) { break 1; }
$t22 = __loadF64($l1 + 88);
$t23 = ($t22 != (0.0));
if ($t23) { break 1; }
$l5 = 0;
$t24 = __loadI64($l0 + 136);
$t25 = (((int)(($t24 === 0))) === 0);
if ($t25) { break 2; }
} while (false);
$t26 = F900::run(-3750763034362895579, $l4);
$t27 = F900::run($t26, $l3);
$t28 = __loadF64($l1 + 16);
$t29 = F900::run($t27, $t28);
$t30 = __loadF64($l1 + 24);
$t31 = F900::run($t29, $t30);
$t32 = __loadF64($l1 + 32);
$t33 = F900::run($t31, $t32);
$t34 = __loadF64($l1 + 40);
$t35 = F900::run($t33, $t34);
$t36 = __loadF64($l1 + 48);
$t37 = F900::run($t35, $t36);
$t38 = __loadF64($l1 + 56);
$t39 = F900::run($t37, $t38);
$t40 = __loadF64($l1 + 64);
$t41 = F900::run($t39, $t40);
$t42 = __loadF64($l1 + 72);
$t43 = F900::run($t41, $t42);
$t44 = __loadF64($l1 + 80);
$t45 = F900::run($t43, $t44);
$t46 = __loadF64($l1 + 88);
$t47 = F900::run($t45, $t46);
$l6 = $t47;
$l7 = (((__shru64($l6, 32)) ^ $l6) & 0xFFFFFFFF);
F582::run(($l2 + 32) & 0xFFFFFFFF, $l0, $l7);
$l8 = ($l1 + 64) & 0xFFFFFFFF;
$l9 = ($l1 + 32) & 0xFFFFFFFF;
$t48 = __loadI32($l0 + 152);
$l10 = $t48;
$t49 = __loadI64($l0 + 160);
$l11 = $t49;
$t50 = __loadI32($l0 + 128);
$l12 = $t50;
$t51 = __loadI64($l0 + 136);
$l13 = $t51;
$t52 = __loadI64($l2 + 32);
$l6 = $t52;
$l14 = ((($l6 & 255) === 0)) ? 4294967295 : (((__shru64($l6, 32)) & 0xFFFFFFFF));
$l5 = $l14;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t53 = ($l5 === 4294967295);
if ($t53) { break 2; }
$l6 = $l5;
$t54 = !__ltu64($l6, $l13);
if ($t54) { break 4; }
do {
$l15 = ($l12 + (__mul32($l5, 96))) & 0xFFFFFFFF;
$t55 = F1264::run($l15, $l1);
$t56 = (($t55 & 1) === 0);
if ($t56) { break 1; }
$t57 = F1264::run(($l15 + 32) & 0xFFFFFFFF, $l9);
$t58 = (($t57 & 1) === 0);
if ($t58) { break 1; }
$t59 = F1264::run(($l15 + 64) & 0xFFFFFFFF, $l8);
$t60 = $t59 & 1;
if ($t60) { break 4; }
} while (false);
$t61 = !__ltu64($l6, $l11);
if ($t61) { break 5; }
$t62 = __loadI32((($l10 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l5 = $t62;
continue 1;
}
} while (false);
$l5 = ($l13 & 0xFFFFFFFF);
do {
$t63 = __loadI64($l0 + 144);
$l6 = $t63;
$t64 = __ltu64($l13, $l6);
if ($t64) { break 1; }
F180::run(($l2 + 16) & 0xFFFFFFFF, $l12, $l13, $l6, 96, 3566404515);
$t65 = __loadI32($l2 + 16);
$l12 = $t65;
$t66 = __loadI64($l2 + 24);
$l6 = $t66;
__storeI64($l0 + 128, 0);
__storeI64($l0 + 144, $l6);
__storeI32($l0 + 128, $l12);
} while (false);
__copy($__bloodpdfEngineM, ($l12 + (__mul32($l5, 96))) & 0xFFFFFFFF, $l1, 96);
__storeI64($l0 + 136, __add64($l13, 1));
do {
$t67 = __loadI64($l0 + 168);
$l6 = $t67;
$t68 = __ltu64($l11, $l6);
if ($t68) { break 1; }
F68::run($l2, $l10, $l11, $l6, 4, 3566404515);
$t69 = __loadI32($l2);
$l10 = $t69;
$t70 = __loadI64($l2 + 8);
$l6 = $t70;
__storeI64($l0 + 152, 0);
__storeI64($l0 + 168, $l6);
__storeI32($l0 + 152, $l10);
} while (false);
__storeI64($l0 + 160, __add64($l11, 1));
__storeI32((($l10 + (((($l11 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l14);
F584::run($l0, $l7, $l5);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
$s0 = $l5;
return $s0;
} while (false);
F41::run(1783202257, 109);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1783202257, 120);
throw new \RuntimeException('wasm trap: unreachable');
}
}
