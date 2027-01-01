<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F165 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = 0;
do {
$t0 = __loadI32($l0 + 324);
$l3 = $t0;
$t1 = __loadI32($l1 + 324);
$t2 = ($l3 !== $t1);
if ($t2) { break 1; }
$t3 = __loadI32($l0 + 312);
$t4 = __loadI32($l1 + 312);
$t5 = ($t3 !== $t4);
if ($t5) { break 1; }
do {
$t6 = ($l3 < 14);
if ($t6) { break 1; }
$t7 = __loadI32($l0 + 316);
$t8 = __loadI32($l1 + 316);
$t9 = ($t7 !== $t8);
if ($t9) { break 2; }
} while (false);
$t10 = __loadI32($l0 + 320);
$t11 = __loadI32($l1 + 320);
$t12 = ($t10 !== $t11);
if ($t12) { break 1; }
$t13 = __loadI32($l0 + 328);
$t14 = __loadI32($l1 + 328);
$t15 = ($t13 !== $t14);
if ($t15) { break 1; }
$t16 = __loadI32($l0 + 332);
$t17 = __loadI32($l1 + 332);
$t18 = ($t16 !== $t17);
if ($t18) { break 1; }
$t19 = __loadI32($l0 + 336);
$t20 = __loadI32($l1 + 336);
$t21 = ($t19 !== $t20);
if ($t21) { break 1; }
$t22 = __loadI328U($l0 + 344);
$t23 = __loadI328U($l1 + 344);
$t24 = ($t22 !== $t23);
if ($t24) { break 1; }
$t25 = __loadF64($l0 + 232);
$t26 = __loadF64($l1 + 232);
$t27 = ($t25 != $t26);
if ($t27) { break 1; }
$t28 = __loadF64($l0 + 296);
$t29 = __loadF64($l1 + 296);
$t30 = ($t28 != $t29);
if ($t30) { break 1; }
$t31 = __loadF64($l0 + 304);
$t32 = __loadF64($l1 + 304);
$t33 = ($t31 != $t32);
if ($t33) { break 1; }
$t34 = __loadI3216U($l0 + 120);
$t35 = __loadI3216U($l1 + 120);
$t36 = ($t34 !== $t35);
if ($t36) { break 1; }
$t37 = __loadI328U($l0 + 128);
$t38 = __loadI328U($l1 + 128);
$t39 = ($t37 !== $t38);
if ($t39) { break 1; }
$t40 = __loadF64($l0 + 96);
$t41 = __loadF64($l1 + 96);
$t42 = ($t40 != $t41);
if ($t42) { break 1; }
$t43 = F104::run(($l0 + 124) & 0xFFFFFFFF, ($l1 + 124) & 0xFFFFFFFF);
$t44 = (($t43 & 1) === 0);
if ($t44) { break 1; }
$t45 = __loadI328U($l0 + 129);
$t46 = __loadI328U($l1 + 129);
$t47 = ($t45 !== $t46);
if ($t47) { break 1; }
$t48 = __loadI328U($l0 + 130);
$t49 = __loadI328U($l1 + 130);
$t50 = ($t48 !== $t49);
if ($t50) { break 1; }
$t51 = __loadF64($l0 + 104);
$t52 = __loadF64($l1 + 104);
$t53 = ($t51 != $t52);
if ($t53) { break 1; }
$t54 = __loadF64($l0 + 112);
$t55 = __loadF64($l1 + 112);
$t56 = ($t54 != $t55);
if ($t56) { break 1; }
$t57 = __loadI328U($l0 + 134);
$t58 = __loadI328U($l1 + 134);
$t59 = ($t57 !== $t58);
if ($t59) { break 1; }
$t60 = __loadI3216U($l0 + 122);
$t61 = __loadI3216U($l1 + 122);
$t62 = ($t60 !== $t61);
if ($t62) { break 1; }
$t63 = __loadI328U($l0 + 132);
$t64 = __loadI328U($l1 + 132);
$t65 = ($t63 !== $t64);
if ($t65) { break 1; }
$t66 = F166::run(($l0 + 72) & 0xFFFFFFFF, ($l1 + 72) & 0xFFFFFFFF);
$t67 = (($t66 & 1) === 0);
if ($t67) { break 1; }
$t68 = __loadI64($l0 + 160);
$l4 = $t68;
$t69 = __loadI64($l0 + 152);
$l3 = (int)(($l4 < -6917529027641081856));
$l5 = ($l3) ? ((__shru64($l4, 56)) & 31) : $t69;
$t70 = __loadI64($l1 + 160);
$l4 = $t70;
$t71 = __loadI64($l1 + 152);
$l6 = (int)(($l4 < -6917529027641081856));
$t72 = ($l5 !== (($l6) ? ((__shru64($l4, 56)) & 31) : $t71));
if ($t72) { break 1; }
do {
$t73 = ($l5 === 0);
if ($t73) { break 1; }
$t74 = __loadI32($l0 + 144);
$t75 = __loadI32($l1 + 144);
$t76 = F21::run(($l3) ? (($l0 + 144) & 0xFFFFFFFF) : $t74, ($l6) ? (($l1 + 144) & 0xFFFFFFFF) : $t75, ($l5 & 0xFFFFFFFF));
$t77 = $t76;
if ($t77) { break 2; }
} while (false);
$l2 = 1;
} while (false);
return $l2;
}
}
