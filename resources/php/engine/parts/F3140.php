<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F3140 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F3112::run($l0);
F3183::run(($l0 + 24) & 0xFFFFFFFF);
F3208::run(($l0 + 48) & 0xFFFFFFFF);
F284::run(($l0 + 72) & 0xFFFFFFFF);
F3092::run(($l0 + 96) & 0xFFFFFFFF);
F2843::run(($l0 + 120) & 0xFFFFFFFF);
F3092::run(($l0 + 144) & 0xFFFFFFFF);
do {
if (($addr = $l0 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 === 0);
if ($t1) { break 1; }
do {
if (($addr = $l0 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t2;
$t3 = ($l2 !== 0);
if ($t3) { break 1; }
$l3 = ($l0 + 168) & 0xFFFFFFFF;
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
break 2;
} while (false);
if (($addr = $l0 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F2349::run(($l1 + 24) & 0xFFFFFFFF, $t4, $l2, $l2, 16, 8, 1);
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t5;
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t6;
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 184, $t7);
__storeI64($l0 + 176, $l4);
__storeI32($l0 + 172, 0);
__storeI6432($l0 + 168, $l2);
} while (false);
do {
if (($addr = $l0 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t9 = ($t8 === 0);
if ($t9) { break 1; }
do {
if (($addr = $l0 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t10;
$t11 = ($l2 !== 0);
if ($t11) { break 1; }
$l0 = ($l0 + 192) & 0xFFFFFFFF;
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
if (($addr = $l0 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F2349::run($l1, $t12, $l2, $l2, 20, 4, 1);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t13;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t14;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 208, $t15);
__storeI64($l0 + 200, $l4);
__storeI32($l0 + 196, 0);
__storeI6432($l0 + 192, $l2);
} while (false);
$__bloodpdfEngineG0 = ($l1 + 48) & 0xFFFFFFFF;
}
}
