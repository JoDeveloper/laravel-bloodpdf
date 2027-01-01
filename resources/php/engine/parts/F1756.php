<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1756 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
do {
do {
$l2 = \unpack('q', \pack('e', $l0))[1];
$t0 = __ltu64(-9218868437227405312, (__add64($l2, -9218868437227405312)));
if ($t0) { break 1; }
$t1 = (($l2 > -1)) ? $l0 : (NAN);
$l2 = $l2 & 9223372036854775807;
$l0 = (__ltu64(9218868437227405312, $l2)) ? $l0 : ((($l2 === 0)) ? (-INF) : $t1);
break 2;
} while (false);
F477::run(($l1 + 8) & 0xFFFFFFFF, $l0);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l0 = $t2;
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l0 = ($l0 * (0.693147175014019)) + (($t3 + $t4) + (($l0 * (5.545926273775592E-9)) + ($l0 * (2.3190468138462996E-17))));
} while (false);
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
return $l0;
}
}
