<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F864 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
do {
do {
$t0 = ($l1 === $l3);
if ($t0) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l3 = (\is_int($v64 = $l1 + 1) ? $v64 : __add64($l1, 1));
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$t1 = (((int)(($l3 === 0))) === 0);
if ($t1) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$l4 = 0;
$l6 = ($l0 + $l5) & 0xFFFFFFFF;
$t2 = __loadI64((($l6 + 16) & 0xFFFFFFFF));
$l1 = $t2;
$t3 = __loadI64((($l6 + 8) & 0xFFFFFFFF));
$l7 = (int)(($l1 < -6917529027641081856));
$l1 = ($l7) ? (((($l1 >> 56) & 255)) & 31) : $t3;
$l8 = ($l2 + $l5) & 0xFFFFFFFF;
$t4 = __loadI64((($l8 + 16) & 0xFFFFFFFF));
$l9 = $t4;
$t5 = __loadI64((($l8 + 8) & 0xFFFFFFFF));
$l10 = (int)(($l9 < -6917529027641081856));
$t6 = ($l1 !== (($l10) ? (((($l9 >> 56) & 255)) & 31) : $t5));
if ($t6) { break 2; }
do {
$t7 = ($l1 === 0);
if ($t7) { break 1; }
if (($addr = $l6) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t10 = F21::run(($l7) ? $l6 : $t8, ($l10) ? $l8 : $t9, ($l1 & 0xFFFFFFFF));
$t11 = $t10;
if ($t11) { break 3; }
} while (false);
$l5 = ($l5 + 32) & 0xFFFFFFFF;
$t12 = __loadI32((($l6 + 24) & 0xFFFFFFFF));
$t13 = __loadI32((($l8 + 24) & 0xFFFFFFFF));
$t14 = ($t12 === $t13);
if ($t14) { continue 1; }
break;
}
} while (false);
return $l4;
}
}
