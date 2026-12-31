<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F135 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__bloodpdfWoff2G0 - 64) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l4;
__storeI3216($l0 + 20, $l3);
__storeI3216($l0 + 18, $l2);
__storeI3216($l0 + 16, $l1);
$t0 = __loadI32($l0);
$l5 = $t0;
do {
do {
do {
$t1 = __loadI32($l0 + 4);
$l6 = $t1;
$l3 = $l3 & 65535;
$t2 = ($l6 < $l3);
if ($t2) { break 1; }
$t3 = ($l6 <= $l3);
if ($t3) { break 2; }
$l6 = ((($l6 - $l3) & 0xFFFFFFFF) << (2 & 31)) & 0xFFFFFFFF;
$t4 = ($l6 === 0);
if ($t4) { break 2; }
__fill($__bloodpdfWoff2M, ($l5 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, 255, $l6);
break 2;
} while (false);
__storeI32($l4 + 60, 0);
__storeI64($l4 + 52, 17179869184);
F123::run(($l4 + 32) & 0xFFFFFFFF, ($l4 + 52) & 0xFFFFFFFF);
$t5 = __loadI32($l4 + 36);
$l7 = $t5;
$t6 = __loadI32($l4 + 32);
$l8 = $t6;
do {
$t7 = ($l6 === 0);
if ($t7) { break 1; }
F24::run($l5, ($l6 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
F57::run(($l4 + 52) & 0xFFFFFFFF, $l3, 1, 4, 4);
$t8 = __loadI32($l4 + 56);
$l6 = $t8;
$t9 = __loadI32($l4 + 52);
$t10 = ($t9 === 1);
if ($t10) { break 2; }
__storeI32($l4 + 48, $l3);
$t11 = __loadI32($l4 + 60);
__storeI32($l4 + 44, $t11);
__storeI32($l4 + 40, $l6);
F123::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 40) & 0xFFFFFFFF);
$t12 = __loadI32($l4 + 28);
$l6 = $t12;
$t13 = __loadI32($l4 + 24);
$l5 = $t13;
do {
$t14 = ($l7 === 0);
if ($t14) { break 1; }
F24::run($l8, ($l7 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
__storeI32($l0 + 4, $l6);
__storeI32($l0, $l5);
} while (false);
do {
$t15 = __loadI32($l0 + 12);
$l6 = $t15;
$l1 = $l1 & 65535;
$l2 = $l2 & 65535;
$l2 = (($l1 > $l2)) ? $l1 : $l2;
$l3 = ((($l2 + (__mul32(((($l2 >> (2 & 31)) + 286) & 0xFFFFFFFF), (($l3 - ((int)(($l3 !== 0)))) & 0xFFFFFFFF)))) & 0xFFFFFFFF) + 376) & 0xFFFFFFFF;
$t16 = ($l6 >= $l3);
if ($t16) { break 1; }
$t17 = __loadI32($l0 + 8);
$l1 = $t17;
__storeI32($l4 + 60, 0);
__storeI64($l4 + 52, 17179869184);
F123::run(($l4 + 16) & 0xFFFFFFFF, ($l4 + 52) & 0xFFFFFFFF);
$t18 = __loadI32($l4 + 20);
$l2 = $t18;
$t19 = __loadI32($l4 + 16);
$l5 = $t19;
do {
$t20 = ($l6 === 0);
if ($t20) { break 1; }
F24::run($l1, ($l6 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
F124::run(($l4 + 52) & 0xFFFFFFFF, $l3);
F123::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 52) & 0xFFFFFFFF);
$t21 = __loadI32($l4 + 12);
$l3 = $t21;
$t22 = __loadI32($l4 + 8);
$l1 = $t22;
do {
$t23 = ($l2 === 0);
if ($t23) { break 1; }
F24::run($l5, ($l2 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
__storeI32($l0 + 12, $l3);
__storeI32($l0 + 8, $l1);
} while (false);
$__bloodpdfWoff2G0 = ($l4 + 64) & 0xFFFFFFFF;
return;
} while (false);
$t24 = __loadI32($l4 + 60);
F7::run($l6, $t24);
throw new \RuntimeException('wasm trap: unreachable');
}
}
