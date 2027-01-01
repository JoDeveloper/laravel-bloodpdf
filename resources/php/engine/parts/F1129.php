<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1129 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l4 = ($__bloodpdfEngineG0 - 3296) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = __loadI64($l0 + 264);
$t1 = !__ltu64($l1, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 256);
__copy($__bloodpdfEngineM, ($l4 + 168) & 0xFFFFFFFF, ($t2 + (__mul32($l1, 3128))) & 0xFFFFFFFF, 3128);
F135::run(($l4 + 168) & 0xFFFFFFFF);
do {
$t3 = __loadI328U($l4 + 3204);
$l5 = $t3;
$t4 = __loadI328U($l4 + 3254);
$t5 = __loadI328U($l4 + 3203);
$l6 = (((int)((($l5 & 6) === 2))) & $t4) & ((int)(($t5 !== 20)));
$t6 = $l6;
if ($t6) { break 1; }
F807::run(($l4 + 168) & 0xFFFFFFFF);
break 3;
} while (false);
$t7 = __loadI32($l4 + 2312);
$t8 = __loadI64($l4 + 2320);
$l7 = $t8;
F1124::run(($l4 + 8) & 0xFFFFFFFF, $l0, ($l4 + 168) & 0xFFFFFFFF, (($l7 === 0)) ? 1298624 : $t7, $l7, $l2);
$t9 = __loadI64($l4 + 24);
$l7 = $t9;
$t10 = __loadI64($l4 + 16);
$l8 = $t10;
$t11 = __loadI32($l4 + 12);
$l9 = $t11;
$t12 = __loadI32($l4 + 8);
$l10 = $t12;
$l11 = ($l4 + 72) & 0xFFFFFFFF;
$t13 = __loadI64($l3 + 16);
__storeI64($l11 + 16, $t13);
$t14 = __loadI64($l3);
__storeI64($l11, $t14);
$t15 = __loadI64($l3 + 8);
__storeI64($l11 + 8, $t15);
__storeI328($l4 + 32, 0);
do {
do {
$t16 = __loadI64($l4 + 88);
$l12 = $t16;
$t17 = ($l12 > 0);
if ($t17) { break 1; }
$t18 = ($l12 !== -5764607523034234880);
if ($t18) { break 2; }
} while (false);
F73::run($l11);
} while (false);
__storeI32($l4 + 152, $l2);
__storeI32($l4 + 156, $l1);
__storeI3216($l4 + 164, 1);
__storeI64($l4 + 112, $l7);
__storeI64($l4 + 104, $l8);
__storeI32($l4 + 100, $l9);
__storeI32($l4 + 96, $l10);
__storeI32($l4 + 160, 0);
__storeI64($l4 + 120, 0);
__storeI64($l4 + 128, 0);
__storeI64($l4 + 136, 0);
__storeI64($l4 + 144, 0);
F807::run(($l4 + 168) & 0xFFFFFFFF);
do {
$t19 = ($l5 !== 3);
if ($t19) { break 1; }
F488::run(($l0 + 3200) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF);
break 3;
} while (false);
F488::run(($l0 + 3176) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF);
break 2;
} while (false);
F48::run(519711675, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l4 + 3296) & 0xFFFFFFFF;
return $l6;
}
}
