<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1438 {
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
$t0 = __loadI328U($l0 + 1336);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = __loadI328U((($l0 + 2853) & 0xFFFFFFFF));
$t3 = __loadF64($l0 + 1320);
$t4 = __loadF64($l8 + 8);
$t5 = __loadF64($l8 + 24);
$t6 = __loadF64($l9 + 8);
$t7 = __loadF64($l9 + 24);
$t8 = F151::run($t2, $t3, $t4, $t5, $t6, $t7);
$l5 = $t8;
break 2;
} while (false);
$l10 = (int)((($l4 & 255) === 1));
} while (false);
$l11 = 1;
do {
do {
$t9 = __loadI328U($l0 + 1360);
$t10 = ($t9 !== 1);
if ($t10) { break 1; }
$t11 = __loadI328U((($l0 + 2853) & 0xFFFFFFFF));
$t12 = __loadF64($l0 + 1344);
$t13 = __loadF64($l8);
$t14 = __loadF64($l8 + 16);
$t15 = __loadF64($l9);
$t16 = __loadF64($l9 + 16);
$t17 = F1056::run($t11, $t12, $t13, $t14, $t15, $t16);
$l7 = $t17;
break 2;
} while (false);
$l11 = (int)(($l6 !== 0));
} while (false);
$l12 = 0.0;
do {
$t18 = __loadI328U($l0 + 1384);
$t19 = ($t18 !== 1);
if ($t19) { break 1; }
$t20 = __loadI328U((($l0 + 2853) & 0xFFFFFFFF));
$t21 = __loadF64($l0 + 1368);
$t22 = __loadF64($l8 + 8);
$t23 = __loadF64($l8 + 24);
$t24 = __loadF64($l9 + 8);
$t25 = __loadF64($l9 + 24);
$t26 = F151::run($t20, $t21, $t22, $t23, $t24, $t25);
$l12 = $t26;
} while (false);
$l13 = 1000000000.0;
do {
$t27 = __loadI328U($l0 + 1408);
$t28 = ($t27 !== 1);
if ($t28) { break 1; }
$t29 = __loadI328U((($l0 + 2853) & 0xFFFFFFFF));
$t30 = __loadF64($l0 + 1392);
$t31 = __loadF64($l8 + 8);
$t32 = __loadF64($l8 + 24);
$t33 = __loadF64($l9 + 8);
$t34 = __loadF64($l9 + 24);
$t35 = F151::run($t29, $t30, $t31, $t32, $t33, $t34);
$t36 = F55::run($l12, $t35);
$l13 = $t36;
} while (false);
$l14 = 0.0;
do {
$t37 = __loadI328U($l0 + 1432);
$t38 = ($t37 !== 1);
if ($t38) { break 1; }
$t39 = __loadI328U((($l0 + 2853) & 0xFFFFFFFF));
$t40 = __loadF64($l0 + 1416);
$t41 = __loadF64($l8);
$t42 = __loadF64($l8 + 16);
$t43 = __loadF64($l9);
$t44 = __loadF64($l9 + 16);
$t45 = F1056::run($t39, $t40, $t41, $t42, $t43, $t44);
$l14 = $t45;
} while (false);
$l15 = 1000000000.0;
do {
$t46 = __loadI328U($l0 + 1456);
$t47 = ($t46 !== 1);
if ($t47) { break 1; }
$t48 = __loadI328U((($l0 + 2853) & 0xFFFFFFFF));
$t49 = __loadF64($l0 + 1440);
$t50 = __loadF64($l8);
$t51 = __loadF64($l8 + 16);
$t52 = __loadF64($l9);
$t53 = __loadF64($l9 + 16);
$t54 = F1056::run($t48, $t49, $t50, $t51, $t52, $t53);
$t55 = F55::run($l14, $t54);
$l15 = $t55;
} while (false);
do {
do {
$t56 = ($l10 === 0);
if ($t56) { break 1; }
$t57 = F620::run($l5, $l12, $l13);
$l5 = $t57;
break 2;
} while (false);
do {
$t58 = ($l11 === 0);
if ($t58) { break 1; }
$t59 = F620::run($l7, $l14, $l15);
$t60 = F620::run((($l3 > (0.001))) ? ($l3 * $t59) : $l1, $l12, $l13);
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
$t68 = F620::run($l1, $l12, $l13);
$l5 = $t68;
break 4;
} while (false);
$l14 = 0.001;
$l5 = 0.001;
do {
$t69 = ($l1 < (0.001));
if ($t69) { break 1; }
$l5 = 0.001;
$l6 = \unpack('q', \pack('e', $l1))[1];
$t70 = __ltu64(9218868437227405312, ($l6 & 9223372036854775807));
if ($t70) { break 1; }
$l5 = (($l1 > (0.001))) ? $l1 : (\unpack('e', \pack('q', ($l6 & 4562254508917369340)))[1]);
} while (false);
$l1 = __fdiv($l13, $l5);
do {
$t71 = ($l2 < (0.001));
if ($t71) { break 1; }
$l6 = \unpack('q', \pack('e', $l2))[1];
$t72 = __ltu64(9218868437227405312, ($l6 & 9223372036854775807));
if ($t72) { break 1; }
$l14 = (($l2 > (0.001))) ? $l2 : (\unpack('e', \pack('q', ($l6 & 4562254508917369340)))[1]);
} while (false);
$l5 = $l13;
$t73 = ($l1 <= (__fdiv($l15, $l14)));
if ($t73) { break 3; }
$t74 = F55::run($l12, $l3 * $l15);
$l5 = $t74;
break 3;
} while (false);
$l15 = 0.001;
$l5 = 0.001;
do {
$t75 = ($l1 < (0.001));
if ($t75) { break 1; }
$l5 = 0.001;
$l6 = \unpack('q', \pack('e', $l1))[1];
$t76 = __ltu64(9218868437227405312, ($l6 & 9223372036854775807));
if ($t76) { break 1; }
$l5 = (($l1 > (0.001))) ? $l1 : (\unpack('e', \pack('q', ($l6 & 4562254508917369340)))[1]);
} while (false);
$l1 = __fdiv($l12, $l5);
do {
$t77 = ($l2 < (0.001));
if ($t77) { break 1; }
$l6 = \unpack('q', \pack('e', $l2))[1];
$t78 = __ltu64(9218868437227405312, ($l6 & 9223372036854775807));
if ($t78) { break 1; }
$l15 = (($l2 > (0.001))) ? $l2 : (\unpack('e', \pack('q', ($l6 & 4562254508917369340)))[1]);
} while (false);
$l5 = $l12;
$t79 = (((int)(($l1 <= (__fdiv($l14, $l15))))) === 0);
if ($t79) { break 2; }
$t80 = F54::run($l13, $l3 * $l14);
$l5 = $t80;
break 2;
} while (false);
$l8 = (int)(($l2 > $l15));
$l5 = ($l0) ? (($l9) ? (($l8) ? $l12 : $l13) : $l13) : $l12;
$t81 = $l9;
if ($t81) { break 1; }
$t82 = $l0;
if ($t82) { break 1; }
do {
$t83 = ($l8 === 0);
if ($t83) { break 1; }
$t84 = F55::run($l12, $l3 * $l15);
$l5 = $t84;
break 2;
} while (false);
$l5 = $l1;
$t85 = (((int)(($l2 < $l14))) === 0);
if ($t85) { break 1; }
$t86 = F54::run($l13, $l3 * $l14);
$l5 = $t86;
} while (false);
return (($l5 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l5))[1]) & 9223372036854775807))) ? (0.0) : $l5) : (0.0);
}
}
