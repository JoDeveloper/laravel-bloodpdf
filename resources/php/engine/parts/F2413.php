<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2413 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l6 = ($__bloodpdfEngineG0 - 640) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
__storeI328($l6 + 424, 0);
__storeI328($l6 + 24, 0);
__storeI328($l6 + 344, 0);
__storeI328($l6 + 504, 0);
__storeI328($l6 + 184, 0);
__fill($__bloodpdfEngineM, ($l6 + 544) & 0xFFFFFFFF, 0, 48);
__storeI64($l6 + 624, 0);
__storeI32($l6 + 631, 0);
__storeI3216($l6 + 635, 0);
__storeI64($l6 + 592, 4607182418800017408);
__storeI328($l6 + 637, 0);
__storeI64($l6 + 616, 4607182418800017408);
__storeI64($l6 + 608, 4607182418800017408);
__storeI64($l6 + 600, 0);
__storeI32($l6 + 625, $l5);
__storeI328($l6 + 624, 1);
F75::run(($l6 + 8) & 0xFFFFFFFF, 0, 4, 0, 56, 2574626269);
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t0;
if (($addr = $l6 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
__storeF64($l5 + 16, $l2);
__storeF64($l5 + 8, $l1);
__storeI328($l5, 0);
__storeI328((($l5 + 224) & 0xFFFFFFFF), 3);
$l4 = $l2 + $l4;
__storeF64((($l5 + 184) & 0xFFFFFFFF), $l4);
__storeF64((($l5 + 176) & 0xFFFFFFFF), $l1);
__storeI328((($l5 + 168) & 0xFFFFFFFF), 1);
__storeF64((($l5 + 128) & 0xFFFFFFFF), $l4);
$l1 = $l1 + $l3;
__storeF64((($l5 + 120) & 0xFFFFFFFF), $l1);
__storeI328((($l5 + 112) & 0xFFFFFFFF), 1);
__storeF64((($l5 + 72) & 0xFFFFFFFF), $l2);
__storeF64((($l5 + 64) & 0xFFFFFFFF), $l1);
__storeI328((($l5 + 56) & 0xFFFFFFFF), 1);
__storeI64($l6 + 552, 5);
__storeI32($l6 + 548, 0);
__storeI64($l6 + 560, $l7);
__storeI32($l6 + 544, $l5);
F1397::run($l0, ($l6 + 24) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l6 + 640) & 0xFFFFFFFF;
}
}
