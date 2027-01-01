<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F340 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l3 = 0;
do {
do {
$t0 = (((($l2 < -6917529027641081856)) ? (((($l2 >> 56) & 255)) & 31) : $l1) === 0);
if ($t0) { break 1; }
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t2 = (((int)(($t1 > (0.0)))) === 0);
if ($t2) { break 1; }
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t4 = (((int)(($t3 > (0.0)))) === 0);
if ($t4) { break 1; }
if (($addr = $l0 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$l4 = (($t5 + 4294967295) & 0xFFFFFFFF) & 255;
$t6 = ($l4 >= 13);
if ($t6) { break 2; }
$l3 = 1;
$t7 = (((6149 >> ($l4 & 31)) & 1) === 0);
if ($t7) { break 2; }
} while (false);
$s0 = $l3;
return $s0;
} while (false);
$t8 = __loadI64((($l0 + 40) & 0xFFFFFFFF));
return (int)(($t8 === 0));
}
}
