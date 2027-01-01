<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F901 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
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
F1480::run(($l7 + 48) & 0xFFFFFFFF, $l1, $l2, $l4, (($t2 + $t3) + $t4) + $t5);
$t6 = __loadI64($l7 + 56);
$l8 = $t6;
$t7 = __loadI64($l7 + 48);
$l9 = $t7;
break 2;
} while (false);
F511::run(($l7 + 32) & 0xFFFFFFFF, ($l1 + 1472) & 0xFFFFFFFF, $l4);
$t8 = __loadI64($l7 + 40);
$l8 = $t8;
$t9 = __loadI64($l7 + 32);
$l9 = $t9;
} while (false);
do {
do {
$t10 = (($l0 & 1) === 0);
if ($t10) { break 1; }
do {
$t11 = ($l9 !== 1);
if ($t11) { break 1; }
$t12 = __loadI328U((($l1 + 3037) & 0xFFFFFFFF));
$t13 = __loadF64($l5);
$t14 = __loadF64($l5 + 16);
$t15 = __loadF64($l6);
$t16 = __loadF64($l6 + 16);
$t17 = F1141::run($t12, \unpack('e', \pack('q', $l8))[1], $t13, $t14, $t15, $t16);
$t18 = F152::run($l2, $t17);
$l2 = $t18;
} while (false);
F511::run($l7, ($l1 + 1544) & 0xFFFFFFFF, $l4);
do {
$t19 = __loadI64($l7);
$t20 = ($t19 !== 1);
if ($t20) { break 1; }
$t21 = __loadI328U((($l1 + 3037) & 0xFFFFFFFF));
$t22 = __loadI64($l7 + 8);
$t23 = __loadF64($l5);
$t24 = __loadF64($l5 + 16);
$t25 = __loadF64($l6);
$t26 = __loadF64($l6 + 16);
$t27 = F1141::run($t21, \unpack('e', \pack('q', $t22))[1], $t23, $t24, $t25, $t26);
$t28 = F152::run($l2, $t27);
$l2 = $t28;
} while (false);
$t29 = F152::run(0.0, $l2);
$l2 = $t29;
break 2;
} while (false);
do {
$t30 = ($l9 !== 1);
if ($t30) { break 1; }
$t31 = __loadI328U((($l1 + 3037) & 0xFFFFFFFF));
$t32 = __loadF64($l5);
$l2 = $t32;
$t33 = __loadF64($l5 + 16);
$l3 = $t33;
$t34 = __loadF64($l6);
$l10 = $t34;
$t35 = __loadF64($l6 + 16);
$l11 = $t35;
$t36 = F1141::run($t31, \unpack('e', \pack('q', $l8))[1], $l2, $l3, $l10, $l11);
$t37 = F1066::run($l1, $t36, $l4, $l2, $l3, $l10, $l11);
$l2 = $t37;
break 2;
} while (false);
$t38 = __loadF64($l5 + 8);
$t39 = __loadF64($l5 + 24);
$t40 = __loadF64($l6 + 8);
$t41 = __loadF64($l6 + 24);
F1441::run(($l7 + 16) & 0xFFFFFFFF, $l1, $l3, $t38, $t39, $t40, $t41);
do {
$t42 = __loadI64($l7 + 16);
$t43 = ($t42 === 0);
if ($t43) { break 1; }
$t44 = F1502::run($l1, $l3, $l5, $l6);
$l3 = $t44;
do {
$t45 = __loadI328U((($l1 + 1560) & 0xFFFFFFFF));
$t46 = $t45;
if ($t46) { break 1; }
$t47 = F867::run($l1);
$t48 = $t47 & 1;
if ($t48) { break 1; }
$t49 = F152::run($l3, $l2);
$l3 = $t49;
} while (false);
$t50 = __loadF64($l5);
$t51 = __loadF64($l5 + 16);
$t52 = __loadF64($l6);
$t53 = __loadF64($l6 + 16);
$t54 = F1066::run($l1, $l3, $l4, $t50, $t51, $t52, $t53);
$l2 = $t54;
break 2;
} while (false);
$t55 = __loadF64($l5);
$t56 = __loadF64($l5 + 16);
$t57 = __loadF64($l6);
$t58 = __loadF64($l6 + 16);
$t59 = F1066::run($l1, $l2, $l4, $t55, $t56, $t57, $t58);
$l2 = $t59;
} while (false);
$__bloodpdfEngineG0 = ($l7 + 64) & 0xFFFFFFFF;
return $l2;
}
}
