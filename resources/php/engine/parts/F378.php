<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F378 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0;
$l7 = 0;
do {
do {
do {
$t0 = __loadI64($l1 + 264);
$t1 = __loadI32($l0 + 84);
$l5 = $t1;
$t2 = !__ltu64($l5, $t0);
if ($t2) { break 1; }
$t3 = __loadI64($l2 + 136);
$t4 = __loadI32($l0 + 88);
$l6 = $t4;
$t5 = !__ltu64($l6, $t3);
if ($t5) { break 2; }
$t6 = __loadI32($l1 + 256);
$l1 = ($t6 + (__mul32($l5, 2936))) & 0xFFFFFFFF;
$t7 = __loadI32($l2 + 128);
$l2 = $t7;
do {
do {
$t8 = __loadI328U($l0 + 102);
$t9 = ($t8 !== 6);
if ($t9) { break 1; }
$l7 = 0;
$t10 = __loadI328U($l1 + 2893);
$t11 = $t10;
if ($t11) { break 2; }
} while (false);
$l7 = 1;
$l2 = ($l2 + (__mul32($l6, 96))) & 0xFFFFFFFF;
$t12 = __loadF64($l2 + 64);
$t13 = ($t12 > (0.0));
if ($t13) { break 1; }
$t14 = __loadF64($l2 + 72);
$t15 = ($t14 > (0.0));
if ($t15) { break 1; }
$t16 = __loadF64($l2 + 80);
$t17 = ($t16 > (0.0));
if ($t17) { break 1; }
$t18 = __loadF64($l2 + 88);
$t19 = ($t18 > (0.0));
if ($t19) { break 1; }
$l7 = 0;
} while (false);
$l5 = 1;
$l2 = 1;
do {
$t20 = __loadI32($l0 + 92);
$l0 = $t20;
$t21 = ($l0 === 4294967295);
if ($t21) { break 1; }
$l2 = 1;
$t22 = !__ltu64($l0, $l4);
if ($t22) { break 1; }
$l2 = 0;
$l0 = ($l3 + (__mul32($l0, 672))) & 0xFFFFFFFF;
$t23 = __loadI64((($l0 + 200) & 0xFFFFFFFF));
$t24 = ($t23 !== 0);
if ($t24) { break 1; }
$t25 = __loadI64((($l0 + 464) & 0xFFFFFFFF));
$t26 = ($t25 !== 0);
if ($t26) { break 1; }
$t27 = __loadI64((($l0 + 488) & 0xFFFFFFFF));
$l2 = (int)(($t27 === 0));
} while (false);
do {
$t28 = __loadI328U((($l1 + 2843) & 0xFFFFFFFF));
$t29 = $t28;
if ($t29) { break 1; }
$t30 = __loadI328U($l1 + 424);
$t31 = $t30;
if ($t31) { break 1; }
$t32 = __loadI328U($l1 + 176);
$t33 = $t32;
if ($t33) { break 1; }
$t34 = __loadI328U($l1 + 888);
$t35 = $t34;
if ($t35) { break 1; }
$l5 = 1;
$t36 = __loadI64((($l1 + 2432) & 0xFFFFFFFF));
$t37 = ($l2 ^ 1) | ((int)(($t36 !== 0)));
if ($t37) { break 1; }
$t38 = __loadI64((($l1 + 1664) & 0xFFFFFFFF));
$t39 = ($t38 !== 0);
if ($t39) { break 1; }
$t40 = F1851::run($l1);
$t41 = ($l7 | $t40) & 1;
if ($t41) { break 4; }
do {
$t42 = __loadF64($l1 + 2584);
$t43 = (((int)(($t42 > (0.0)))) === 0);
if ($t43) { break 1; }
$l5 = 1;
$t44 = __loadI328U($l1 + 2596);
$t45 = ($t44 > 1);
if ($t45) { break 2; }
} while (false);
$t46 = __loadI328U($l1);
$t47 = $t46;
if ($t47) { break 4; }
$t48 = __loadI328U($l1 + 2854);
$t49 = $t48;
if ($t49) { break 4; }
$t50 = __loadI328U($l1 + 2855);
$t51 = $t50;
if ($t51) { break 4; }
$t52 = __loadI328U($l1 + 2856);
$t53 = $t52;
if ($t53) { break 4; }
$l5 = 1;
$t54 = __loadF64($l1 + 2616);
$t55 = ($t54 < (1.0));
if ($t55) { break 1; }
$l5 = 1;
$t56 = F279::run($l1);
$t57 = $t56 & 1;
if ($t57) { break 1; }
$t58 = __loadI64((($l1 + 1832) & 0xFFFFFFFF));
$t59 = ($t58 !== 0);
if ($t59) { break 1; }
$l5 = 1;
$t60 = F756::run($l1);
$t61 = $t60 & 1;
if ($t61) { break 1; }
$t62 = __loadI328U($l1 + 2860);
$t63 = $t62;
if ($t63) { break 1; }
$t64 = __loadI328U($l1 + 2924);
$l5 = $t64;
} while (false);
$s0 = $l5;
return $s0;
} while (false);
F41::run(1444883, 5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1444883, 10);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return 1;
}
}
