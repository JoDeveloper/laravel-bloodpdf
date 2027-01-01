<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2438 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l6 = ($__bloodpdfEngineG0 - 640) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
__storeI328($l6 + 424, 0);
__storeI328($l6 + 24, 0);
__storeI328($l6 + 344, 0);
__storeI328($l6 + 504, 0);
__storeI328($l6 + 184, 0);
__fill($__bloodpdfEngineM, ($l6 + 544) & 0xFFFFFFFF, 0, 48);
__storeI32($l6 + 631, 0);
__storeI64($l6 + 624, 0);
__storeI3216($l6 + 635, 0);
__storeI64($l6 + 592, 4607182418800017408);
__storeI328($l6 + 637, 0);
__storeI64($l6 + 616, 4607182418800017408);
__storeI64($l6 + 608, 4607182418800017408);
__storeI64($l6 + 600, 0);
F75::run(($l6 + 8) & 0xFFFFFFFF, 0, 3, 0, 56, 3392770403);
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t0;
if (($addr = $l6 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1;
__storeF64($l8 + 16, $l2 - $l3);
__storeF64($l8 + 8, $l1);
__storeI328($l8, 0);
__storeF64((($l8 + 184) & 0xFFFFFFFF), $l2);
__storeF64((($l8 + 176) & 0xFFFFFFFF), $l1 - $l4);
__storeI328((($l8 + 168) & 0xFFFFFFFF), 1);
__storeF64((($l8 + 128) & 0xFFFFFFFF), $l2 - $l4);
__storeF64((($l8 + 120) & 0xFFFFFFFF), $l1);
__storeI328((($l8 + 112) & 0xFFFFFFFF), 0);
__storeF64((($l8 + 72) & 0xFFFFFFFF), $l2);
__storeF64((($l8 + 64) & 0xFFFFFFFF), $l1 - $l3);
__storeI328((($l8 + 56) & 0xFFFFFFFF), 1);
__storeI32($l6 + 630, $l5);
__storeI328($l6 + 629, 1);
__storeI64($l6 + 552, 4);
__storeI32($l6 + 548, 0);
__storeI64($l6 + 560, $l7);
__storeI32($l6 + 544, $l8);
__storeI64($l6 + 592, 4562254508917369340);
F1397::run($l0, ($l6 + 24) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l6 + 640) & 0xFFFFFFFF;
}
}
