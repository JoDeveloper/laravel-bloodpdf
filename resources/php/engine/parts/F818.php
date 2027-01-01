<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F818 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = 0;
$t0 = F823::run($l1);
$l4 = $t0;
do {
$t1 = ($l2 <= (1.0));
if ($t1) { break 1; }
$t2 = (($l4 & 1) === 0);
if ($t2) { break 1; }
$l2 = $l2 + (0.05);
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t3;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t4 = (((int)(($l5 === 0))) === 0);
if ($t4) { break 1; }
$l3 = 0;
break 3;
} while (false);
do {
if (($addr = $l1 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = ($t5 + $l4) & 0xFFFFFFFF;
$t6 = __loadI64((($l6 + 40) & 0xFFFFFFFF));
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$t8 = F829::run($l0, $l6);
$t9 = (((int)(($t8 > $l2))) === 0);
if ($t9) { break 1; }
$l3 = 1;
$t10 = F830::run($l0, $l6, 1, 0);
$t11 = ($t10 <= $l2);
if ($t11) { break 3; }
} while (false);
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : __add64($l5, -1));
$l4 = ($l4 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
return $l3;
}
}
