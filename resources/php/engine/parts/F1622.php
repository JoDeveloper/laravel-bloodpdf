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
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = (int)(($l2 < -6917529027641081856));
$l2 = ($l3) ? (((($l2 >> 56) & 255)) & 31) : $t1;
if ((($l2 === 0))) { goto B8; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = ($l3) ? $l0 : $t3;
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\ord($__bloodpdfEngineM[$addr])) < 33))) { goto B8; }
if ((((namespace\__loadI328U((((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF))) < 33))) { goto B8; }
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l2 === 0))) === 0))) { goto B31; }
$s0 = 1;
return $s0;
B31:
$l1 = 0;
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (\ord($__bloodpdfEngineM[$addr]));
if (((((($l4 + 4294967169) & 0xFFFFFFFF) & 255) < 161))) { goto B8; }
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l4 = (int)((($l4 & 255) === 32));
$l5 = $l3 & $l4;
$l3 = $l4;
if ((($l5 === 0))) { continue 1; }
break;
}
B8:
return $l1;
}
}
