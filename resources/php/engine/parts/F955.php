<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F955 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
do {
$t0 = __loadI328U($l1 + 336);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadF64($l5);
$t3 = __loadF64($l5 + 16);
$t4 = __loadF64($l6);
$t5 = __loadF64($l6 + 16);
F1467::run(($l7 + 32) & 0xFFFFFFFF, $l1, $l2, $l4, (($t2 + $t3) + $t4) + $t5);
$t6 = __loadI64($l7 + 40);
$l8 = $t6;
$t7 = __loadI64($l7 + 32);
$l9 = $t7;
break 2;
} while (false);
F197::run(($l7 + 16) & 0xFFFFFFFF, ($l1 + 1344) & 0xFFFFFFFF, $l4);
$t8 = __loadI64($l7 + 24);
$l8 = $t8;
$t9 = __loadI64($l7 + 16);
$l9 = $t9;
} while (false);
do {
do {
$t10 = (($l0 & 1) === 0);
if ($t10) { break 1; }
do {
$t11 = ($l9 !== 1);
if ($t11) { break 1; }
$t12 = __loadI328U((($l1 + 2853) & 0xFFFFFFFF));
$t13 = __loadF64($l5);
$t14 = __loadF64($l5 + 16);
$t15 = __loadF64($l6);
$t16 = __loadF64($l6 + 16);
$t17 = F1056::run($t12, \unpack('e', \pack('q', $l8))[1], $t13, $t14, $t15, $t16);
$t18 = F55::run($l2, $t17);
$l2 = $t18;
} while (false);
F197::run($l7, ($l1 + 1416) & 0xFFFFFFFF, $l4);
do {
$t19 = __loadI64($l7);
$t20 = ($t19 !== 1);
if ($t20) { break 1; }
$t21 = __loadI328U((($l1 + 2853) & 0xFFFFFFFF));
$t22 = __loadI64($l7 + 8);
$t23 = __loadF64($l5);
$t24 = __loadF64($l5 + 16);
$t25 = __loadF64($l6);
$t26 = __loadF64($l6 + 16);
$t27 = F1056::run($t21, \unpack('e', \pack('q', $t22))[1], $t23, $t24, $t25, $t26);
$t28 = F55::run($l2, $t27);
$l2 = $t28;
} while (false);
$l4 = 0.0;
$t29 = ($l2 < (0.0));
if ($t29) { break 2; }
$t30 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l2))[1]) & 9223372036854775807));
if ($t30) { break 2; }
$l4 = (($l2 > (0.0))) ? $l2 : (0.0);
break 2;
} while (false);
do {
$t31 = ($l9 !== 1);
if ($t31) { break 1; }
$t32 = __loadI328U((($l1 + 2853) & 0xFFFFFFFF));
$t33 = __loadF64($l5);
$l2 = $t33;
$t34 = __loadF64($l5 + 16);
$l3 = $t34;
$t35 = __loadF64($l6);
$l10 = $t35;
$t36 = __loadF64($l6 + 16);
$l11 = $t36;
$t37 = F1056::run($t32, \unpack('e', \pack('q', $l8))[1], $l2, $l3, $l10, $l11);
$t38 = F1103::run($l1, $t37, $l4, $l2, $l3, $l10, $l11);
$l4 = $t38;
break 2;
} while (false);
do {
do {
$t39 = (((int)(($l3 > (0.0)))) === 0);
if ($t39) { break 1; }
$t40 = __loadF64($l1 + 2752);
$t41 = ($t40 > (0.001));
if ($t41) { break 2; }
} while (false);
$t42 = __loadF64($l5);
$t43 = __loadF64($l5 + 16);
$t44 = __loadF64($l6);
$t45 = __loadF64($l6 + 16);
$t46 = F1103::run($l1, $l2, $l4, $t42, $t43, $t44, $t45);
$l4 = $t46;
break 2;
} while (false);
$t47 = F1102::run($l1, $l3, $l5, $l6);
$l3 = $t47;
do {
$t48 = __loadI328U((($l1 + 1432) & 0xFFFFFFFF));
$t49 = $t48;
if ($t49) { break 1; }
$t50 = __loadI328U($l1 + 2854);
$t51 = $t50;
if ($t51) { break 1; }
$t52 = F55::run($l3, $l2);
$l3 = $t52;
} while (false);
$t53 = __loadF64($l5);
$t54 = __loadF64($l5 + 16);
$t55 = __loadF64($l6);
$t56 = __loadF64($l6 + 16);
$t57 = F1103::run($l1, $l3, $l4, $t53, $t54, $t55, $t56);
$l4 = $t57;
} while (false);
$__bloodpdfEngineG0 = ($l7 + 48) & 0xFFFFFFFF;
return $l4;
}
}
