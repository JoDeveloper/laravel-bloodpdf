<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1455 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l9 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$l10 = 0.1;
do {
$l8 = ($l2 & 1) ? ($l6 + $l6) : ($l7 + $l8);
$t0 = ($l8 < (0.1));
if ($t0) { break 1; }
$t1 = ($l8 != $l8);
if ($t1) { break 1; }
$l10 = $l8;
$t2 = ($l8 != (0.1));
if ($t2) { break 1; }
$l10 = 0.1;
} while (false);
do {
do {
$t3 = (($l1 & 1) === 0);
if ($t3) { break 1; }
$l1 = $l2 & 1;
$l11 = ($l1) ? 6 : 4;
$l12 = ($l1) ? 1094201 : 1094215;
$l13 = $l4 + (-0.001);
$l14 = ($l1) ? $l6 : $l7;
$l15 = \unpack('q', \pack('e', $l14))[1];
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = (((int)(($l3 < $l13))) === 0);
if ($t4) { break 3; }
$t5 = ($l1 > 4095);
if ($t5) { break 3; }
$l8 = $l14;
do {
$l7 = $l4 - $l3;
$t6 = ($l14 < $l7);
if ($t6) { break 1; }
$l8 = $l14;
$t7 = ($l7 != $l7);
if ($t7) { break 1; }
do {
$t8 = ($l14 == $l7);
if ($t8) { break 1; }
$l8 = $l7;
break 2;
} while (false);
$l8 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l7))[1]) | $l15)))[1];
} while (false);
do {
$t9 = (((int)(($l8 > (0.001)))) === 0);
if ($t9) { break 1; }
__storeI64($l9 + 24, 0);
__storeI64($l9 + 16, $l11);
__storeI32($l9 + 12, 0);
__storeI32($l9 + 8, $l12);
F1448::run($l0, $l3, $l5, $l8, $l6, ($l9 + 8) & 0xFFFFFFFF);
if (($addr = $l9 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t11 = ($t10 < 1);
if ($t11) { break 1; }
F64::run(($l9 + 8) & 0xFFFFFFFF);
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l3 = $l10 + $l3;
continue 1;
}
} while (false);
do {
$t12 = $l2 & 1;
if ($t12) { break 1; }
$l13 = $l4 + (0.001);
$l11 = \unpack('q', \pack('e', $l7))[1];
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t13 = (((int)(($l3 > $l13))) === 0);
if ($t13) { break 3; }
$t14 = ($l1 > 4095);
if ($t14) { break 3; }
$l8 = $l7;
do {
$l14 = $l3 - $l4;
$t15 = ($l7 < $l14);
if ($t15) { break 1; }
$l8 = $l7;
$t16 = ($l14 != $l14);
if ($t16) { break 1; }
do {
$t17 = ($l7 == $l14);
if ($t17) { break 1; }
$l8 = $l14;
break 2;
} while (false);
$l8 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) | $l11)))[1];
} while (false);
do {
$t18 = (((int)(($l8 > (0.001)))) === 0);
if ($t18) { break 1; }
F1448::run($l0, $l5, $l3 - $l8, $l6, $l8, 1240144);
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l3 = $l3 - $l10;
continue 1;
}
} while (false);
$l3 = ($l3 + ($l6 * (-0.5))) + (0.001);
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = (((int)((($l6 + $l4) <= $l3))) === 0);
if ($t19) { break 2; }
$t20 = ($l1 > 4095);
if ($t20) { break 2; }
F1448::run($l0, $l5, $l4, $l6, $l6, 1239760);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l4 = $l10 + $l4;
continue 1;
}
} while (false);
do {
$t21 = $l2 & 1;
if ($t21) { break 1; }
F98::run($l0, 1094205, 2);
} while (false);
$__bloodpdfEngineG0 = ($l9 + 32) & 0xFFFFFFFF;
}
}
