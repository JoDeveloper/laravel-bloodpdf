<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1459 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
F1119::run($l3, $l2);
do {
do {
do {
do {
$t0 = F1419::run($l5);
$t1 = $t0 & 1;
if ($t1) { break 1; }
$t2 = (($l11 & 255) === 0);
if ($t2) { break 2; }
} while (false);
F98::run($l2, 1094001, 2);
F1420::run($l2, $l4, $l5, $l6, $l13);
F98::run($l2, 1094034, 4);
F1421::run($l2, $l8, $l9);
do {
if (($addr = $l10) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
F1430::run($l2, ($l10 + 8) & 0xFFFFFFFF);
} while (false);
$t5 = (($l11 & 255) === 0);
if ($t5) { break 2; }
F1422::run($l2, 1221376, $l12);
F98::run($l2, 1094834, 6);
return;
} while (false);
if (($addr = $l1 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t7 = !(($l7 ^ \PHP_INT_MIN) < ($t6 ^ \PHP_INT_MIN));
if ($t7) { break 2; }
if (($addr = $l1 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t9 = __loadI32((($t8 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t10 = F1418::run($l0, $l1, $t9, $l10);
$l1 = $t10;
F98::run($l2, 1094001, 2);
F1421::run($l2, $l8, $l9);
F1422::run($l2, 1220912, $l1);
F98::run($l2, 1094004, 5);
F1420::run($l2, $l4, $l5, $l6, 8);
F98::run($l2, 1094848, 4);
F721::run($l3);
__fill($__bloodpdfEngineM, $l3, 0, 59);
return;
} while (false);
F1475::run($l2, $l7);
return;
} while (false);
F48::run(772308759, 12);
throw new \RuntimeException('wasm trap: unreachable');
}
}
