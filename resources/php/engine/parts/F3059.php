<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F3059 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F500::run(($l0 + 48) & 0xFFFFFFFF);
F3058::run(($l0 + 72) & 0xFFFFFFFF);
F500::run(($l0 + 96) & 0xFFFFFFFF);
F500::run(($l0 + 120) & 0xFFFFFFFF);
F500::run(($l0 + 144) & 0xFFFFFFFF);
F500::run(($l0 + 168) & 0xFFFFFFFF);
F500::run(($l0 + 192) & 0xFFFFFFFF);
F500::run(($l0 + 216) & 0xFFFFFFFF);
do {
if (($addr = $l0 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 === 0);
if ($t1) { break 1; }
do {
if (($addr = $l0 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t2;
$t3 = ($l2 !== 0);
if ($t3) { break 1; }
$l0 = ($l0 + 240) & 0xFFFFFFFF;
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
if (($addr = $l0 + 240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F2349::run(($l1 + 8) & 0xFFFFFFFF, $t4, $l2, $l2, 48, 8, 1);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t5;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t6;
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 256, $t7);
__storeI64($l0 + 248, $l3);
__storeI32($l0 + 244, 0);
__storeI6432($l0 + 240, $l2);
} while (false);
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
}
}
