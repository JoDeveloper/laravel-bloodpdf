<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2221 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l7 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
do {
$t0 = (($l1 & 1) === 0);
if ($t0) { break 1; }
F1982::run($l7, $l0, $l2, $l5, $l6);
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (($t2 === 0)) ? (0.0) : $t1;
break 2;
} while (false);
$t3 = F2041::run($l0, 0.0);
$l6 = $l3 + ($l4 * $t3);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 16) & 0xFFFFFFFF;
return $l6;
}
}
