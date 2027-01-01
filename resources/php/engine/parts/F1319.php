<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1319 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
do {
$t0 = __loadI32($l1 + 3608);
$t1 = ($t0 <= 255);
if ($t1) { break 1; }
F634::run($l0, 2, 0);
break 2;
} while (false);
do {
do {
do {
do {
$t2 = __loadI64($l1 + 1624);
$l8 = $l3;
$t3 = !__ltu64($l8, $t2);
if ($t3) { break 1; }
$t4 = __loadI32($l1 + 1616);
$t5 = __loadI328U((((($t4 + (__mul32($l3, 28))) & 0xFFFFFFFF) + 27) & 0xFFFFFFFF));
$l9 = $t5;
F814::run(($l7 + 32) & 0xFFFFFFFF, ($l1 + 1472) & 0xFFFFFFFF, $l3);
$t6 = __loadI64($l7 + 48);
$l10 = $t6;
__storeI64($l7 + 312, $l10);
$t7 = __loadI64($l7 + 40);
$l11 = $t7;
__storeI64($l7 + 304, $l11);
$t8 = __loadI32($l7 + 36);
__storeI32($l7 + 300, $t8);
$t9 = __loadI32($l7 + 32);
$l12 = $t9;
__storeI32($l7 + 296, $l12);
do {
$t10 = F1179::run(($l7 + 296) & 0xFFFFFFFF, $l9);
$t11 = (($t10 & 1) === 0);
if ($t11) { break 1; }
do {
$t12 = ($l10 < 1);
if ($t12) { break 1; }
F64::run(($l7 + 296) & 0xFFFFFFFF);
} while (false);
F1180::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, 0, 0.0);
break 6;
} while (false);
do {
$l9 = (int)(($l10 < -6917529027641081856));
$t13 = ((($l9) ? ((__shru64($l10, 56)) & 31) : $l11) !== 3);
if ($t13) { break 1; }
$t14 = F21::run(($l9) ? (($l7 + 296) & 0xFFFFFFFF) : $l12, 1056982, 3);
$t15 = $t14;
if ($t15) { break 1; }
do {
$t16 = ($l10 < 1);
if ($t16) { break 1; }
F64::run(($l7 + 296) & 0xFFFFFFFF);
} while (false);
F1181::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, 0, 0.0);
break 6;
} while (false);
$t17 = F1182::run(($l7 + 296) & 0xFFFFFFFF);
$l9 = $t17;
do {
$t18 = ($l10 < 1);
if ($t18) { break 1; }
F64::run(($l7 + 296) & 0xFFFFFFFF);
} while (false);
do {
$t19 = (($l9 & 1) === 0);
if ($t19) { break 1; }
F1183::run($l0, $l1, $l2, $l3, $l4, $l5, $l6);
break 6;
} while (false);
$t20 = __loadI64($l1 + 3328);
$l10 = $t20;
$l9 = 0;
F2085::run($l1, $l3, 0);
do {
$t21 = __loadI64($l1 + 1424);
$t22 = !__ltu64($l8, $t21);
if ($t22) { break 1; }
$t23 = __loadI32($l1 + 1416);
$t24 = __loadI32((($t23 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t24;
} while (false);
$t25 = __loadI64($l1 + 264);
$t26 = !__ltu64($l9, $t25);
if ($t26) { break 2; }
do {
$t27 = __loadI32($l1 + 256);
$l9 = ($t27 + (__mul32($l9, 3128))) & 0xFFFFFFFF;
$t28 = __loadI328U($l9 + 3035);
$t29 = ($t28 !== 9);
if ($t29) { break 1; }
F1185::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, 0, 0.0, 0, 0.0);
break 6;
} while (false);
F142::run(($l7 + 264) & 0xFFFFFFFF, $l9, $l4);
F143::run(($l7 + 232) & 0xFFFFFFFF, $l9);
F510::run(($l7 + 200) & 0xFFFFFFFF, $l9, $l4);
$t30 = __loadF64($l7 + 272);
$l13 = $t30;
$t31 = __loadF64($l7 + 288);
$l14 = $t31;
$t32 = __loadF64($l7 + 240);
$l15 = $t32;
$t33 = __loadF64($l7 + 256);
$l16 = $t33;
$t34 = __loadF64($l7 + 208);
$l17 = $t34;
$t35 = __loadF64($l7 + 224);
$l18 = $t35;
F1592::run(($l7 + 16) & 0xFFFFFFFF, $l1, $l2, $l3, $l9, ($l9 + 1448) & 0xFFFFFFFF, $l4, $l13, $l14, $l15, $l16, $l17, $l18);
$l19 = $l15 + ($l16 + ($l14 + $l13));
do {
$t36 = __loadI64($l7 + 16);
$t37 = ($t36 !== 1);
if ($t37) { break 1; }
$t38 = __loadI64($l7 + 24);
$l20 = \unpack('e', \pack('q', $t38))[1];
break 5;
} while (false);
$t39 = __loadF64($l9 + 2928);
$t40 = (((int)(($t39 > (0.001)))) === 0);
if ($t40) { break 3; }
F511::run($l7, ($l9 + 1472) & 0xFFFFFFFF, $l5);
$t41 = __loadI64($l7);
$t42 = ($t41 !== 1);
if ($t42) { break 3; }
$t43 = __loadI64($l7 + 8);
$t44 = F1681::run($l9, \unpack('e', \pack('q', $t43))[1], $l5, ($l7 + 264) & 0xFFFFFFFF, ($l7 + 232) & 0xFFFFFFFF);
$l20 = $t44;
break 4;
} while (false);
F48::run(724132716, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(724132716, 79);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F888::run(($l7 + 160) & 0xFFFFFFFF, $l1, $l2, $l3, 0);
$t45 = __loadF64($l7 + 160);
$t46 = F152::run(0.0, $l18);
$t47 = F152::run(0.0, $l17);
$l20 = $t46 + $t47;
$t48 = F152::run(0.0, $t45 - $l20);
$l21 = $t48;
$t49 = __loadF64($l7 + 168);
$t50 = F152::run($l21, $t49 - $l20);
$l22 = $t50;
$t51 = F152::run(0.0, $l4 - $l20);
$t52 = F152::run($l21, $t51);
$t53 = F157::run($t52, $l22);
$t54 = F152::run(0.0, $t53 - $l19);
$l20 = $t54;
} while (false);
$t55 = F1493::run($l1, $l2, $l3, $l9, $l20, $l4, $l13, $l14, $l15, $l16, $l17, $l18);
$l4 = $l19 + $t55;
do {
$t56 = __loadI328U($l9 + 3035);
$l9 = $t56;
$t57 = ($l9 !== 5);
if ($t57) { break 1; }
F1186::run($l0, $l1, $l2, $l3, ($l4 + $l18) + $l17, $l5, $l6, 1, $l4, 0, 0.0);
break 2;
} while (false);
$l17 = ($l4 + $l18) + $l17;
do {
$t58 = ($l9 !== 7);
if ($t58) { break 1; }
F1187::run($l0, $l1, $l2, $l3, $l17, $l5, $l6, 1, $l4, 0, 0.0);
break 2;
} while (false);
F516::run(($l7 + 56) & 0xFFFFFFFF, $l1, $l2, $l3, $l17, $l5, $l6, 1, $l4);
F2083::run($l1, $l10);
__storeI328($l7 + 158, 2);
__copy($__bloodpdfEngineM, $l0, ($l7 + 56) & 0xFFFFFFFF, 104);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 320) & 0xFFFFFFFF;
}
}
