<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1753 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l14 = 1;
do {
do {
do {
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t0;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t2 = (((($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $t1) !== 0);
if ($t2) { break 1; }
$l16 = 0.0;
$l11 = $l1;
break 2;
} while (false);
$l14 = 0;
$t3 = F63::run(1228192, $l2);
$l2 = $t3;
$t4 = (($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) < __s32(0));
if ($t4) { break 2; }
$l14 = 0;
do {
$t5 = ($l2 !== 17);
if ($t5) { break 1; }
$l11 = 0.0;
$l16 = $l1;
break 2;
} while (false);
$l16 = 0.0;
$l17 = (($l11 > (0.0))) ? $l11 : $l6;
$l10 = (($l10 > (0.0))) ? $l10 : $l5;
$l11 = 1.0;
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
do {
do {
do {
do {
do {
$t6 = $l2;
if ($t6 === 0) { break 25; } elseif ($t6 === 1) { break 7; } elseif ($t6 === 2) { break 8; } elseif ($t6 === 3) { break 9; } elseif ($t6 === 4) { break 10; } elseif ($t6 === 5) { break 11; } elseif ($t6 === 6) { break 12; } elseif ($t6 === 7) { break 13; } elseif ($t6 === 8) { break 14; } elseif ($t6 === 9) { break 15; } elseif ($t6 === 10) { break 16; } elseif ($t6 === 11) { break 17; } elseif ($t6 === 12) { break 18; } elseif ($t6 === 13) { break 1; } elseif ($t6 === 14) { break 2; } elseif ($t6 === 15) { break 3; } elseif ($t6 === 16) { break 4; } elseif ($t6 === 17) { break 24; } elseif ($t6 === 18) { break 5; } elseif ($t6 === 19) { break 6; } elseif ($t6 === 20) { break 5; } elseif ($t6 === 21) { break 6; } elseif ($t6 === 22) { break 19; } elseif ($t6 === 23) { break 20; } elseif ($t6 === 24) { break 1; } elseif ($t6 === 25) { break 2; } elseif ($t6 === 26) { break 1; } elseif ($t6 === 27) { break 2; } elseif ($t6 === 28) { break 3; } elseif ($t6 === 29) { break 4; } elseif ($t6 === 30) { break 1; } elseif ($t6 === 31) { break 2; } elseif ($t6 === 32) { break 1; } elseif ($t6 === 33) { break 2; } elseif ($t6 === 34) { break 3; } elseif ($t6 === 35) { break 4; } elseif ($t6 === 36) { break 1; } elseif ($t6 === 37) { break 2; } elseif ($t6 === 38) { break 1; } elseif ($t6 === 39) { break 2; } elseif ($t6 === 40) { break 3; } elseif ($t6 === 41) { break 4; } elseif ($t6 === 42) { break 1; } elseif ($t6 === 43) { break 2; } elseif ($t6 === 44) { break 21; } elseif ($t6 === 45) { break 22; } elseif ($t6 === 46) { break 13; } elseif ($t6 === 47) { break 14; } elseif ($t6 === 48) { break 23; } else { break 24; }
} while (false);
$l11 = __fdiv($l5, (100.0));
break 24;
} while (false);
$l11 = __fdiv($l6, (100.0));
break 23;
} while (false);
do {
$t7 = ($l5 < $l6);
if ($t7) { break 1; }
$t8 = ($l6 != $l6);
if ($t8) { break 1; }
do {
$t9 = ($l5 == $l6);
if ($t9) { break 1; }
$l5 = $l6;
break 2;
} while (false);
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l6))[1]) | (\unpack('q', \pack('e', $l5))[1]))))[1];
} while (false);
$l11 = __fdiv($l5, (100.0));
break 22;
} while (false);
do {
$t10 = ($l5 > $l6);
if ($t10) { break 1; }
$t11 = ($l6 != $l6);
if ($t11) { break 1; }
do {
$t12 = ($l5 == $l6);
if ($t12) { break 1; }
$l5 = $l6;
break 2;
} while (false);
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l6))[1]) & (\unpack('q', \pack('e', $l5))[1]))))[1];
} while (false);
$l11 = __fdiv($l5, (100.0));
break 21;
} while (false);
$l11 = __fdiv($l10, (100.0));
break 20;
} while (false);
$l11 = __fdiv($l17, (100.0));
break 19;
} while (false);
$l11 = 0.75;
break 18;
} while (false);
$l11 = 72.0;
break 17;
} while (false);
$l11 = 28.346456692913385;
break 16;
} while (false);
$l11 = 2.8346456692913384;
break 15;
} while (false);
$l11 = 12.0;
break 14;
} while (false);
$l11 = 0.7086614173228346;
break 13;
} while (false);
$l11 = $l3;
break 12;
} while (false);
$l11 = $l4;
break 11;
} while (false);
$l11 = (($l12 > (0.0))) ? $l12 : ($l3 * (0.5));
break 10;
} while (false);
$l11 = $l7;
break 9;
} while (false);
$l11 = $l8;
break 8;
} while (false);
$l11 = $l9;
break 7;
} while (false);
do {
$t13 = ($l10 < $l17);
if ($t13) { break 1; }
$t14 = ($l17 != $l17);
if ($t14) { break 1; }
do {
$t15 = ($l10 == $l17);
if ($t15) { break 1; }
$l10 = $l17;
break 2;
} while (false);
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) | (\unpack('q', \pack('e', $l10))[1]))))[1];
} while (false);
$l11 = __fdiv($l10, (100.0));
break 6;
} while (false);
do {
$t16 = ($l10 > $l17);
if ($t16) { break 1; }
$t17 = ($l17 != $l17);
if ($t17) { break 1; }
do {
$t18 = ($l10 == $l17);
if ($t18) { break 1; }
$l10 = $l17;
break 2;
} while (false);
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) & (\unpack('q', \pack('e', $l10))[1]))))[1];
} while (false);
$l11 = __fdiv($l10, (100.0));
break 5;
} while (false);
$l11 = (($l13 > (0.0))) ? $l13 : ($l3 * (0.7));
break 4;
} while (false);
$l11 = $l4 * (0.7);
break 3;
} while (false);
$l11 = $l4 * (0.5);
break 2;
} while (false);
$l11 = $l4 * (0.5);
} while (false);
$l11 = $l1 * $l11;
} while (false);
__storeI328($l0 + 24, $l14);
__storeF64($l0 + 16, $l16);
__storeF64($l0 + 8, $l11);
$l14 = 1;
} while (false);
__storeI328($l0, $l14);
}
}
