<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2767 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F2757::run(($l2 + 32) & 0xFFFFFFFF, $l0, $l0);
F2757::run(($l2 + 16) & 0xFFFFFFFF, $l1, $l1);
if (($addr = $l2 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l0 = $t0;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t1;
$l1 = $l0 + $l3;
if (($addr = $l2 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l4 = $t2;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
$l3 = $l3 - ($l1 - $l0);
$l0 = sqrt(($l1 + (($l4 + $l5) + $l3)));
F2757::run($l2, $l0, $l0);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t4;
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t5;
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
return $l0 + (__fdiv(((($l1 - $l7) + ($l4 - $l6)) + ($l5 + $l3)), ($l0 + $l0)));
}
}
