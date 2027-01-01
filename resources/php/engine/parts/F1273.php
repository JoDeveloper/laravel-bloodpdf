<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1273 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t0;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = (int)(($l2 < -6917529027641081856));
$l4 = ($l3) ? (((($l2 >> 56) & 255)) & 31) : $t1;
$l2 = $l4;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($l3) ? $l0 : $t2;
$l0 = $l5;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = 0;
$t3 = ($l2 === 0);
if ($t3) { break 2; }
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t4;
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$t5 = ($l3 <= 215);
if ($t5) { continue 1; }
break;
}
__storeI64($l1 + 24, 0);
__storeI64($l1 + 16, $l4);
__storeI32($l1 + 8, $l5);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = F719::run(($l1 + 8) & 0xFFFFFFFF);
$l0 = $t6;
$t7 = ((($l0 + 4294959062) & 0xFFFFFFFF) < 5);
if ($t7) { break 2; }
$t8 = ((($l0 + 4294959002) & 0xFFFFFFFF) < 4);
if ($t8) { break 2; }
$t9 = ((($l0 + 4294959090) & 0xFFFFFFFF) < 2);
if ($t9) { break 2; }
$t10 = ($l0 === 1564);
if ($t10) { break 2; }
$t11 = ($l0 !== 1114112);
if ($t11) { continue 1; }
break 3;
}
} while (false);
$l6 = 1;
} while (false);
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
return $l6;
}
}
