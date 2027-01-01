<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1790 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l11 = 0;
do {
if (($addr = $l1 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = (($l5 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
F48::run(1891069501, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l1 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t3 = __loadI32((($t2 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t4 = F1418::run($l0, $l1, $t3, $l6);
$l5 = $t4;
F98::run($l2, 1094001, 2);
if (($addr = $l3 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F1788::run($l0, $l1, $l2, $l7, $l8, $t5, 1, $l9, $l10);
F1422::run($l2, 1225128, $l5);
F98::run($l2, 1094864, 5);
F1789::run($l2, $l3);
if (($addr = $l3 + 520) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3 + 528) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t7;
F1431::run($l2, (($l11 === 0)) ? 1298688 : $t6, $l11, $l4);
F98::run($l2, 1094859, 4);
}
}
