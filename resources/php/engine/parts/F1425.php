<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1425 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l20 = 0;
$l20 = ($__bloodpdfEngineG0 - 448) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l20;
__fill($__bloodpdfEngineM, ($l20 + 176) & 0xFFFFFFFF, 0, 232);
__storeI64($l20 + 192, 4607182418800017408);
__storeI64($l20 + 168, 4607182418800017408);
__fill($__bloodpdfEngineM, ($l20 + 408) & 0xFFFFFFFF, 0, 36);
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l20 + 432, $t0);
__storeI328($l20 + 443, 1);
F97::run(($l20 + 144) & 0xFFFFFFFF, __add64(($l3 << (6 & 63)), 64));
__fill($__bloodpdfEngineM, ($l20 + 80) & 0xFFFFFFFF, 0, 59);
F1117::run($l0, ($l20 + 168) & 0xFFFFFFFF, ($l20 + 144) & 0xFFFFFFFF, ($l20 + 80) & 0xFFFFFFFF, $l2, $l3, 0, $l3, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, ($l18 + 1) & 0xFFFFFFFF, $l19);
F1119::run(($l20 + 80) & 0xFFFFFFFF, ($l20 + 144) & 0xFFFFFFFF);
F721::run(($l20 + 80) & 0xFFFFFFFF);
F97::run(($l20 + 56) & 0xFFFFFFFF, 256);
F1121::run(($l20 + 56) & 0xFFFFFFFF, 0.0, 0.0, $l5, $l6);
F98::run(($l20 + 56) & 0xFFFFFFFF, 1091904, 70);
F1122::run($l0, ($l20 + 56) & 0xFFFFFFFF, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, ($l20 + 168) & 0xFFFFFFFF);
F1123::run(($l20 + 168) & 0xFFFFFFFF);
if (($addr = $l20 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t1;
if (($addr = $l20 + 56) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t2;
if (($addr = $l20 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l16 = $t3;
if (($addr = $l20 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t4;
if (($addr = $l20 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t5;
$t6 = F1124::run($l0, (($l16 === 0)) ? 1298688 : $l15, $l16, (($l14 === 0)) ? 1298688 : $l13, $l14, $l17);
$l17 = $t6;
do {
$t7 = ($l3 === 0);
if ($t7) { break 1; }
F85::run($l13);
} while (false);
do {
if (($addr = $l20 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t9 = ($t8 === 0);
if ($t9) { break 1; }
F85::run($l15);
} while (false);
F97::run(($l20 + 32) & 0xFFFFFFFF, 128);
__storeI64($l20 + 24, 0);
__storeI32($l20 + 12, 0);
$l15 = $l4 & 1;
__storeI64($l20 + 16, ($l15) ? 55 : 72);
__storeI32($l20 + 8, ($l15) ? 1093270 : 1093326);
F904::run(($l20 + 32) & 0xFFFFFFFF, ($l20 + 8) & 0xFFFFFFFF, $l17);
F98::run(($l20 + 32) & 0xFFFFFFFF, 1068013, 6);
$t10 = F903::run($l0, ($l20 + 32) & 0xFFFFFFFF);
$t11 = F1404::run($l1, $t10);
$l0 = $t11;
$__bloodpdfEngineG0 = ($l20 + 448) & 0xFFFFFFFF;
return $l0;
}
}
