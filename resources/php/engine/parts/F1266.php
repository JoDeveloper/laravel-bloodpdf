<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1266 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0.0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0;
$l9 = 0.0;
$l3 = 0;
$l4 = 0.0;
$l5 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = ($l0 + (__mul32((($l3 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = $l7;
do {
$t0 = ($l1 !== $l3);
if ($t0) { break 1; }
$l7 = $l5;
break 3;
} while (false);
$l7 = 7;
do {
do {
if (($addr = $l8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = $t1;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } else { break 4; }
} while (false);
if (($addr = $l8 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t3;
$t4 = ($l9 > $l2);
if ($t4) { break 3; }
if (($addr = $l8 + 131) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$t6 = $t5;
if ($t6) { break 3; }
do {
do {
$t7 = ((($l6 + $l4) + $l9) > $l2);
if ($t7) { break 1; }
$l7 = $l5;
break 2;
} while (false);
$t8 = ($l6 <= (0.0));
if ($t8) { break 4; }
$l7 = ($l5 + 1) & 0xFFFFFFFF;
$l6 = 0.0;
$l4 = 0.0;
$t9 = ($l5 > 5);
if ($t9) { break 4; }
} while (false);
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
$l4 = $l4 + ($l9 + $l6);
$l5 = $l7;
continue 5;
} while (false);
$t10 = __loadI328U((($l8 + 32) & 0xFFFFFFFF));
$t11 = ($t10 === 0);
if ($t11) { break 2; }
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
$l7 = ($l8 + 352) & 0xFFFFFFFF;
$t12 = (((int)(($l4 > (0.0)))) === 0);
if ($t12) { continue 1; }
break;
}
if (($addr = $l8 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t13;
continue 2;
} while (false);
break;
}
break;
}
return $l7;
}
}
