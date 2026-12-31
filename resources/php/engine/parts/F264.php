<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F264 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = 0;
do {
$t0 = __loadI32($l0 + 280);
$t1 = __loadI32($l1 + 280);
$t2 = ($t0 !== $t1);
if ($t2) { break 1; }
$t3 = __loadI32($l0 + 272);
$t4 = __loadI32($l1 + 272);
$t5 = ($t3 !== $t4);
if ($t5) { break 1; }
$t6 = __loadI32($l0 + 276);
$t7 = __loadI32($l1 + 276);
$t8 = ($t6 !== $t7);
if ($t8) { break 1; }
$t9 = __loadI32($l0 + 284);
$t10 = __loadI32($l1 + 284);
$t11 = ($t9 !== $t10);
if ($t11) { break 1; }
$t12 = __loadI32($l0 + 288);
$t13 = __loadI32($l1 + 288);
$t14 = ($t12 !== $t13);
if ($t14) { break 1; }
$t15 = __loadI32($l0 + 292);
$t16 = __loadI32($l1 + 292);
$t17 = ($t15 !== $t16);
if ($t17) { break 1; }
$t18 = __loadI328U($l0 + 300);
$t19 = __loadI328U($l1 + 300);
$t20 = ($t18 !== $t19);
if ($t20) { break 1; }
$t21 = __loadF64($l0 + 192);
$t22 = __loadF64($l1 + 192);
$t23 = ($t21 != $t22);
if ($t23) { break 1; }
$t24 = __loadF64($l0 + 256);
$t25 = __loadF64($l1 + 256);
$t26 = ($t24 != $t25);
if ($t26) { break 1; }
$t27 = __loadF64($l0 + 264);
$t28 = __loadF64($l1 + 264);
$t29 = ($t27 != $t28);
if ($t29) { break 1; }
$t30 = __loadI3216U($l0 + 48);
$t31 = __loadI3216U($l1 + 48);
$t32 = ($t30 !== $t31);
if ($t32) { break 1; }
$t33 = __loadI328U($l0 + 56);
$t34 = __loadI328U($l1 + 56);
$t35 = ($t33 !== $t34);
if ($t35) { break 1; }
$t36 = __loadF64($l0 + 24);
$t37 = __loadF64($l1 + 24);
$t38 = ($t36 != $t37);
if ($t38) { break 1; }
$t39 = F277::run(($l0 + 52) & 0xFFFFFFFF, ($l1 + 52) & 0xFFFFFFFF);
$t40 = (($t39 & 1) === 0);
if ($t40) { break 1; }
$t41 = __loadI328U($l0 + 57);
$t42 = __loadI328U($l1 + 57);
$t43 = ($t41 !== $t42);
if ($t43) { break 1; }
$t44 = __loadF64($l0 + 32);
$t45 = __loadF64($l1 + 32);
$t46 = ($t44 != $t45);
if ($t46) { break 1; }
$t47 = __loadF64($l0 + 40);
$t48 = __loadF64($l1 + 40);
$t49 = ($t47 != $t48);
if ($t49) { break 1; }
$t50 = __loadI328U($l0 + 63);
$t51 = __loadI328U($l1 + 63);
$t52 = ($t50 !== $t51);
if ($t52) { break 1; }
$t53 = __loadI3216U($l0 + 50);
$t54 = __loadI3216U($l1 + 50);
$t55 = ($t53 !== $t54);
if ($t55) { break 1; }
$t56 = __loadI328U($l0 + 59);
$t57 = __loadI328U($l1 + 59);
$t58 = ($t56 !== $t57);
if ($t58) { break 1; }
$t59 = F278::run($l0, $l1);
$t60 = (($t59 & 1) === 0);
if ($t60) { break 1; }
$t61 = __loadI64($l0 + 144);
$l3 = $t61;
$t62 = __loadI64($l0 + 136);
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? ((__shru64($l3, 56)) & 31) : $t62;
$t63 = __loadI64($l1 + 144);
$l3 = $t63;
$t64 = __loadI64($l1 + 136);
$l6 = (int)(($l3 < -6917529027641081856));
$t65 = ($l5 !== (($l6) ? ((__shru64($l3, 56)) & 31) : $t64));
if ($t65) { break 1; }
do {
$t66 = ($l5 === 0);
if ($t66) { break 1; }
$t67 = __loadI32($l0 + 128);
$t68 = __loadI32($l1 + 128);
$t69 = F20::run(($l4) ? (($l0 + 128) & 0xFFFFFFFF) : $t67, ($l6) ? (($l1 + 128) & 0xFFFFFFFF) : $t68, ($l5 & 0xFFFFFFFF));
$t70 = $t69;
if ($t70) { break 2; }
} while (false);
$l2 = 1;
} while (false);
return $l2;
}
}
