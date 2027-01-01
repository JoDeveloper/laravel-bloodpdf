<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F165 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l8 = 0.0;
$l9 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
do {
$l2 = $l2 & 1;
$t0 = ($l2 === 0);
if ($t0) { break 1; }
if (($addr = $l1 + 288) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t1;
if (($addr = $l1 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2;
} while (false);
__storeI32($l0 + 104, $l3);
__storeF64($l0 + 80, $l7);
__storeF64($l0 + 24, $l9);
__storeF64($l0 + 16, $l8);
__storeF64($l0 + 8, $l6);
__storeF64($l0, $l5);
__storeI328($l0 + 120, $l2);
__storeI328($l0 + 121, $l4 & 1);
if (($addr = $l1 + 328) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 108, $t3);
if (($addr = $l1 + 332) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 112, $t4);
if (($addr = $l1 + 304) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 96, $t5);
if (($addr = $l1 + 296) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 88, $t6);
if (($addr = $l1 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 72, $t7);
if (($addr = $l1 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 64, $t8);
if (($addr = $l1 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 56, $t9);
if (($addr = $l1 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 48, $t10);
if (($addr = $l1 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t11;
__storeF64($l0 + 32, $l8);
if (($addr = $l1 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t12;
__storeF64($l0 + 40, (($l9 > (0.0))) ? $l9 : $l8);
}
}
