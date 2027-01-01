<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F247 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 1216) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
__fill($__bloodpdfEngineM, ($l2 + 648) & 0xFFFFFFFF, 0, 568);
F248::run($l2, $l0, $l1, 0, 1244976);
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
$l6 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l4 === 0);
if ($t2) { break 2; }
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : __add64($l4, -1));
if (($addr = $l0 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t4 = __loadI328U((($t3 + $l3) & 0xFFFFFFFF));
$l6 = $t4 | $l6;
$l3 = ($l3 + 920) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l7 = 0.0;
do {
$t5 = (($l6 & 1) === 0);
if ($t5) { break 1; }
F249::run(($l2 + 648) & 0xFFFFFFFF, $l0, $l1, 0, 1244976, 0, 0);
if (($addr = $l2 + 968) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 976) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 984) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F250::run($t6, $t7, $t8);
if (($addr = $l2 + 992) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 1000) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 1008) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F251::run($t9, $t10, $t11);
if (($addr = $l2 + 648) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t12;
__copy($__bloodpdfEngineM, ($l2 + 17) & 0xFFFFFFFF, (($l2 + 648) & 0xFFFFFFFF) | 1, 319);
$t13 = ($l3 === 0);
if ($t13) { break 1; }
__copy($__bloodpdfEngineM, ($l2 + 336) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF, 312);
$l8 = 0.0;
$l9 = 0.0;
do {
if (($addr = $l2 + 636) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
$t15 = ($t14 < 2);
if ($t15) { break 1; }
$l9 = 0.0;
if (($addr = $l2 + 624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t16;
$t17 = (((int)(($l7 >= (0.0)))) === 0);
if ($t17) { break 1; }
$l9 = $l7;
$t18 = ($l7 != (0.0));
if ($t18) { break 1; }
$l9 = 0.0;
} while (false);
do {
if (($addr = $l2 + 604) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t19 = \ord($__bloodpdfEngineM[$addr]);
$t20 = ($t19 < 2);
if ($t20) { break 1; }
$l8 = 0.0;
if (($addr = $l2 + 592) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t21;
$t22 = (((int)(($l7 >= (0.0)))) === 0);
if ($t22) { break 1; }
$l8 = $l7;
$t23 = ($l7 != (0.0));
if ($t23) { break 1; }
$l8 = 0.0;
} while (false);
$l7 = 0.0;
$l10 = 0.0;
do {
$t24 = F252::run(($l2 + 408) & 0xFFFFFFFF, $l5);
$l11 = $t24;
$t25 = (((int)(($l11 >= (0.0)))) === 0);
if ($t25) { break 1; }
$l10 = $l11;
$t26 = ($l11 != (0.0));
if ($t26) { break 1; }
$l10 = 0.0;
} while (false);
do {
$t27 = F252::run(($l2 + 360) & 0xFFFFFFFF, $l5);
$l11 = $t27;
$t28 = (((int)(($l11 >= (0.0)))) === 0);
if ($t28) { break 1; }
$l7 = $l11;
$t29 = ($l11 != (0.0));
if ($t29) { break 1; }
$l7 = 0.0;
} while (false);
$l12 = $l10 + $l7;
$l10 = 0.0;
$l11 = 0.0;
do {
$t30 = F252::run(($l2 + 504) & 0xFFFFFFFF, $l5);
$l7 = $t30;
$t31 = (((int)(($l7 >= (0.0)))) === 0);
if ($t31) { break 1; }
$l11 = $l7;
$t32 = ($l7 != (0.0));
if ($t32) { break 1; }
$l11 = 0.0;
} while (false);
$t33 = F252::run(($l2 + 456) & 0xFFFFFFFF, $l5);
$l7 = $t33;
if (($addr = $l2 + 552) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 560) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l2 + 568) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F253::run($t34, $t35, $t36);
$l5 = $l12 + $l11;
do {
$t37 = (((int)(($l7 >= (0.0)))) === 0);
if ($t37) { break 1; }
$l10 = $l7;
$t38 = ($l7 != (0.0));
if ($t38) { break 1; }
$l10 = 0.0;
} while (false);
$l7 = $l8 + ($l9 + ($l5 + $l10));
} while (false);
$__bloodpdfEngineG0 = ($l2 + 1216) & 0xFFFFFFFF;
return $l7;
}
}
