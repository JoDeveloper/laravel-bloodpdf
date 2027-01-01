<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F756 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l10 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
__storeI64($l10 + 56, 0);
__storeI64($l10 + 48, 0);
__storeI64($l10 + 40, 0);
F75::run($l10, 0, 0, 0, 104, 2349545625);
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t0;
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t1;
__copy($__bloodpdfEngineM, $l12, $l1, 104);
__storeI64($l10 + 32, $l11);
__storeI64($l10 + 24, 1);
__storeI32($l10 + 20, 0);
__storeI32($l10 + 16, $l12);
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t3;
F1702::run(($l10 + 40) & 0xFFFFFFFF, ($l10 + 16) & 0xFFFFFFFF, $l2, $l3, (($l11 === 0)) ? 1298688 : $t2, $l11, $l4, $l6, 0);
F1827::run($l0, ($l10 + 40) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9);
if (($addr = $l10 + 40) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l10 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l10 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2358::run($t4, $t5, $t6);
$__bloodpdfEngineG0 = ($l10 + 64) & 0xFFFFFFFF;
}
}
