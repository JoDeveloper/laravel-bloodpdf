<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1761 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t0;
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l7 === 0);
if ($t1) { break 2; }
do {
if (($addr = $l0 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t3 = __loadI328U((($t2 + $l8) & 0xFFFFFFFF));
$t4 = ($t3 < 2);
if ($t4) { break 1; }
__storeI328($l5, 0);
__storeI328($l3, 1);
} while (false);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t5;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t6 = ($l10 === $l9);
if ($t6) { break 1; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = ($t7 + (((($l10 & 0xFFFFFFFF)) << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
if (($addr = $l11 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t8;
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l7 === 0);
if ($t9) { break 2; }
do {
if (($addr = $l11 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t11 = F299::run(($t10 + $l8) & 0xFFFFFFFF, 1224528);
$t12 = (($t11 & 1) === 0);
if ($t12) { break 1; }
__storeI328($l5, 0);
} while (false);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l8 = ($l8 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l11 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t13;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t14 = ($l13 === $l12);
if ($t14) { break 3; }
$l8 = ($l13 & 0xFFFFFFFF);
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : __add64($l13, 1));
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l11 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l14 = ($t15 + ((($l8 * 40) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l14) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t16 = \ord($__bloodpdfEngineM[$addr]);
$t17 = $t16;
if ($t17 === 0) { break 5; } elseif ($t17 === 1) { break 7; } elseif ($t17 === 2) { break 7; } elseif ($t17 === 3) { break 2; } elseif ($t17 === 4) { break 2; } elseif ($t17 === 5) { break 2; } elseif ($t17 === 6) { break 6; } elseif ($t17 === 7) { break 1; } elseif ($t17 === 8) { break 2; } elseif ($t17 === 9) { break 2; } elseif ($t17 === 10) { continue 11; } elseif ($t17 === 11) { break 8; } elseif ($t17 === 12) { break 8; } elseif ($t17 === 13) { break 8; } elseif ($t17 === 14) { break 8; } elseif ($t17 === 15) { break 8; } elseif ($t17 === 16) { break 8; } elseif ($t17 === 17) { break 8; } elseif ($t17 === 18) { break 8; } elseif ($t17 === 19) { break 8; } elseif ($t17 === 20) { break 8; } elseif ($t17 === 21) { break 8; } elseif ($t17 === 22) { break 3; } elseif ($t17 === 23) { break 3; } elseif ($t17 === 24) { break 3; } elseif ($t17 === 25) { break 4; } elseif ($t17 === 26) { continue 11; } else { break 8; }
} while (false);
__storeI328($l2, 1);
__storeI328($l1, 1);
$l8 = 0;
__storeI328($l5, 0);
if (($addr = $l14 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ($l7 === 0);
if ($t19) { continue 11; }
if (($addr = $l14 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1761::run(($t20 + $l8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l8 = ($l8 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI328($l5, 0);
__storeI328($l4, 1);
continue 9;
} while (false);
if (($addr = $l14 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t21;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t22 = ($l7 === 0);
if ($t22) { continue 9; }
if (($addr = $l14 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1761::run(($t23 + $l8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l8 = ($l8 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l8 = 0;
__storeI328($l5, 0);
__storeI328($l3, 1);
if (($addr = $l14 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t24;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t25 = ($l7 === 0);
if ($t25) { continue 8; }
if (($addr = $l14 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1761::run(($t26 + $l8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l8 = ($l8 + 88) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI328($l6, 1);
__storeI328($l1, 1);
continue 6;
} while (false);
if (($addr = $l14 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t27;
if (($addr = $l14 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t28;
__storeI328($l1, 1);
$l7 = 0;
$l16 = ($l14 + 24) & 0xFFFFFFFF;
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t30 = ($t29 !== 0);
if ($t30) { break 3; }
$t31 = ($l8 !== 2);
if ($t31) { break 3; }
$t32 = ($l15 > 1);
if ($t32) { break 3; }
break 4;
} while (false);
__storeI328($l2, 1);
__storeI328($l1, 1);
} while (false);
__storeI328($l5, 0);
continue 3;
} while (false);
__storeI328($l5, 0);
if (($addr = $l16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t33;
} while (false);
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t34 = ($l7 === 0);
if ($t34) { continue 2; }
if (($addr = $l14 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1761::run(($t35 + $l8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6);
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : __add64($l7, -1));
$l8 = ($l8 + 80) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
return;
} while (false);
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : __add64($l10, 1));
continue 1;
}
}
}
