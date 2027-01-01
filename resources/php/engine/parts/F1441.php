<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1441 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l7 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
$t0 = ($l3 <= (0.0));
if ($t0) { break 1; }
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t1;
$t2 = ($l8 <= (0.0));
if ($t2) { break 1; }
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t3;
$t4 = ($l9 <= (0.0));
if ($t4) { break 1; }
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t5;
$l11 = $l3 * (0.5);
$l12 = $l10 - $l11;
do {
do {
do {
$t6 = F1419::run($l2);
$t7 = (($t6 & 1) === 0);
if ($t7) { break 1; }
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t8;
$l14 = $l13 - $l11;
$l9 = $l11 + ($l9 + $l13);
$l13 = $l3 + $l12;
$l11 = $l11 + ($l8 + $l10);
$l10 = ($l12 + $l11) * (0.5);
$t9 = ($l13 < $l10);
if ($t9) { break 2; }
$t10 = ($l10 != $l10);
if ($t10) { break 2; }
$l15 = $l10;
$t11 = ($l13 != $l10);
if ($t11) { break 3; }
$l15 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) | (\unpack('q', \pack('e', $l13))[1]))))[1];
break 3;
} while (false);
do {
$l8 = ($l11 + ($l8 + $l10)) + (2.0);
$l10 = $l12 + (-2.0);
$l15 = $l8 - $l10;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t12;
$l13 = ($l6 - ($l12 - $l11)) + (2.0);
$l12 = ($l6 - ($l11 + ($l9 + $l12))) + (-2.0);
$l11 = $l13 - $l12;
$t13 = ($l15 < $l11);
if ($t13) { break 1; }
$t14 = ($l11 != $l11);
if ($t14) { break 1; }
do {
$t15 = ($l15 == $l11);
if ($t15) { break 1; }
$l15 = $l11;
break 2;
} while (false);
$l15 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l11))[1]) | (\unpack('q', \pack('e', $l15))[1]))))[1];
} while (false);
$l14 = $l15 * (0.5);
$l11 = $l13 - $l14;
$l9 = $l8 - $l14;
$l15 = $l14 + $l12;
$l14 = $l10 + $l14;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t16 = ($l16 === 2);
if ($t16) { break 4; }
F98::run($l0, 1094001, 2);
F1444::run($l0, $l10, $l12, 1240360);
do {
do {
$t17 = $l16;
if ($t17) { break 1; }
F1444::run($l0, $l10, $l13, 1240120);
F1444::run($l0, $l8, $l13, 1240120);
F1444::run($l0, $l9, $l11, 1240120);
F1444::run($l0, $l14, $l15, 1240408);
$l17 = $l4;
break 2;
} while (false);
F1444::run($l0, $l14, $l15, 1240120);
F1444::run($l0, $l9, $l11, 1240120);
F1444::run($l0, $l8, $l13, 1240120);
F1444::run($l0, $l8, $l12, 1240408);
$l17 = $l5;
} while (false);
if (($addr = $l17) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l7 + 12, $t18);
F1445::run($l0, ($l7 + 12) & 0xFFFFFFFF);
F729::run($l0, $l3);
F98::run($l0, 1094794, 10);
F1420::run($l0, $l1, $l2, $l6, 8);
F98::run($l0, 1094859, 4);
$l16 = ($l16 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l15 = $l13;
} while (false);
$l13 = $l6 - $l14;
$l8 = $l6 - $l9;
do {
$l6 = $l11 - $l3;
$t19 = ($l6 > $l10);
if ($t19) { break 1; }
$t20 = ($l10 != $l10);
if ($t20) { break 1; }
do {
$t21 = ($l6 == $l10);
if ($t21) { break 1; }
$l6 = $l10;
break 2;
} while (false);
$l6 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) & (\unpack('q', \pack('e', $l6))[1]))))[1];
} while (false);
do {
do {
$l14 = $l13 - $l3;
$l10 = ($l13 + $l8) * (0.5);
$t22 = ($l14 > $l10);
if ($t22) { break 1; }
$t23 = ($l10 != $l10);
if ($t23) { break 1; }
$l9 = $l10;
$t24 = ($l14 != $l10);
if ($t24) { break 2; }
$l9 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) & (\unpack('q', \pack('e', $l14))[1]))))[1];
break 2;
} while (false);
$l9 = $l14;
} while (false);
do {
$l3 = $l3 + $l8;
$t25 = ($l3 < $l10);
if ($t25) { break 1; }
$t26 = ($l10 != $l10);
if ($t26) { break 1; }
do {
$t27 = ($l3 == $l10);
if ($t27) { break 1; }
$l3 = $l10;
break 2;
} while (false);
$l3 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) | (\unpack('q', \pack('e', $l3))[1]))))[1];
} while (false);
F1442::run($l0, $l4);
$l10 = $l11 - $l12;
F1448::run($l0, $l12, $l9, $l10, $l13 - $l9, 1240528);
F1442::run($l0, $l5);
F1448::run($l0, $l12, $l8, $l10, $l3 - $l8, 1240528);
F1438::run($l0, $l6, $l9, $l6, $l8, $l11, $l8, $l11, $l13, 1240360, 1240120, 1239784);
F1442::run($l0, $l4);
F1438::run($l0, $l12, $l13, $l12, $l8, $l15, $l3, $l15, $l13, 1240360, 1240120, 1239784);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 16) & 0xFFFFFFFF;
}
}
