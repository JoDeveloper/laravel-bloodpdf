<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1597 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t0;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t1;
$l6 = ($l5 & 0xFFFFFFFF);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = ($l4) ? $l2 : $t2;
$l3 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t3 = ($l1 !== $l3);
if ($t3) { break 1; }
$l3 = $l1;
break 3;
} while (false);
do {
$t4 = __loadI64((($l0 + 16) & 0xFFFFFFFF));
$l7 = $t4;
$t5 = __loadI64((($l0 + 8) & 0xFFFFFFFF));
$l2 = (int)(($l7 < -6917529027641081856));
$t6 = ((($l2) ? (((($l7 >> 56) & 255)) & 31) : $t5) !== $l5);
if ($t6) { break 1; }
$t7 = ($l5 === 0);
if ($t7) { break 3; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t9 = F21::run(($l2) ? $l0 : $t8, $l4, $l6);
$t10 = ($t9 === 0);
if ($t10) { break 3; }
} while (false);
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
$l0 = ($l0 + 48) & 0xFFFFFFFF;
continue 1;
}
} while (false);
return (int)((($l3 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)));
}
}
