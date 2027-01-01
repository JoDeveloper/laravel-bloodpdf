<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F248 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 592) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F249::run(($l5 + 24) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, 0, 0);
F373::run(($l5 + 8) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t0;
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t1;
F358::run(($l5 + 24) & 0xFFFFFFFF);
__storeF64($l0 + 8, $l7);
__storeF64($l0, $l6);
$__bloodpdfEngineG0 = ($l5 + 592) & 0xFFFFFFFF;
}
}
