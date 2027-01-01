<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1185 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
if (($addr = $l2 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1 = __loadI64((($l2 + 1960) & 0xFFFFFFFF));
if (($addr = $l2 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 3049) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = F1173::run($l1, $t0, $t1, $t2, $t3, 100.0);
$l3 = $t4;
if (($addr = $l2 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t5;
$t6 = F116::run($l1, $l3, $l4);
$l5 = $t6;
$t7 = F117::run($l1, $l3, $l4);
$l6 = $t7;
$t8 = F1725::run($l1, $l3, $l4);
__storeF64($l0 + 24, $t8);
__storeF64($l0 + 16, -$l6);
__storeF64($l0 + 8, $l5);
__storeF64($l0, $l4);
}
}
