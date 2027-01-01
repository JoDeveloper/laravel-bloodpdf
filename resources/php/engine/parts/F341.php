<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F341 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t0;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = (($l2 < -6917529027641081856)) ? (((($l2 >> 56) & 255)) & 31) : $t1;
$t2 = ($l3 !== 0);
if ($t2) { break 1; }
$s0 = 1;
return $s0;
} while (false);
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t3;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = (($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t4;
$t5 = !(($l5 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
$s0 = 0;
return $s0;
} while (false);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = (($l2 < -6917529027641081856)) ? $l1 : $t6;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = (($l4 < -6917529027641081856)) ? $l0 : $t7;
do {
$t8 = ($l3 !== $l5);
if ($t8) { break 1; }
$t9 = F21::run($l0, $l1, ($l3 & 0xFFFFFFFF));
$s0 = (int)(($t9 === 0));
return $s0;
} while (false);
$t10 = F2584::run($l0, $l5, $l1, $l3);
return (int)((($t10 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)));
}
}
