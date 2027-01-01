<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1369 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
do {
do {
if (($addr = $l1 + 3049) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t0;
$t1 = ($l2 !== 2);
if ($t1) { break 1; }
$l3 = 0;
if (($addr = $l1 + 2952) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t3 = ($t2 < (0.0));
if ($t3) { break 2; }
} while (false);
$l3 = $l2;
} while (false);
if (($addr = $l1 + 1952) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t5 = __loadI64((($l1 + 1960) & 0xFFFFFFFF));
if (($addr = $l1 + 3012) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 2960) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t8 = F1173::run($l0, $t4, $t5, $t6, $l3, $t7);
return $t8;
}
}
