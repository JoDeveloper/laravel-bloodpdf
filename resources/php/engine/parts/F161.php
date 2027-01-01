<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F161 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$l2 = 0;
do {
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = $t0;
if ($t1) { break 1; }
$t2 = __loadI64((($l0 + 24) & 0xFFFFFFFF));
$l3 = $t2;
$t3 = __loadI64((($l0 + 16) & 0xFFFFFFFF));
$t4 = (((($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $t3) === 0);
if ($t4) { break 1; }
F158::run($l1, ($l0 + 8) & 0xFFFFFFFF, 0);
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t5;
$t6 = ($l0 === 0);
if ($t6) { break 1; }
$t7 = F159::run($l0);
$t8 = (($t7 & 1) === 0);
if ($t8) { break 1; }
$t9 = F162::run($l0);
$l2 = $t9 ^ 1;
} while (false);
$__bloodpdfEngineG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l2;
}
}
