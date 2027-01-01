<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1348 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2 = !__ltu64($l1, ((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t1));
if ($t2) { break 1; }
F158::run($l2, $l0, $l1);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t3;
$t4 = ($l0 < 33);
if ($t4) { break 1; }
do {
$l5 = ($l0 + 4294967263) & 0xFFFFFFFF;
$t5 = ($l5 > 30);
if ($t5) { break 1; }
$t6 = ((1 << ($l5 & 31)) & 0xFFFFFFFF) & 1174415617;
if ($t6) { break 2; }
} while (false);
$t7 = ($l0 === 93);
if ($t7) { break 1; }
$t8 = ($l0 === 160);
if ($t8) { break 1; }
$t9 = ($l0 === 8212);
if ($t9) { break 1; }
$t10 = ($l0 === 8288);
if ($t10) { break 1; }
$t11 = F162::run($l0);
$t12 = $t11 & 1;
if ($t12) { break 1; }
$t13 = F80::run($l0);
$l3 = $t13 ^ 1;
} while (false);
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l3;
}
}
