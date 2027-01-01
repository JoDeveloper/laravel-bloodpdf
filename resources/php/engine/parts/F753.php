<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F753 {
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
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l5 = ($__bloodpdfEngineG0 - 464) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$t0 = __loadI32($l0 + 32);
$l6 = $t0;
__storeI64($l0 + 32, 0);
$t1 = __loadI64($l0 + 40);
$l7 = $t1;
__storeI64($l0 + 40, 0);
$t2 = __loadI64($l0 + 48);
$l8 = $t2;
__storeI64($l0 + 48, 0);
$l9 = 0;
$l10 = 0;
$l11 = 0;
do {
$t3 = ($l7 === 0);
if ($t3) { break 1; }
F78::run($l5, 0, 0, 0, 104, $l7, 0, 3972957859);
$t4 = __loadI32($l5);
$l10 = $t4;
$t5 = __loadI64($l5 + 16);
$l11 = $t5;
$l9 = $l7;
} while (false);
$l12 = ($l0 + 32) & 0xFFFFFFFF;
__storeI64($l5 + 456, $l11);
__storeI64($l5 + 448, 0);
__storeI32($l5 + 444, 0);
__storeI32($l5 + 440, $l10);
$l13 = ($l4 + 1) & 0xFFFFFFFF;
$l14 = $l1 + (-0.05);
$l15 = $l1 + (0.5);
$l16 = (int)(($l4 > 15));
$l17 = (int)(($l4 < 16));
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t6 = ($l7 === $l9);
if ($t6) { break 1; }
__copy($__bloodpdfEngineM, ($l5 + 232) & 0xFFFFFFFF, ($l6 + (__mul32((($l7 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, 104);
do {
$t7 = ($l8 !== 0);
if ($t7) { break 1; }
F332::run(($l5 + 232) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l5 + 336) & 0xFFFFFFFF, ($l5 + 232) & 0xFFFFFFFF, 104);
$t8 = __loadI64($l2 + 264);
$l11 = $t8;
$t9 = __loadI32($l5 + 420);
$l0 = $t9;
$t10 = !__ltu64($l0, $l11);
if ($t10) { break 2; }
$l7 = __add64($l7, 1);
$t11 = __loadF64($l5 + 360);
$t12 = F152::run(0.0, $t11);
$l18 = $t12;
$t13 = __loadI32($l2 + 256);
$l10 = $t13;
$t14 = __loadI328U((((($l10 + (__mul32($l0, 3128))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF));
$t15 = (($t14 & 6) === 2);
if ($t15) { break 3; }
$t16 = __loadF64($l5 + 344);
$l19 = $t16;
$t17 = F612::run(($l5 + 232) & 0xFFFFFFFF, $l2, 0);
$t18 = ($t17 <= $l15);
if ($t18) { break 3; }
do {
$t19 = (((int)(($l19 >= $l14))) === 0);
if ($t19) { break 1; }
F409::run($l3, ($l5 + 232) & 0xFFFFFFFF);
continue 6;
} while (false);
$l18 = $l18 + $l19;
$t20 = $l16;
if ($t20) { break 4; }
$t21 = (((int)(($l18 <= $l15))) === 0);
if ($t21) { break 4; }
$t22 = F611::run(($l5 + 232) & 0xFFFFFFFF, $l2);
$t23 = (($t22 & 1) === 0);
if ($t23) { break 4; }
__copy($__bloodpdfEngineM, ($l5 + 128) & 0xFFFFFFFF, ($l5 + 232) & 0xFFFFFFFF, 104);
F753::run(($l5 + 128) & 0xFFFFFFFF, $l1, $l2, $l3, $l13);
F409::run(($l5 + 440) & 0xFFFFFFFF, ($l5 + 128) & 0xFFFFFFFF);
continue 5;
} while (false);
$t24 = __loadI64(0 + 1298392);
$l7 = $t24;
$l11 = $l7 & 4294967295;
__storeI64(0 + 1298392, ((($l11 === 4294967295)) ? 4294967295 : (__add64($l11, 1))) | ($l7 & -4294967296));
F154::run($l6, ($l6) ? ((($l8 === 0)) ? $l9 : 0) : $l9, $l8);
__storeI6432(0 + 1298392, $l7);
$t25 = __loadI32($l12);
$t26 = __loadI64($l12 + 8);
$t27 = __loadI64($l12 + 16);
F154::run($t25, $t26, $t27);
$t28 = __loadI64($l5 + 456);
__storeI64($l12 + 16, $t28);
$t29 = __loadI64($l5 + 448);
__storeI64($l12 + 8, $t29);
$t30 = __loadI64($l5 + 440);
__storeI64($l12, $t30);
$__bloodpdfEngineG0 = ($l5 + 464) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1986478929, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F409::run(($l5 + 440) & 0xFFFFFFFF, ($l5 + 232) & 0xFFFFFFFF);
continue 2;
} while (false);
do {
do {
do {
do {
$t31 = __loadI328U($l5 + 438);
$l0 = $t31;
$t32 = ($l0 !== 3);
if ($t32) { break 1; }
$t33 = ($l18 > $l15);
if ($t33) { break 2; }
} while (false);
$l20 = ($l11 & 0xFFFFFFFF);
$l21 = 0;
$l22 = ($l5 + 336) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t34 = ($l21 > 15);
if ($t34) { break 4; }
$t35 = (($l0 & 255) === 3);
if ($t35) { break 4; }
$t36 = __loadI64($l22 + 40);
$l11 = __add64($t36, 1);
$l0 = 84;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = __add64($l11, -1);
$t37 = ($l11 === 0);
if ($t37) { break 5; }
$t38 = __loadI32($l22 + 32);
$l23 = $t38;
$t39 = __loadI32((($l23 + $l0) & 0xFFFFFFFF));
$l4 = $t39;
$t40 = ($l4 >= $l20);
if ($t40) { break 4; }
$l0 = ($l0 + 104) & 0xFFFFFFFF;
$t41 = __loadI328U((((($l10 + (__mul32($l4, 3128))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF));
$t42 = (($t41 & 6) === 2);
if ($t42) { continue 1; }
break;
}
$l21 = ($l21 + 1) & 0xFFFFFFFF;
$l22 = ((($l23 + $l0) & 0xFFFFFFFF) + 4294967108) & 0xFFFFFFFF;
$t43 = __loadI328U($l22 + 102);
$l0 = $t43;
continue 1;
}
} while (false);
F409::run($l3, ($l5 + 232) & 0xFFFFFFFF);
continue 3;
} while (false);
F48::run(1543405892, 25);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t44 = __loadF64($l22 + 8);
$t45 = __loadF64($l22 + 24);
$t46 = (((int)((($t44 + $t45) > $l15))) === 0);
if ($t46) { break 1; }
F409::run($l3, ($l5 + 232) & 0xFFFFFFFF);
continue 2;
} while (false);
do {
$t47 = ($l17 === 0);
if ($t47) { break 1; }
$t48 = F611::run(($l5 + 232) & 0xFFFFFFFF, $l2);
$t49 = (($t48 & 1) === 0);
if ($t49) { break 1; }
__copy($__bloodpdfEngineM, ($l5 + 24) & 0xFFFFFFFF, ($l5 + 232) & 0xFFFFFFFF, 104);
F753::run(($l5 + 24) & 0xFFFFFFFF, $l1, $l2, $l3, $l13);
F409::run(($l5 + 440) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF);
continue 2;
} while (false);
F409::run(($l5 + 440) & 0xFFFFFFFF, ($l5 + 232) & 0xFFFFFFFF);
continue 1;
}
}
}
