<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1496 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0;
$l6 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
$t0 = __loadF64($l3 + 16);
$l7 = $t0;
$t1 = ($l7 <= (0.0));
if ($t1) { break 1; }
$t2 = __loadF64($l3 + 24);
$l8 = $t2;
$t3 = ($l8 <= (0.0));
if ($t3) { break 1; }
F920::run($l0, $l3, $l4);
$l9 = ($l5 + 3032) & 0xFFFFFFFF;
$l10 = ($l5 + 1232) & 0xFFFFFFFF;
$l11 = ($l5 + 1080) & 0xFFFFFFFF;
$t4 = __loadF64($l3 + 8);
$l12 = $t4;
$l13 = $l12 + (0.01);
$t5 = __loadF64($l3);
$l14 = $t5;
$l15 = $l14 + (0.01);
$l16 = ($l8 + $l12) + (-0.01);
$l17 = ($l7 + $l14) + (-0.01);
$l18 = ($l6 + 96) & 0xFFFFFFFF;
$t6 = __loadF64($l2 + 8);
$l19 = $t6;
$t7 = __loadF64($l2);
$l20 = $t7;
$t8 = __loadF64($l2 + 24);
$l21 = $t8;
$t9 = __loadF64($l2 + 16);
$l22 = $t9;
$t10 = __loadI64($l1 + 224);
$l23 = $t10;
$l24 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t11 = ($l24 === $l23);
if ($t11) { break 1; }
$l25 = $l24 ^ -1;
$l26 = __add64($l24, 1);
$l24 = $l26;
$t12 = __loadI64($l1 + 200);
$t13 = __loadI32($l1 + 216);
$l25 = __add64($l23, $l25);
$t14 = __loadI32((($t13 + (((($l25 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l3 = $t14;
$t15 = !__ltu64($l3, $t12);
if ($t15) { continue 4; }
$l24 = $l26;
$t16 = __loadI32($l1 + 192);
$l4 = ($t16 + (__mul32($l3, 48))) & 0xFFFFFFFF;
$t17 = __loadF64($l4 + 24);
$l7 = $t17;
$t18 = ($l7 <= (0.0));
if ($t18) { continue 4; }
$l24 = $l26;
$t19 = __loadF64($l4 + 32);
$l8 = $t19;
$t20 = ($l8 <= (0.0));
if ($t20) { continue 4; }
do {
do {
$t21 = ($l25 === 0);
if ($t21) { break 1; }
$l24 = __add64($l25, -1);
$t22 = __loadI64($l5 + 2536);
$t23 = !__ltu64($l24, $t22);
if ($t23) { break 4; }
$t24 = __loadI32($l5 + 2528);
$l3 = ($t24 + (__mul32((($l24 & 0xFFFFFFFF)), 440))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l6 + 120) & 0xFFFFFFFF, ($l3 + 304) & 0xFFFFFFFF, 56);
__copy($__bloodpdfEngineM, ($l6 + 72) & 0xFFFFFFFF, ($l3 + 360) & 0xFFFFFFFF, 48);
$l3 = ($l3 + 432) & 0xFFFFFFFF;
break 2;
} while (false);
__copy($__bloodpdfEngineM, ($l6 + 120) & 0xFFFFFFFF, $l11, 56);
__copy($__bloodpdfEngineM, ($l6 + 72) & 0xFFFFFFFF, $l10, 48);
$l3 = $l9;
} while (false);
$t25 = __loadI3216U($l3);
__storeI3216($l6 + 68, $t25);
$t26 = __loadI328U((($l3 + 2) & 0xFFFFFFFF));
__storeI328($l6 + 70, $t26);
F1497::run($l6, ($l6 + 68) & 0xFFFFFFFF, ($l6 + 120) & 0xFFFFFFFF, $l22, $l21, $l7, $l8);
$t27 = __loadF64($l6 + 8);
$l27 = $t27;
$t28 = __loadF64($l6);
$l28 = $t28;
F1498::run(($l6 + 66) & 0xFFFFFFFF, ($l6 + 68) & 0xFFFFFFFF);
$t29 = __loadI328U($l6 + 67);
$l3 = $t29;
$t30 = __loadI328U($l6 + 66);
F1499::run(($l6 + 40) & 0xFFFFFFFF, $t30, $l20, $l22, $l14, $l28, ($l6 + 72) & 0xFFFFFFFF);
$t31 = __loadI328U($l6 + 56);
$l29 = $t31;
$t32 = __loadF64($l6 + 48);
$l30 = $t32;
$t33 = __loadF64($l6 + 40);
$l31 = $t33;
F1499::run(($l6 + 16) & 0xFFFFFFFF, $l3, $l19, $l21, $l12, $l27, $l18);
$l24 = $l26;
$t34 = (($l28 + $l31) <= $l15);
if ($t34) { continue 4; }
$l24 = $l26;
$t35 = __loadF64($l6 + 16);
$l8 = $t35;
$t36 = (($l27 + $l8) <= $l13);
if ($t36) { continue 4; }
$l24 = $l26;
$t37 = ($l31 >= $l17);
if ($t37) { continue 4; }
$t38 = __loadF64($l6 + 24);
$l32 = $t38;
$l3 = 0;
$l29 = $l29 & 1;
$t39 = __loadI328U($l6 + 32);
$l33 = $t39 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t40 = (((int)(($l8 < $l16))) === 0);
if ($t40) { break 4; }
$t41 = ($l3 > 255);
if ($t41) { break 4; }
$l7 = $l31;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t42 = (((int)(($l7 < $l17))) === 0);
if ($t42) { break 2; }
$t43 = ($l3 > 255);
if ($t43) { break 2; }
F1500::run($l0, $l4, $l2, $l7, $l8, $l28, $l27);
do {
$t44 = ($l29 === 0);
if ($t44) { break 1; }
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l7 = $l30 + $l7;
continue 2;
} while (false);
break;
}
$l3 = ($l3 + 1) & 0xFFFFFFFF;
} while (false);
$t45 = ($l33 === 0);
if ($t45) { break 4; }
$l8 = $l32 + $l8;
continue 1;
}
} while (false);
F1377::run($l0);
break 4;
} while (false);
F48::run(646540957, 72);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l24 = $l26;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l6 + 176) & 0xFFFFFFFF;
}
}
