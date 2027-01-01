<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1673 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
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
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t3;
$l4 = $l3 * (1.4426950407214463);
$l5 = $l0 + $l4;
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t4;
$l0 = $l5 + ((($l6 * (1.4426950407214463)) + (($l6 + $l3) * (1.6751713164886512E-10))) + ($l4 + ($l0 - $l5)));
} while (false);
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
return $l0;
}
}
