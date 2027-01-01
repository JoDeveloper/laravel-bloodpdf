<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1610 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
__storeI64($l6 + 232, 0);
__storeI64($l6 + 224, 0);
__storeI64($l6 + 216, 0);
$l7 = ($l0 + 3024) & 0xFFFFFFFF;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$l9 = $l8 & 255;
$t0 = ($l9 > 1);
if ($t0) { break 1; }
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l11 = $l10 & 255;
$t1 = ($l11 > 1);
if ($t1) { break 3; }
$l12 = $l3;
$l13 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l12 === 0);
if ($t2) { break 2; }
do {
$t3 = __loadI328U((($l13 + 48) & 0xFFFFFFFF));
$t4 = (((int)(($l11 === 1))) ^ $t3) & 1;
if ($t4) { break 1; }
$t5 = F386::run(1221000, $l13);
$l14 = $t5;
do {
do {
$t6 = __loadI64((($l13 + 16) & 0xFFFFFFFF));
$l15 = $t6;
$t7 = __loadI64((($l13 + 8) & 0xFFFFFFFF));
$l16 = (int)(($l15 < -6917529027641081856));
$l15 = ($l16) ? ((__shru64($l15, 56)) & 31) : $t7;
$l17 = (int)(($l15 !== 4));
$t8 = $l17;
if ($t8) { break 1; }
$t9 = (((int)(($l9 === 0))) === ($l14 & 1));
if ($t9) { break 2; }
$t10 = __loadI32($l13);
$t11 = __loadI32((($l16) ? $l13 : $t10));
$t12 = ($t11 === 1953394534);
if ($t12) { break 2; }
break 3;
} while (false);
$t13 = (((int)(($l9 === 0))) ^ $l14) & 1;
if ($t13) { break 2; }
} while (false);
__copy($__bloodpdfEngineM, ($l6 + 112) & 0xFFFFFFFF, $l4, 104);
do {
$t14 = ($l9 === 0);
if ($t14) { break 1; }
$t15 = __loadF64($l0 + 2808);
$l18 = $t15;
__storeF64($l6 + 112, $l18);
__storeF64($l6 + 152, $l18 * (0.5));
} while (false);
$l14 = ($l13 + 24) & 0xFFFFFFFF;
$t16 = F1611::run(($l6 + 216) & 0xFFFFFFFF, $l13, $l14);
$t17 = $t16 & 1;
if ($t17) { break 1; }
do {
do {
do {
$t18 = ($l15 === 16);
if ($t18) { break 1; }
$t19 = ($l15 !== 10);
if ($t19) { break 2; }
$t20 = __loadI32($l13);
$t21 = F21::run(($l16) ? $l13 : $t20, 1059304, 10);
$t22 = $t21;
if ($t22) { break 2; }
break 3;
} while (false);
$t23 = __loadI32($l13);
$t24 = F21::run(($l16) ? $l13 : $t23, 1058892, 16);
$t25 = ($t24 === 0);
if ($t25) { break 2; }
} while (false);
$t26 = F1612::run($l0, $l1, $l13, $l14, ($l6 + 112) & 0xFFFFFFFF);
$t27 = ($l9 === 0);
if ($t27) { break 2; }
$t28 = $l17;
if ($t28) { break 2; }
$t29 = __loadI32($l13);
$t30 = __loadI32((($l16) ? $l13 : $t29));
$t31 = ($t30 !== 1953394534);
if ($t31) { break 2; }
$t32 = __loadF64($l6 + 112);
__storeF64($l0 + 2808, $t32);
break 2;
} while (false);
$t33 = __loadI32($l0 + 3028);
F1613::run($l5, $l7, $l13, $l14, ($l6 + 112) & 0xFFFFFFFF, $t33);
} while (false);
$l12 = __add64($l12, -1);
$l13 = ($l13 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l10 = ($l10 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__copy($__bloodpdfEngineM, ($l6 + 8) & 0xFFFFFFFF, $l4, 104);
$t34 = __loadF64($l0 + 2808);
$l18 = $t34;
__storeF64($l6 + 8, $l18);
__storeF64($l6 + 48, $l18 * (0.5));
$l12 = 1;
$t35 = __loadI64($l6 + 224);
$l15 = $t35;
$t36 = __loadI32($l6 + 216);
$l11 = $t36;
$l13 = $l11;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t37 = !__ltu64($l12, $l15);
if ($t37) { break 2; }
$t38 = __loadI32($l0 + 3028);
F1613::run($l5, $l7, $l13, ($l13 + 24) & 0xFFFFFFFF, ($l6 + 8) & 0xFFFFFFFF, $t38);
$l12 = __add64($l12, 2);
$l13 = ($l13 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t39 = __loadI64($l6 + 232);
F347::run($l11, $l15, $t39);
F1614::run($l0);
$__bloodpdfEngineG0 = ($l6 + 240) & 0xFFFFFFFF;
return;
} while (false);
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
}
}
