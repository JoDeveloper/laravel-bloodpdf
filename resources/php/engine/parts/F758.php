<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F758 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0;
$l7 = ($__bloodpdfEngineG0 - 432) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$t0 = F70::run($l5);
$l5 = $t0;
__storeI32($l0 + 656, $l5);
__fill($__bloodpdfEngineM, ($l7 + 160) & 0xFFFFFFFF, 0, 232);
__storeI64($l7 + 176, 4607182418800017408);
__storeI64($l7 + 152, 4607182418800017408);
__fill($__bloodpdfEngineM, ($l7 + 392) & 0xFFFFFFFF, 0, 36);
__storeI328($l7 + 427, 1);
if (($addr = $l1 + 852) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 420, $t1);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2;
F97::run(($l7 + 128) & 0xFFFFFFFF, __add64(((\is_int($v64 = $l8 * 48) ? $v64 : __mul64($l8, 48))), 64));
__fill($__bloodpdfEngineM, ($l7 + 64) & 0xFFFFFFFF, 0, 59);
$l0 = ($l1 + 280) & 0xFFFFFFFF;
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = (($l8 === 0)) ? 1298688 : $t3;
F1117::run($l0, ($l7 + 152) & 0xFFFFFFFF, ($l7 + 128) & 0xFFFFFFFF, ($l7 + 64) & 0xFFFFFFFF, $l9, $l8, 0, $l8, $l2, $l3, 1298688, 0, 1298688, 0, 1298688, 0, 1298688, 0, 1298688, 0, $l6, 0, $l5);
F1118::run(0, 0, 0);
F1119::run(($l7 + 64) & 0xFFFFFFFF, ($l7 + 128) & 0xFFFFFFFF);
F721::run(($l7 + 64) & 0xFFFFFFFF);
F1120::run(($l7 + 32) & 0xFFFFFFFF, $l9, $l8, 0, $l8, $l2, $l3);
if (($addr = $l7 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t4;
if (($addr = $l7 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t5;
if (($addr = $l7 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t6;
if (($addr = $l7 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t7;
F452::run($l4, 0);
F97::run(($l7 + 8) & 0xFFFFFFFF, 256);
F1121::run(($l7 + 8) & 0xFFFFFFFF, $l11, $l10, $l2, $l3);
F98::run(($l7 + 8) & 0xFFFFFFFF, 1091962, 12);
F1122::run($l0, ($l7 + 8) & 0xFFFFFFFF, 1298688, 0, 1298688, 0, 1298688, 0, 1298688, 0, ($l7 + 152) & 0xFFFFFFFF);
F1123::run(($l7 + 152) & 0xFFFFFFFF);
if (($addr = $l7 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t8;
if (($addr = $l7 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t9;
if (($addr = $l7 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t10;
if (($addr = $l7 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t11;
if (($addr = $l7 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t12;
$t13 = F1124::run($l0, (($l12 === 0)) ? 1298688 : $l5, $l12, (($l13 === 0)) ? 1298688 : $l9, $l13, $l6);
$l4 = $t13;
do {
$t14 = ($l8 === 0);
if ($t14) { break 1; }
F85::run($l9);
} while (false);
do {
if (($addr = $l7 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t16 = ($t15 === 0);
if ($t16) { break 1; }
F85::run($l5);
} while (false);
if (($addr = $l1 + 176) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t17;
$t18 = F74::run(($l1 + 168) & 0xFFFFFFFF, 4, 3317547971);
__storeI32($t18, $l4);
F1125::run($l1);
$__bloodpdfEngineG0 = ($l7 + 432) & 0xFFFFFFFF;
return $l6;
}
}
