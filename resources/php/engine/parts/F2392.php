<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2392 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l5 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
$t0 = F1393::run($l1);
$t1 = $t0 & 1;
if ($t1) { break 1; }
$l2 = ($l0 + 8) & 0xFFFFFFFF;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 16, $t2);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2 + 8, $t3);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l2, $t4);
do {
do {
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t5;
$t6 = ($l6 > 0);
if ($t6) { break 1; }
$t7 = ($l6 !== -5764607523034234880);
if ($t7) { break 2; }
} while (false);
F73::run($l2);
} while (false);
__storeI328($l0, 1);
break 2;
} while (false);
__storeI64($l5 + 72, 0);
__storeI64($l5 + 64, 0);
__storeI64($l5 + 56, 0);
__storeI328($l5 + 24, 0);
__storeI32($l5 + 16, 0);
__storeI328($l5 + 20, 0);
__storeI64($l5 + 8, 0);
if (($addr = $l2 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t9;
F1824::run($l0, $l1, 1298688, 0, (($l6 === 0)) ? 1298688 : $t8, $l6, $l3, $l4, ($l5 + 56) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF, ($l5 + 8) & 0xFFFFFFFF, 0);
do {
if (($addr = $l5 + 24) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$t11 = ($t10 !== 1);
if ($t11) { break 1; }
F1024::run(($l5 + 24) & 0xFFFFFFFF);
} while (false);
F344::run(0, 0, 0);
F344::run(0, 0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 80) & 0xFFFFFFFF;
}
}
