<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2715 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l5 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$t0 = F2717::run($l1, $l2, $l3);
$l6 = $t0;
do {
do {
$t1 = $l4 & 255;
if ($t1) { break 1; }
$t2 = ($l6 !== $l3);
if ($t2) { break 1; }
$l3 = (($l3 === $l2)) ? 1 : 2;
$l6 = 0;
break 2;
} while (false);
do {
$t3 = !(($l6 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
$t4 = __loadI328U((($l1 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t5 = (($t4 & 223) !== 69);
if ($t5) { break 1; }
F2716::run($l5, $l1, $l2, $l6);
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t6;
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t7;
break 2;
} while (false);
$l3 = 0;
} while (false);
__storeI64($l0, $l3);
__storeI64($l0 + 8, $l6);
$__bloodpdfEngineG0 = ($l5 + 16) & 0xFFFFFFFF;
}
}
