<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F144 {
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
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
do {
do {
$t0 = __loadF64($l1);
$l3 = $t0;
$t1 = ($l3 != (0.0));
if ($t1) { break 1; }
$t2 = __loadF64($l1 + 8);
$t3 = ($t2 != (0.0));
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
$l4 = 0;
$t24 = __loadI64($l0 + 136);
$t25 = (((int)(($t24 === 0))) === 0);
if ($t25) { break 2; }
} while (false);
$t26 = F784::run(-3750763034362895579, $l3);
$t27 = __loadF64($l1 + 8);
$t28 = F784::run($t26, $t27);
$t29 = __loadF64($l1 + 16);
$t30 = F784::run($t28, $t29);
$t31 = __loadF64($l1 + 24);
$t32 = F784::run($t30, $t31);
$t33 = __loadF64($l1 + 32);
$t34 = F784::run($t32, $t33);
$t35 = __loadF64($l1 + 40);
$t36 = F784::run($t34, $t35);
$t37 = __loadF64($l1 + 48);
$t38 = F784::run($t36, $t37);
$t39 = __loadF64($l1 + 56);
$t40 = F784::run($t38, $t39);
$t41 = __loadF64($l1 + 64);
$t42 = F784::run($t40, $t41);
$t43 = __loadF64($l1 + 72);
$t44 = F784::run($t42, $t43);
$t45 = __loadF64($l1 + 80);
$t46 = F784::run($t44, $t45);
$t47 = __loadF64($l1 + 88);
$t48 = F784::run($t46, $t47);
$l5 = $t48;
$l6 = (((__shru64($l5, 32)) ^ $l5) & 0xFFFFFFFF);
F547::run($l2, $l0, $l6);
$l7 = ($l0 + 152) & 0xFFFFFFFF;
$l8 = ($l0 + 128) & 0xFFFFFFFF;
$l9 = ($l1 + 64) & 0xFFFFFFFF;
$l10 = ($l1 + 32) & 0xFFFFFFFF;
$t49 = __loadI32($l0 + 152);
$l11 = $t49;
$t50 = __loadI64($l0 + 160);
$l12 = $t50;
$t51 = __loadI32($l0 + 128);
$l13 = $t51;
$t52 = __loadI64($l0 + 136);
$l14 = $t52;
$t53 = __loadI64($l2);
$l5 = $t53;
$l15 = ((($l5 & 255) === 0)) ? 4294967295 : (((__shru64($l5, 32)) & 0xFFFFFFFF));
$l4 = $l15;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t54 = ($l4 === 4294967295);
if ($t54) { break 2; }
$l5 = $l4;
$t55 = !__ltu64($l5, $l14);
if ($t55) { break 4; }
do {
$l16 = ($l13 + (__mul32($l4, 96))) & 0xFFFFFFFF;
$t56 = F1704::run($l16, $l1);
$t57 = (($t56 & 1) === 0);
if ($t57) { break 1; }
$t58 = F1704::run(($l16 + 32) & 0xFFFFFFFF, $l10);
$t59 = (($t58 & 1) === 0);
if ($t59) { break 1; }
$t60 = F1704::run(($l16 + 64) & 0xFFFFFFFF, $l9);
$t61 = $t60 & 1;
if ($t61) { break 4; }
} while (false);
$t62 = !__ltu64($l5, $l12);
if ($t62) { break 5; }
$t63 = __loadI32((($l11 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = $t63;
continue 1;
}
} while (false);
$t64 = F68::run($l8, 96, 3566404515);
__copy($__bloodpdfEngineM, $t64, $l1, 96);
$t65 = F74::run($l7, 4, 3566404515);
__storeI32($t65, $l15);
$l4 = ($l14 & 0xFFFFFFFF);
F294::run($l0, $l6, $l4);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
$s0 = $l4;
return $s0;
} while (false);
F48::run(1783202257, 109);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1783202257, 120);
throw new \RuntimeException('wasm trap: unreachable');
}
}
