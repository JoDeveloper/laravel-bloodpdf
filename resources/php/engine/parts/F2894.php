<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2894 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F3151::run(($l0 + 80) & 0xFFFFFFFF);
F1510::run(($l0 + 104) & 0xFFFFFFFF);
F1510::run(($l0 + 128) & 0xFFFFFFFF);
F1510::run(($l0 + 152) & 0xFFFFFFFF);
F2484::run(($l0 + 176) & 0xFFFFFFFF);
do {
if (($addr = $l0 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 === 0);
if ($t1) { break 1; }
do {
if (($addr = $l0 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t2;
$t3 = ($l2 !== 0);
if ($t3) { break 1; }
$l3 = ($l0 + 200) & 0xFFFFFFFF;
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
break 2;
} while (false);
if (($addr = $l0 + 200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F2349::run(($l1 + 8) & 0xFFFFFFFF, $t4, $l2, $l2, 4, 1, 1);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t5;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t6;
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 216, $t7);
__storeI64($l0 + 208, $l4);
__storeI32($l0 + 204, 0);
__storeI6432($l0 + 200, $l2);
} while (false);
F500::run(($l0 + 224) & 0xFFFFFFFF);
F2842::run(($l0 + 248) & 0xFFFFFFFF);
F3250::run(($l0 + 272) & 0xFFFFFFFF);
F3250::run(($l0 + 296) & 0xFFFFFFFF);
F3251::run($l0);
F777::run(($l0 + 320) & 0xFFFFFFFF);
F3089::run(($l0 + 344) & 0xFFFFFFFF);
F3089::run(($l0 + 368) & 0xFFFFFFFF);
F73::run(($l0 + 392) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
}
}
