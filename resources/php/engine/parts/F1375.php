<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1375 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if (($addr = $l2 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1 = __loadI64((($l2 + 1960) & 0xFFFFFFFF));
if (($addr = $l2 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 3049) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2 + 2960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t5 = F1173::run($l1, $t0, $t1, $t2, $t3, $t4);
$l6 = $t5;
F1205::run(($l5 + 8) & 0xFFFFFFFF, $l2);
if (($addr = $l2 + 2808) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t6;
$t7 = F116::run($l1, $l6, $l7);
$t8 = F117::run($l1, $l6, $l7);
$t9 = F1174::run($l1, $l6, $l2);
F1191::run($l0, $l3, ($l5 + 8) & 0xFFFFFFFF, $l6, 0.0, $t7, -$t8, $t9, $l4);
$__bloodpdfEngineG0 = ($l5 + 80) & 0xFFFFFFFF;
}
}
