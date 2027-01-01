<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F702 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 352) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$l10 = ($l0 + 6304) & 0xFFFFFFFF;
$l11 = ($l0 + 5584) & 0xFFFFFFFF;
$l12 = ((($l9 + 119) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l13 = (($l9 + 112) & 0xFFFFFFFF) | 1;
$l14 = ((($l9 + 7) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l15 = $l6;
$l16 = __mul32($l6, 920);
$l17 = $l8 & 1;
$l18 = $l5 & 1;
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t0 = ($l19 === $l2);
if ($t0) { break 1; }
F110::run(($l9 + 224) & 0xFFFFFFFF, ($l1 + (__mul32((($l19 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, $l11, $l10);
$t1 = __loadI64($l0 + 6336);
$t2 = !__ltu64($l15, $t1);
if ($t2) { break 2; }
$t3 = __loadI32($l0 + 6328);
$l8 = ($t3 + $l16) & 0xFFFFFFFF;
$t4 = __loadF64($l8 + 808);
$t5 = __loadF64($l8 + 816);
$t6 = __loadF64($l9 + 232);
F558::run(($l9 + 224) & 0xFFFFFFFF, $l3 + $t4, ($l7 + $t5) - $t6, $l11, $l10);
do {
$t7 = ($l17 === 0);
if ($t7) { break 1; }
F703::run(($l9 + 224) & 0xFFFFFFFF, $l10);
} while (false);
do {
$t8 = ($l18 === 0);
if ($t8) { break 1; }
F559::run($l0, ($l9 + 224) & 0xFFFFFFFF, $l6);
break 4;
} while (false);
do {
$t9 = __loadI328U($l0 + 5576);
$t10 = ($t9 !== 1);
if ($t10) { break 1; }
F704::run(($l9 + 224) & 0xFFFFFFFF, $l11);
} while (false);
$t11 = __loadI328U($l9 + 326);
$t12 = ($t11 !== 7);
if ($t12) { break 3; }
$t13 = __loadI32($l9 + 256);
$l20 = ($t13 + 92) & 0xFFFFFFFF;
$t14 = __loadI64($l0 + 6320);
$l21 = $t14;
$t15 = __loadI32($l0 + 6304);
$l22 = $t15;
$t16 = __loadI64($l0 + 6312);
$l23 = $t16;
$l24 = 0;
$t17 = __loadI64($l9 + 264);
$l25 = $t17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = ($l20 + (__mul32((($l24 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t18 = ($l25 === $l24);
if ($t18) { break 5; }
do {
do {
$t19 = __loadI328U((($l8 + 10) & 0xFFFFFFFF));
$t20 = ($t19 !== 10);
if ($t20) { break 1; }
$t21 = __loadI32($l8);
$l5 = $t21;
$t22 = ($l5 === 4294967295);
if ($t22) { break 1; }
$l26 = $l5;
$t23 = __ltu64($l26, $l23);
if ($t23) { break 2; }
} while (false);
$l24 = __add64($l24, 1);
$l8 = ($l8 + 104) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t24 = ($l21 !== 0);
if ($t24) { break 1; }
__storeI64($l9 + 344, 0);
__storeI64($l9 + 336, $l23);
__storeI32($l9 + 332, 0);
__storeI32($l9 + 328, $l22);
F148::run(($l9 + 328) & 0xFFFFFFFF, $l23, $l23, 1107810861);
$t25 = __loadI32($l9 + 328);
$l22 = $t25;
$t26 = __loadI64($l9 + 336);
$l23 = $t26;
$t27 = __loadI64($l9 + 344);
$l21 = $t27;
__storeI64($l0 + 6320, $l21);
__storeI64($l0 + 6312, $l23);
__storeI32($l0 + 6308, 0);
__storeI32($l0 + 6304, $l22);
} while (false);
$l24 = __add64($l24, 1);
$l27 = __mul32($l5, 696);
$l8 = ($l22 + $l27) & 0xFFFFFFFF;
$t28 = __loadI328U($l8);
$l5 = $t28;
__copy($__bloodpdfEngineM, ($l9 + 119) & 0xFFFFFFFF, ($l8 + 1) & 0xFFFFFFFF, 105);
$t29 = __loadI3216U($l8 + 110);
__storeI3216($l9 + 116, $t29);
$t30 = __loadI32($l8 + 106);
__storeI32($l9 + 112, $t30);
__storeI328($l8, 0);
$t31 = ($l5 === 0);
if ($t31) { continue 1; }
$t32 = __loadI328U($l13 + 4);
__storeI328($l9 + 4, $t32);
$t33 = __loadI32($l13);
__storeI32($l9, $t33);
__copy($__bloodpdfEngineM, $l14, $l12, 98);
do {
$t34 = !__ltu64($l26, $l23);
if ($t34) { break 1; }
do {
$t35 = ($l21 !== 0);
if ($t35) { break 1; }
__storeI64($l9 + 344, 0);
__storeI64($l9 + 336, $l23);
__storeI32($l9 + 332, 0);
__storeI32($l9 + 328, $l22);
F148::run(($l9 + 328) & 0xFFFFFFFF, $l23, $l23, 1107810861);
$t36 = __loadI32($l9 + 328);
$l22 = $t36;
$t37 = __loadI64($l9 + 336);
$l23 = $t37;
$t38 = __loadI64($l9 + 344);
$l21 = $t38;
__storeI64($l0 + 6320, $l21);
__storeI64($l0 + 6312, $l23);
__storeI32($l0 + 6308, 0);
__storeI32($l0 + 6304, $l22);
} while (false);
do {
$l8 = ($l22 + $l27) & 0xFFFFFFFF;
$t39 = __loadI328U($l8);
$t40 = ($t39 !== 1);
if ($t40) { break 1; }
F705::run($l8);
} while (false);
__storeI328($l8, 1);
__copy($__bloodpdfEngineM, ($l8 + 1) & 0xFFFFFFFF, ($l9 + 7) & 0xFFFFFFFF, 105);
__storeI328($l8 + 106, 1);
$t41 = __loadI32($l9);
__storeI32($l8 + 107, $t41);
$t42 = __loadI328U($l9 + 4);
__storeI328($l8 + 111, $t42);
continue 2;
} while (false);
break;
}
F48::run(553905430, 116);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l9 + 352) & 0xFFFFFFFF;
$s0 = $l7;
return $s0;
} while (false);
F48::run(553905430, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l19 = __add64($l19, 1);
$t43 = __loadF64($l9 + 248);
$l28 = $t43;
F560::run($l0, $l6, ($l9 + 224) & 0xFFFFFFFF);
$l7 = $l4 + ($l7 + $l28);
continue 1;
}
return $s0;
}
}
