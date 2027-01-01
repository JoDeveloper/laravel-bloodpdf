<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1622 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = 0;
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t0;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = (int)(($l2 < -6917529027641081856));
$l2 = ($l3) ? (((($l2 >> 56) & 255)) & 31) : $t1;
$t2 = ($l2 === 0);
if ($t2) { break 1; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = ($l3) ? $l0 : $t3;
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = ($t4 < 33);
if ($t5) { break 1; }
$t6 = __loadI328U((((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF));
$t7 = ($t6 < 33);
if ($t7) { break 1; }
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t8 = (((int)(($l2 === 0))) === 0);
if ($t8) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$l1 = 0;
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t9;
$t10 = (((($l4 + 4294967169) & 0xFFFFFFFF) & 255) < 161);
if ($t10) { break 2; }
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l4 = (int)((($l4 & 255) === 32));
$l5 = $l3 & $l4;
$l3 = $l4;
$t11 = ($l5 === 0);
if ($t11) { continue 1; }
break;
}
} while (false);
return $l1;
}
}
