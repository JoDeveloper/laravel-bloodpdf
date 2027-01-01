<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F684 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0.0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 496) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadF64($l1 + 216);
__storeF64($l0 + 6792, $t0);
$t1 = __loadF64($l1 + 224);
__storeF64($l0 + 6800, $t1);
do {
$t2 = __loadF64($l1 + 200);
$l3 = $t2;
$t3 = (((int)(($l3 > (0.0)))) === 0);
if ($t3) { break 1; }
$t4 = __loadI328U($l1 + 256);
$t5 = (($t4 & 1) === 0);
if ($t5) { break 1; }
do {
$t6 = F417::run($l0);
$t7 = (((int)(($l3 > ($t6 + (0.02))))) === 0);
if ($t7) { break 1; }
$t8 = __loadI328U($l0 + 6894);
$t9 = $t8 & 1;
if ($t9) { break 1; }
F420::run($l0);
} while (false);
__storeI328($l0 + 6894, 0);
$t10 = __loadF64($l0 + 6784);
__storeF64($l0 + 6784, $t10 + $l3);
} while (false);
do {
$t11 = __loadI328U($l1 + 260);
$t12 = ($t11 !== 1);
if ($t12) { break 1; }
$t13 = __loadI32($l1 + 248);
$l4 = $t13;
$l5 = $l4;
do {
$t14 = __loadI328U($l1 + 261);
$t15 = ($t14 !== 1);
if ($t15) { break 1; }
F685::run(($l2 + 8) & 0xFFFFFFFF, ($l0 + 6640) & 0xFFFFFFFF);
do {
$t16 = __loadI328U($l2 + 8);
$t17 = $t16;
if ($t17) { break 1; }
__copy($__bloodpdfEngineM, ($l2 + 256) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF, 240);
$t18 = __loadI32($l2 + 484);
$l5 = $t18;
$l5 = (($l5 > $l4)) ? $l5 : $l4;
F686::run(($l2 + 256) & 0xFFFFFFFF);
break 2;
} while (false);
$l5 = $l4;
} while (false);
$t19 = __loadF64($l1 + 152);
$t20 = __loadF64($l1 + 176);
$t21 = __loadI64($l1 + 184);
$t22 = __loadI32($l1 + 104);
$t23 = __loadI64($l1 + 112);
$l6 = $t23;
$t24 = __loadF64($l1 + 192);
$t25 = __loadI328U($l1 + 257);
$t26 = __loadF64($l1 + 208);
$t27 = __loadI328U($l1 + 259);
F687::run($l0, $l1, $t19, $l4, $t20, $t21, (($l6 === 0)) ? 1298368 : $t22, $l6, $t24, $l3, $t25, $t26, $t27, $l5);
} while (false);
do {
$t28 = __loadI328U($l1 + 263);
$t29 = ($t28 !== 1);
if ($t29) { break 1; }
$t30 = __loadI32($l1 + 252);
__storeI32($l0 + 6856, $t30);
$t31 = __loadF64($l1 + 232);
__storeF64($l0 + 6816, $t31);
$t32 = __loadF64($l1 + 240);
__storeF64($l0 + 6824, $t32);
} while (false);
$t33 = __loadI328U($l1 + 262);
$l4 = $t33;
F688::run($l1);
do {
$t34 = ($l4 !== 1);
if ($t34) { break 1; }
$t35 = __loadI32($l0 + 6872);
$l1 = $t35;
$t36 = ($l1 === 0);
if ($t36) { break 1; }
__storeI32($l0 + 6872, ($l1 + 4294967295) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 496) & 0xFFFFFFFF;
}
}
