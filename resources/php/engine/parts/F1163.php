<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1163 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = 0;
do {
do {
$t0 = ($l1 != (0.0));
if ($t0) { break 1; }
$t1 = ($l2 == (0.0));
if ($t1) { break 2; }
} while (false);
$l4 = ($l0 + 168) & 0xFFFFFFFF;
if (($addr = $l0 + 168) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t2;
if (($addr = $l0 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t3;
$l7 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l6 === $l7);
if ($t4) { break 2; }
do {
do {
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t6 = ($t5 != $l1);
if ($t6) { break 1; }
$t7 = __loadF64((($l5 + 8) & 0xFFFFFFFF));
$t8 = ($t7 == $l2);
if ($t8) { break 2; }
} while (false);
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
$l5 = ($l5 + 16) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$s0 = ($l7 & 0xFFFFFFFF);
return $s0;
} while (false);
$t9 = ((65534 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t9) { break 1; }
$t10 = F74::run($l4, 16, 1961905821);
$l5 = $t10;
__storeF64($l5 + 8, $l2);
__storeF64($l5, $l1);
$l3 = ($l6 & 0xFFFFFFFF);
} while (false);
return $l3;
}
}
