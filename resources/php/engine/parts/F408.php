<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F408 {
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
$l1 = ($t6 + (__mul32($l5, 3128))) & 0xFFFFFFFF;
$t7 = __loadI32($l2 + 128);
$l2 = $t7;
do {
do {
$t8 = __loadI328U($l0 + 102);
$t9 = ($t8 !== 6);
if ($t9) { break 1; }
$l7 = 0;
$t10 = __loadI328U($l1 + 3079);
$t11 = $t10;
if ($t11) { break 2; }
} while (false);
$l7 = 1;
$l2 = ($l2 + (__mul32($l6, 96))) & 0xFFFFFFFF;
$t12 = __loadF64((($l2 + 64) & 0xFFFFFFFF));
$t13 = ($t12 > (0.0));
if ($t13) { break 1; }
$t14 = __loadF64((($l2 + 72) & 0xFFFFFFFF));
$t15 = ($t14 > (0.0));
if ($t15) { break 1; }
$t16 = __loadF64((($l2 + 80) & 0xFFFFFFFF));
$t17 = ($t16 > (0.0));
if ($t17) { break 1; }
$t18 = __loadF64((($l2 + 88) & 0xFFFFFFFF));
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
$l0 = ($l3 + (__mul32($l0, 696))) & 0xFFFFFFFF;
$t23 = __loadI64((($l0 + 200) & 0xFFFFFFFF));
$t24 = ($t23 !== 0);
if ($t24) { break 1; }
$t25 = __loadI64((($l0 + 464) & 0xFFFFFFFF));
$t26 = ($t25 !== 0);
if ($t26) { break 1; }
$t27 = __loadI64((($l0 + 488) & 0xFFFFFFFF));
$t28 = ($t27 !== 0);
if ($t28) { break 1; }
$t29 = __loadI328U($l0);
$t30 = $t29;
if ($t30) { break 1; }
$t31 = __loadI64((($l0 + 512) & 0xFFFFFFFF));
$l2 = (int)(($t31 === 0));
} while (false);
do {
$t32 = __loadI328U((($l1 + 3027) & 0xFFFFFFFF));
$t33 = $t32;
if ($t33) { break 1; }
$t34 = __loadI328U($l1 + 600);
$t35 = $t34;
if ($t35) { break 1; }
$t36 = __loadI328U($l1 + 176);
$t37 = $t36;
if ($t37) { break 1; }
$t38 = __loadI328U($l1 + 1016);
$t39 = $t38;
if ($t39) { break 1; }
$l5 = 1;
$t40 = __loadI64((($l1 + 2536) & 0xFFFFFFFF));
$t41 = ($l2 ^ 1) | ((int)(($t40 !== 0)));
if ($t41) { break 1; }
$t42 = __loadI64((($l1 + 1792) & 0xFFFFFFFF));
$t43 = ($t42 !== 0);
if ($t43) { break 1; }
$t44 = F1976::run($l1);
$t45 = ($l7 | $t44) & 1;
if ($t45) { break 4; }
do {
$t46 = __loadF64($l1 + 2760);
$t47 = (((int)(($t46 > (0.0)))) === 0);
if ($t47) { break 1; }
$l5 = 1;
$t48 = __loadI328U($l1 + 2772);
$t49 = ($t48 > 1);
if ($t49) { break 2; }
} while (false);
$t50 = __loadI328U($l1);
$t51 = $t50;
if ($t51) { break 4; }
$t52 = __loadI328U($l1 + 3038);
$t53 = $t52;
if ($t53) { break 4; }
$t54 = __loadI328U($l1 + 3039);
$t55 = $t54;
if ($t55) { break 4; }
$t56 = __loadI328U($l1 + 3040);
$t57 = $t56;
if ($t57) { break 4; }
$l5 = 1;
$t58 = __loadF64($l1 + 2792);
$t59 = ($t58 < (1.0));
if ($t59) { break 1; }
$l5 = 1;
$t60 = F170::run($l1);
$t61 = $t60 & 1;
if ($t61) { break 1; }
$t62 = __loadI64((($l1 + 1936) & 0xFFFFFFFF));
$t63 = ($t62 !== 0);
if ($t63) { break 1; }
$l5 = 1;
$t64 = F548::run($l1);
$t65 = $t64 & 1;
if ($t65) { break 1; }
$t66 = __loadI328U($l1 + 3044);
$t67 = $t66;
if ($t67) { break 1; }
$t68 = __loadI328U($l1 + 3111);
$l5 = $t68;
} while (false);
$s0 = $l5;
return $s0;
} while (false);
F48::run(1444883, 5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1444883, 10);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return 1;
}
}
