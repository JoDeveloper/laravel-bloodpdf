<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1695 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l10 = 1;
do {
do {
$t0 = __loadI328U($l0 + 1464);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = __loadI328U((($l0 + 3037) & 0xFFFFFFFF));
$t3 = __loadF64($l0 + 1448);
$t4 = __loadF64($l8 + 8);
$t5 = __loadF64($l8 + 24);
$t6 = __loadF64($l9 + 8);
$t7 = __loadF64($l9 + 24);
$t8 = F512::run($t2, $t3, $t4, $t5, $t6, $t7);
$l5 = $t8;
break 2;
} while (false);
$l10 = (int)((($l4 & 255) === 1));
} while (false);
$l11 = 1;
do {
do {
$t9 = __loadI328U($l0 + 1488);
$t10 = ($t9 !== 1);
if ($t10) { break 1; }
$t11 = __loadI328U((($l0 + 3037) & 0xFFFFFFFF));
$t12 = __loadF64($l0 + 1472);
$t13 = __loadF64($l8);
$t14 = __loadF64($l8 + 16);
$t15 = __loadF64($l9);
$t16 = __loadF64($l9 + 16);
$t17 = F1117::run($t11, $t12, $t13, $t14, $t15, $t16);
$l7 = $t17;
break 2;
} while (false);
$l11 = (int)(($l6 !== 0));
} while (false);
$l12 = 0.0;
do {
$t18 = __loadI328U($l0 + 1512);
$t19 = ($t18 !== 1);
if ($t19) { break 1; }
$t20 = __loadI328U((($l0 + 3037) & 0xFFFFFFFF));
$t21 = __loadF64($l0 + 1496);
$t22 = __loadF64($l8 + 8);
$t23 = __loadF64($l8 + 24);
$t24 = __loadF64($l9 + 8);
$t25 = __loadF64($l9 + 24);
$t26 = F512::run($t20, $t21, $t22, $t23, $t24, $t25);
$l12 = $t26;
} while (false);
$l13 = 1000000000.0;
do {
$t27 = __loadI328U($l0 + 1536);
$t28 = ($t27 !== 1);
if ($t28) { break 1; }
$t29 = __loadI328U((($l0 + 3037) & 0xFFFFFFFF));
$t30 = __loadF64($l0 + 1520);
$t31 = __loadF64($l8 + 8);
$t32 = __loadF64($l8 + 24);
$t33 = __loadF64($l9 + 8);
$t34 = __loadF64($l9 + 24);
$t35 = F512::run($t29, $t30, $t31, $t32, $t33, $t34);
$t36 = F152::run($l12, $t35);
$l13 = $t36;
} while (false);
$l14 = 0.0;
do {
$t37 = __loadI328U($l0 + 1560);
$t38 = ($t37 !== 1);
if ($t38) { break 1; }
$t39 = __loadI328U((($l0 + 3037) & 0xFFFFFFFF));
$t40 = __loadF64($l0 + 1544);
$t41 = __loadF64($l8);
$t42 = __loadF64($l8 + 16);
$t43 = __loadF64($l9);
$t44 = __loadF64($l9 + 16);
$t45 = F1117::run($t39, $t40, $t41, $t42, $t43, $t44);
$l14 = $t45;
} while (false);
$l15 = 1000000000.0;
do {
$t46 = __loadI328U($l0 + 1584);
$t47 = ($t46 !== 1);
if ($t47) { break 1; }
$t48 = __loadI328U((($l0 + 3037) & 0xFFFFFFFF));
$t49 = __loadF64($l0 + 1568);
$t50 = __loadF64($l8);
$t51 = __loadF64($l8 + 16);
$t52 = __loadF64($l9);
$t53 = __loadF64($l9 + 16);
$t54 = F1117::run($t48, $t49, $t50, $t51, $t52, $t53);
$t55 = F152::run($l14, $t54);
$l15 = $t55;
} while (false);
do {
do {
$t56 = ($l10 === 0);
if ($t56) { break 1; }
$t57 = F375::run($l5, $l12, $l13);
$l5 = $t57;
break 2;
} while (false);
do {
$t58 = ($l11 === 0);
if ($t58) { break 1; }
$t59 = F375::run($l7, $l14, $l15);
$t60 = F375::run((($l3 > (0.001))) ? ($l3 * $t59) : $l1, $l12, $l13);
$l5 = $t60;
break 2;
} while (false);
do {
do {
do {
do {
$t61 = (((int)(($l3 > (0.001)))) === 0);
if ($t61) { break 1; }
do {
$l0 = (int)(($l1 > $l13));
$t62 = ($l0 === 0);
if ($t62) { break 1; }
$t63 = ($l2 > $l15);
if ($t63) { break 3; }
} while (false);
do {
$l9 = (int)(($l1 < $l12));
$t64 = ($l9 === 0);
if ($t64) { break 1; }
$t65 = ($l2 < $l14);
if ($t65) { break 4; }
} while (false);
$t66 = ($l0 === 0);
if ($t66) { break 4; }
$t67 = (((int)(($l2 < $l14))) === 0);
if ($t67) { break 4; }
$l5 = $l13;
break 5;
} while (false);
$t68 = F375::run($l1, $l12, $l13);
$l5 = $t68;
break 4;
} while (false);
$l5 = $l13;
$t69 = F152::run(0.001, $l1);
$t70 = F152::run(0.001, $l2);
$t71 = ((__fdiv($l13, $t69)) <= (__fdiv($l15, $t70)));
if ($t71) { break 3; }
$t72 = F152::run($l12, $l3 * $l15);
$l5 = $t72;
break 3;
} while (false);
$l5 = $l12;
$t73 = F152::run(0.001, $l1);
$t74 = F152::run(0.001, $l2);
$t75 = (((int)(((__fdiv($l12, $t73)) <= (__fdiv($l14, $t74))))) === 0);
if ($t75) { break 2; }
$t76 = F157::run($l13, $l3 * $l14);
$l5 = $t76;
break 2;
} while (false);
$l5 = ($l0) ? $l13 : $l12;
$l8 = (int)(($l2 > $l15));
$l5 = ($l9) ? (($l8) ? $l12 : $l5) : $l5;
$t77 = $l9;
if ($t77) { break 1; }
$t78 = $l0;
if ($t78) { break 1; }
do {
$t79 = ($l8 === 0);
if ($t79) { break 1; }
$t80 = F152::run($l12, $l3 * $l15);
$l5 = $t80;
break 2;
} while (false);
$l5 = $l1;
$t81 = (((int)(($l2 < $l14))) === 0);
if ($t81) { break 1; }
$t82 = F157::run($l13, $l3 * $l14);
$l5 = $t82;
} while (false);
$t83 = F152::run(0.0, $l5);
return $t83;
}
}
