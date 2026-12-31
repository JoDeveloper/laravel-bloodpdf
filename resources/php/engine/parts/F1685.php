<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1685 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI64($l2 + 240, 0);
__storeI64($l2 + 232, 6);
__storeI32($l2 + 228, 0);
__storeI32($l2 + 224, 264973);
$l3 = 1;
do {
$t0 = F1682::run($l0, $l1, ($l2 + 224) & 0xFFFFFFFF);
$t1 = $t0 & 1;
if ($t1) { break 1; }
__storeI64($l2 + 216, 0);
__storeI64($l2 + 208, 8);
__storeI32($l2 + 204, 0);
__storeI32($l2 + 200, 272464);
$l3 = 1;
$t2 = F1682::run($l0, $l1, ($l2 + 200) & 0xFFFFFFFF);
$t3 = $t2 & 1;
if ($t3) { break 1; }
$l4 = 0;
__storeI64($l2 + 192, 0);
__storeI64($l2 + 184, 5);
$l3 = 0;
__storeI32($l2 + 180, 0);
__storeI32($l2 + 176, 263538);
$t4 = F1682::run($l0, $l1, ($l2 + 176) & 0xFFFFFFFF);
$t5 = (($t4 & 1) === 0);
if ($t5) { break 1; }
__storeI64($l2 + 168, 0);
$l5 = 4;
__storeI64($l2 + 160, 4);
$l3 = 0;
__storeI32($l2 + 156, 0);
__storeI32($l2 + 152, 270504);
F157::run(($l2 + 48) & 0xFFFFFFFF, $l0, $l1, ($l2 + 152) & 0xFFFFFFFF);
$l1 = 263469;
do {
$t6 = __loadI328U($l2 + 48);
$t7 = ($t6 !== 1);
if ($t7) { break 1; }
$t8 = __loadI64($l2 + 72);
$l4 = $t8;
$t9 = __loadI64($l2 + 64);
$l5 = $t9;
$t10 = __loadI32($l2 + 60);
$l3 = $t10;
$t11 = __loadI32($l2 + 56);
$l1 = $t11;
} while (false);
__storeI64($l2 + 136, $l5);
__storeI32($l2 + 132, $l3);
__storeI32($l2 + 128, $l1);
__storeI64($l2 + 144, $l4);
F59::run(($l2 + 24) & 0xFFFFFFFF, ($l2 + 128) & 0xFFFFFFFF);
$t12 = __loadI64($l2 + 40);
$l5 = $t12;
__storeI64($l2 + 120, $l5);
$t13 = __loadI64($l2 + 32);
__storeI64($l2 + 112, $t13);
$t14 = __loadI64($l2 + 24);
__storeI64($l2 + 104, $t14);
do {
$t15 = ($l4 < 1);
if ($t15) { break 1; }
F61::run(($l2 + 128) & 0xFFFFFFFF);
} while (false);
F60::run($l2, ($l2 + 104) & 0xFFFFFFFF);
$t16 = __loadI64($l2 + 16);
$l4 = $t16;
__storeI64($l2 + 264, $l4);
$t17 = __loadI64($l2 + 8);
__storeI64($l2 + 256, $t17);
$t18 = __loadI64($l2);
__storeI64($l2 + 248, $t18);
do {
$t19 = ($l5 < 1);
if ($t19) { break 1; }
F61::run(($l2 + 104) & 0xFFFFFFFF);
} while (false);
__storeI64($l2 + 96, 0);
__storeI64($l2 + 88, 46);
__storeI32($l2 + 84, 0);
__storeI32($l2 + 80, 294715);
$t20 = F1018::run(($l2 + 80) & 0xFFFFFFFF, ($l2 + 248) & 0xFFFFFFFF);
$l1 = $t20;
do {
$t21 = ($l4 < 1);
if ($t21) { break 1; }
F61::run(($l2 + 248) & 0xFFFFFFFF);
} while (false);
$l3 = $l1 ^ 1;
} while (false);
$__bloodpdfEngineG0 = ($l2 + 272) & 0xFFFFFFFF;
return $l3;
}
}
