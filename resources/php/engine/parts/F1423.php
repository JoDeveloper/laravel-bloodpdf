<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1423 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0.0;
if (($addr = $l0 + 272) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l0 + 273) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t0 & ($t1 ^ 1);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l3 === 0);
if ($t2) { break 2; }
do {
do {
$t3 = __loadI64((($l2 + 136) & 0xFFFFFFFF));
$l9 = $t3;
$t4 = __loadI64((($l2 + 128) & 0xFFFFFFFF));
$t5 = (((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t4) !== 0);
if ($t5) { break 1; }
$t6 = __loadI64((($l2 + 152) & 0xFFFFFFFF));
$t7 = ($t6 === 0);
if ($t7) { break 2; }
} while (false);
do {
$l10 = $l8 & 1;
$t8 = ($l10 === 0);
if ($t8) { break 1; }
$l11 = 0;
do {
$t9 = __loadI328U((($l2 + 296) & 0xFFFFFFFF));
$t10 = $t9;
if ($t10) { break 1; }
$t11 = __loadI32((($l2 + 284) & 0xFFFFFFFF));
$l11 = $t11;
} while (false);
F1415::run($l0, $l1, $l11);
} while (false);
$t12 = __loadI32((($l2 + 280) & 0xFFFFFFFF));
$l11 = $t12;
F1422::run($l1, 1220936, $l11);
F99::run($l1, 32);
$t13 = __loadF64((($l2 + 232) & 0xFFFFFFFF));
F729::run($l1, $t13);
F98::run($l1, 1094175, 4);
do {
$t14 = __loadF64((($l2 + 240) & 0xFFFFFFFF));
$l12 = $t14;
$l13 = (int)(($l12 == (0.0)));
$t15 = $l13;
if ($t15) { break 1; }
F1456::run($l1, $l12);
F98::run($l1, 1094806, 4);
} while (false);
F98::run($l1, 1093623, 8);
$t16 = __loadF64((($l2 + 216) & 0xFFFFFFFF));
$t17 = __loadF64((($l2 + 224) & 0xFFFFFFFF));
$l12 = $l4 - $t17;
F1444::run($l1, $t16, $l12, 1244208);
do {
do {
do {
do {
do {
do {
$t18 = ($l7 === 0);
if ($t18) { break 1; }
$t19 = ($l11 < 14);
if ($t19) { break 3; }
$t20 = ($l11 < $l7);
if ($t20) { break 2; }
break 3;
} while (false);
$t21 = F1416::run($l5, $l6, $l11);
$t22 = (($t21 & 1) === 0);
if ($t22) { break 2; }
} while (false);
$t23 = __loadI64((($l2 + 152) & 0xFFFFFFFF));
$t24 = ($t23 !== 0);
if ($t24) { break 2; }
} while (false);
$t25 = __loadF64((($l2 + 248) & 0xFFFFFFFF));
$l14 = $t25;
$t26 = ($l14 == (0.0));
if ($t26) { break 2; }
F729::run($l1, $l14);
F98::run($l1, 1093917, 4);
$l11 = 0;
F1469::run($l1, $l2, 0, 1);
F98::run($l1, 1093916, 5);
break 3;
} while (false);
$l11 = 1;
F1469::run($l1, $l2, 1, 1);
break 2;
} while (false);
$l11 = 0;
F1469::run($l1, $l2, 0, 1);
} while (false);
do {
$t27 = $l13;
if ($t27) { break 1; }
F98::run($l1, 1094805, 5);
} while (false);
do {
$t28 = ($l11 === 0);
if ($t28) { break 1; }
$t29 = __loadI328U((($l2 + 300) & 0xFFFFFFFF));
$t30 = ($t29 !== 1);
if ($t30) { break 1; }
F1470::run($l1, $l2, $l12);
} while (false);
$t31 = ($l10 === 0);
if ($t31) { break 1; }
F98::run($l1, 1094912, 4);
} while (false);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l2 = ($l2 + 312) & 0xFFFFFFFF;
continue 1;
}
} while (false);
}
}
