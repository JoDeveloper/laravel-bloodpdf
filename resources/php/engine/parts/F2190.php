<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2190 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l5 = ($__bloodpdfEngineG0 - 1312) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
do {
$t0 = __loadF64($l2 + 8);
$t1 = ($t0 != (0.0));
if ($t1) { break 1; }
$t2 = __loadF64($l2 + 16);
$t3 = ($t2 != (0.0));
if ($t3) { break 1; }
$t4 = __loadI32($l0);
$l6 = $t4;
$t5 = __loadI64($l0 + 8);
$l7 = $t5;
F2173::run(($l5 + 632) & 0xFFFFFFFF, 0.0, 0.0, $l3, $l4, $l2);
$t6 = __loadI32($l5 + 632);
$l8 = $t6;
$t7 = __loadI64($l5 + 640);
$l9 = $t7;
F1879::run(($l5 + 688) & 0xFFFFFFFF, (($l9 === 0)) ? 1298368 : $l8, $l9);
$l9 = __add64($l1, 2);
$l9 = __add64(((__ltu64($l7, $l9)) ? $l9 : $l7), -1);
$l10 = ($l1 & 0xFFFFFFFF);
$l2 = (((($l7 === 0)) ? 1298368 : $l6) + (__mul32($l10, 624))) & 0xFFFFFFFF;
$t8 = __loadF64($l5 + 696);
$l4 = $t8;
$l11 = $l4 + (-1.0E-6);
$t9 = __loadF64($l5 + 688);
$l3 = $t9;
$l12 = $l3 + (-1.0E-6);
$t10 = __loadF64($l5 + 712);
$l13 = ($l4 + $t10) + (1.0E-6);
$t11 = __loadF64($l5 + 704);
$l14 = ($l3 + $t11) + (1.0E-6);
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = __add64($l9, -1);
$l15 = (int)(($l1 === $l9));
$t12 = $l15;
if ($t12) { break 3; }
$t13 = __loadI328U((($l2 + 1248) & 0xFFFFFFFF));
$t14 = ($t13 !== 24);
if ($t14) { break 2; }
do {
do {
$t15 = __loadI328U((($l2 + 1861) & 0xFFFFFFFF));
$t16 = $t15;
if ($t16) { break 1; }
$t17 = __loadI328U((($l2 + 1656) & 0xFFFFFFFF));
$t18 = $t17;
if ($t18) { break 1; }
$t19 = __loadI328U((($l2 + 1416) & 0xFFFFFFFF));
$t20 = ($t19 === 0);
if ($t20) { break 2; }
} while (false);
$t21 = __loadI64($l5 + 648);
$t22 = (((int)(($t21 === 0))) === 0);
if ($t22) { break 5; }
break 6;
} while (false);
$t23 = __loadI32((($l2 + 1776) & 0xFFFFFFFF));
$t24 = __loadI64((($l2 + 1784) & 0xFFFFFFFF));
$l16 = $t24;
F1879::run(($l5 + 656) & 0xFFFFFFFF, (($l16 === 0)) ? 1298368 : $t23, $l16);
do {
$t25 = __loadF64($l5 + 656);
$l4 = $t25;
$t26 = ($l4 < $l12);
if ($t26) { break 1; }
$t27 = __loadF64($l5 + 664);
$l3 = $t27;
$t28 = ($l3 < $l11);
if ($t28) { break 1; }
$t29 = __loadF64($l5 + 672);
$t30 = (($l4 + $t29) > $l14);
if ($t30) { break 1; }
$l2 = ($l2 + 624) & 0xFFFFFFFF;
$t31 = __loadF64($l5 + 680);
$t32 = (((int)((($l3 + $t31) > $l13))) === 0);
if ($t32) { continue 2; }
} while (false);
break;
}
$t33 = __loadI64($l5 + 648);
$t34 = (((int)(($t33 === 0))) === 0);
if ($t34) { break 3; }
break 4;
} while (false);
$t35 = __loadI64($l5 + 648);
$t36 = ($t35 === 0);
if ($t36) { break 3; }
break 2;
} while (false);
$t37 = __loadI64($l5 + 648);
$t38 = ($t37 === 0);
if ($t38) { break 3; }
} while (false);
F85::run($l8);
$t39 = $l15;
if ($t39) { break 2; }
} while (false);
F1369::run($l0);
break 2;
} while (false);
$l8 = ($l6 + (__mul32($l10, 624))) & 0xFFFFFFFF;
$l16 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t40 = ($l16 === 2);
if ($t40) { break 3; }
do {
do {
do {
$t41 = !__ltu64($l1, $l7);
if ($t41) { break 1; }
$l17 = __add64($l7, -1);
$l9 = __sub64($l17, $l1);
$t42 = __ltu64($l17, $l9);
if ($t42) { break 3; }
do {
$t43 = ($l9 === 0);
if ($t43) { break 1; }
$l7 = __sub64($l7, $l1);
$l9 = (($l7 === 0)) ? $l7 : 1;
$l2 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t44 = ($l7 === 1);
if ($t44) { break 2; }
$t45 = ($l9 === $l7);
if ($t45) { break 7; }
__copy($__bloodpdfEngineM, ($l5 + 688) & 0xFFFFFFFF, $l2, 624);
$l15 = ($l2 + 624) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, $l2, $l15, 624);
__copy($__bloodpdfEngineM, $l15, ($l5 + 688) & 0xFFFFFFFF, 624);
$l7 = __add64($l7, -1);
$l2 = $l15;
continue 1;
}
} while (false);
__storeI64($l0 + 8, $l17);
__copy($__bloodpdfEngineM, ($l5 + 8) & 0xFFFFFFFF, ($l6 + (__mul32((($l17 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF, 624);
$l7 = $l17;
break 2;
} while (false);
__storeI328($l5 + 8, 2);
} while (false);
$l16 = __add64($l16, 1);
F336::run(($l5 + 8) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
F45::run(1044766713, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1598755971, 0);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l5 + 1312) & 0xFFFFFFFF;
}
}
