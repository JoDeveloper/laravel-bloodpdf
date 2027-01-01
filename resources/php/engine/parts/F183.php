<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F183 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
$l4 = 0;
do {
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = ($t0 !== 2);
if ($t1) { break 1; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t2;
if (($addr = $l1 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t4;
__storeI64($l2 + 224, 0);
__storeI64($l2 + 232, 0);
do {
do {
do {
do {
do {
$l6 = (int)(($l4 < -6917529027641081856));
$l1 = ($l6) ? (($l1 + 8) & 0xFFFFFFFF) : $l5;
$l3 = ($l6) ? (((($l4 >> 56) & 255)) & 31) : $l3;
$t5 = F2612::run($l1, $l3, 0, ($l2 + 232) & 0xFFFFFFFF);
$l7 = $t5;
$t6 = ($l7 === 0);
if ($t6) { break 1; }
if (($addr = $l2 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t7;
break 2;
} while (false);
F2613::run(($l2 + 144) & 0xFFFFFFFF, $l1, $l3, ($l2 + 224) & 0xFFFFFFFF);
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t8;
if (($addr = $l2 + 144) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$t10 = $t9;
if ($t10) { break 2; }
if (($addr = $l2 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t11;
} while (false);
F176::run(($l2 + 144) & 0xFFFFFFFF, $l1, $l3, $l7);
if (($addr = $l2 + 144) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$t13 = $t12;
if ($t13) { break 2; }
$l3 = 1;
break 4;
} while (false);
__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, ($l2 + 160) & 0xFFFFFFFF, 64);
break 2;
} while (false);
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t14;
__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, ($l2 + 160) & 0xFFFFFFFF, 64);
} while (false);
__storeI64($l2 + 72, $l4);
__copy($__bloodpdfEngineM, ($l2 + 80) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF, 64);
F181::run(($l2 + 72) & 0xFFFFFFFF);
$l3 = 0;
$l4 = 0;
} while (false);
__storeI64($l0 + 8, $l4);
__storeI64($l0, $l3);
$__bloodpdfEngineG0 = ($l2 + 240) & 0xFFFFFFFF;
}
}
