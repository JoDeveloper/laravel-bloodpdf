<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1588 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l2 = ($__bloodpdfEngineG0 - 3136) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F842::run(($l2 + 8) & 0xFFFFFFFF);
if (($addr = $l1 + 552) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l2 + 2816, $t0);
if (($addr = $l1 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l2 + 2824, $t1);
if (($addr = $l1 + 601) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l2 + 3058, $t2);
if (($addr = $l1 + 599) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
__storeI3216($l2 + 3110, $t3);
if (($addr = $l1 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l2 + 2832, $t4);
if (($addr = $l1 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l2 + 2840, $t5);
if (($addr = $l1 + 596) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l2 + 3060, $t6);
if (($addr = $l1 + 603) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l2 + 3063, $t7);
if (($addr = $l1 + 604) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
__storeI328($l2 + 3061, $t8);
__copy($__bloodpdfEngineM, $l0, ($l2 + 8) & 0xFFFFFFFF, 3128);
$__bloodpdfEngineG0 = ($l2 + 3136) & 0xFFFFFFFF;
}
}
