<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F743 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
do {
do {
do {
$t0 = __loadI328U($l1);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$l4 = ($l1 + 8) & 0xFFFFFFFF;
$l5 = 0;
$l6 = 0.0;
$t2 = __loadI328U((($l1 + 216) & 0xFFFFFFFF));
$t3 = $t2;
if ($t3 === 0) { break 3; } elseif ($t3 === 1) { break 2; } elseif ($t3 === 2) { break 2; } elseif ($t3 === 3) { break 2; } elseif ($t3 === 4) { break 3; } else { break 2; }
} while (false);
__storeI64($l0 + 88, 0);
__storeI64($l0 + 80, 4618441417868443648);
__storeI64($l0 + 96, 0);
__storeI64($l0 + 104, 0);
__storeI64($l0 + 120, 0);
__storeI64($l0 + 112, 4616189618054758400);
__storeI64($l0 + 128, 0);
__storeI64($l0 + 136, 0);
__storeI64($l0 + 16, 0);
__storeI328($l0 + 14, 1);
__storeI3216($l0 + 12, 258);
__storeI32($l0 + 8, 4287137928);
__storeI64($l0, 4602678819172646912);
__storeI64($l0 + 23, 0);
__storeI64($l0 + 32, 0);
__storeI64($l0 + 39, 0);
__storeI64($l0 + 55, 0);
__storeI64($l0 + 48, 0);
__storeI64($l0 + 64, 0);
__storeI32($l0 + 144, 0);
__storeI64($l0 + 72, 0);
return;
} while (false);
$l5 = 1;
$t4 = F255::run(($l1 + 200) & 0xFFFFFFFF, $l3);
$t5 = F152::run(0.0, $t4);
$l6 = $t5;
} while (false);
$t6 = F255::run($l4, $l3);
$t7 = F152::run(0.0, $t6);
$l7 = $t7;
$t8 = F255::run(($l1 + 32) & 0xFFFFFFFF, $l2);
$t9 = F152::run(0.0, $t8);
$l8 = $t9;
$t10 = F255::run(($l1 + 56) & 0xFFFFFFFF, $l3);
$t11 = F152::run(0.0, $t10);
$l3 = $t11;
$t12 = F255::run(($l1 + 80) & 0xFFFFFFFF, $l2);
$t13 = F152::run(0.0, $t12);
$l9 = $t13;
$t14 = F255::run(($l1 + 104) & 0xFFFFFFFF, $l2);
$t15 = F152::run(0.0, $t14);
$l10 = $t15;
$t16 = F255::run(($l1 + 128) & 0xFFFFFFFF, $l2);
$t17 = F152::run(0.0, $t16);
$l11 = $t17;
$t18 = F255::run(($l1 + 152) & 0xFFFFFFFF, $l2);
$t19 = F152::run(0.0, $t18);
$l12 = $t19;
$t20 = F255::run(($l1 + 176) & 0xFFFFFFFF, $l2);
$t21 = F152::run(0.0, $t20);
__storeF64($l0 + 136, $t21);
__storeF64($l0 + 128, $l12);
__storeF64($l0 + 120, $l11);
__storeF64($l0 + 112, $l10);
__storeF64($l0 + 104, $l9);
__storeF64($l0 + 96, $l3);
__storeF64($l0 + 88, $l8);
__storeF64($l0 + 80, $l7);
$t22 = __loadI64($l1 + 248);
__storeI64($l0, $t22);
$t23 = __loadI64($l1 + 256);
__storeI64($l0 + 8, $t23);
$t24 = __loadI64($l1 + 264);
__storeI64($l0 + 16, $t24);
$t25 = __loadI64($l1 + 272);
__storeI64($l0 + 24, $t25);
$t26 = __loadI64($l1 + 280);
__storeI64($l0 + 32, $t26);
$t27 = __loadI64($l1 + 288);
__storeI64($l0 + 40, $t27);
$t28 = __loadI32($l1 + 312);
__storeI32($l0 + 144, $t28);
__storeF64($l0 + 72, $l6);
__storeI64($l0 + 64, $l5);
$t29 = __loadI64($l1 + 304);
__storeI64($l0 + 56, $t29);
$t30 = __loadI64($l1 + 296);
__storeI64($l0 + 48, $t30);
}
}
