<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1596 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
do {
do {
do {
$t0 = $l4 & 255;
if ($t0 === 0) { break 1; } elseif ($t0 === 1) { break 2; } elseif ($t0 === 2) { break 3; } elseif ($t0 === 3) { break 4; } else { break 1; }
} while (false);
$t1 = __loadI64($l1 + 24);
__storeI64($l0 + 24, $t1);
$t2 = __loadI64($l1 + 16);
__storeI64($l0 + 16, $t2);
$t3 = __loadI64($l1 + 8);
__storeI64($l0 + 8, $t3);
$t4 = __loadI64($l1);
__storeI64($l0, $t4);
__copy($__bloodpdfEngineM, ($l0 + 32) & 0xFFFFFFFF, $l3, 64);
break 4;
} while (false);
$l2 = ($l2 + 64) & 0xFFFFFFFF;
F1242::run(($l5 + 64) & 0xFFFFFFFF, $l1, $l2);
F1243::run($l5, $l3, $l2);
$t5 = __loadI64($l5 + 88);
__storeI64($l0 + 24, $t5);
$t6 = __loadI64($l5 + 80);
__storeI64($l0 + 16, $t6);
$t7 = __loadI64($l5 + 72);
__storeI64($l0 + 8, $t7);
$t8 = __loadI64($l5 + 64);
__storeI64($l0, $t8);
__copy($__bloodpdfEngineM, ($l0 + 32) & 0xFFFFFFFF, $l5, 64);
break 3;
} while (false);
$l4 = ($l2 + 64) & 0xFFFFFFFF;
F1242::run(($l5 + 160) & 0xFFFFFFFF, $l1, $l4);
F1243::run(($l5 + 96) & 0xFFFFFFFF, $l3, $l4);
$l1 = ($l2 + 32) & 0xFFFFFFFF;
F1242::run(($l5 + 64) & 0xFFFFFFFF, ($l5 + 160) & 0xFFFFFFFF, $l1);
F1243::run($l5, ($l5 + 96) & 0xFFFFFFFF, $l1);
$t9 = __loadI64($l5 + 88);
__storeI64($l0 + 24, $t9);
$t10 = __loadI64($l5 + 80);
__storeI64($l0 + 16, $t10);
$t11 = __loadI64($l5 + 72);
__storeI64($l0 + 8, $t11);
$t12 = __loadI64($l5 + 64);
__storeI64($l0, $t12);
__copy($__bloodpdfEngineM, ($l0 + 32) & 0xFFFFFFFF, $l5, 64);
break 2;
} while (false);
$t13 = __loadF64($l1 + 16);
$l6 = $t13;
$t14 = __loadF64($l1 + 24);
$l7 = $t14;
$t15 = __loadF64($l1);
$l8 = $t15;
$t16 = __loadF64($l1 + 8);
$l9 = $t16;
$t17 = __loadF64($l2 + 24);
$l10 = $t17;
$t18 = __loadF64($l2);
$l11 = $t18;
$t19 = __loadF64($l2 + 8);
$l12 = $t19;
$t20 = __loadF64($l2 + 16);
$l13 = $t20;
F1244::run($l5, $l3, ($l10 + (($l11 + $l12) + $l13)) * (0.25));
__storeF64($l0 + 8, $l9 - $l11);
__storeF64($l0, $l8 - $l10);
$l11 = $l13 + ($l11 + $l7);
__storeF64($l0 + 24, (($l11 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l11))[1]) & 9223372036854775807))) ? (0.0) : $l11) : (0.0));
$l10 = $l12 + ($l10 + $l6);
__storeF64($l0 + 16, (($l10 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l10))[1]) & 9223372036854775807))) ? (0.0) : $l10) : (0.0));
__copy($__bloodpdfEngineM, ($l0 + 32) & 0xFFFFFFFF, $l5, 64);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 192) & 0xFFFFFFFF;
}
}
