<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F211 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l12 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$l13 = 1;
do {
do {
do {
$t0 = __loadI64($l2 + 16);
$l14 = $t0;
$t1 = __loadI64($l2 + 8);
$t2 = (((($l14 < -6917529027641081856)) ? ((__shru64($l14, 56)) & 31) : $t1) !== 0);
if ($t2) { break 1; }
$l15 = 0.0;
$l11 = $l1;
break 2;
} while (false);
__storeI64($l12 + 24, 0);
__storeI64($l12 + 16, 87);
$l13 = 0;
__storeI32($l12 + 12, 0);
__storeI32($l12 + 8, 279932);
$t3 = F58::run(($l12 + 8) & 0xFFFFFFFF, $l2);
$l2 = $t3;
$t4 = (__s32($l2) < __s32(0));
if ($t4) { break 2; }
$l13 = 0;
do {
$t5 = ($l2 !== 17);
if ($t5) { break 1; }
$l11 = 0.0;
$l15 = $l1;
break 2;
} while (false);
$l15 = 0.0;
$l16 = (($l11 > (0.0))) ? $l11 : $l6;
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
$t6 = $l2;
if ($t6 === 0) { break 21; } elseif ($t6 === 1) { break 3; } elseif ($t6 === 2) { break 4; } elseif ($t6 === 3) { break 5; } elseif ($t6 === 4) { break 6; } elseif ($t6 === 5) { break 7; } elseif ($t6 === 6) { break 8; } elseif ($t6 === 7) { break 9; } elseif ($t6 === 8) { break 10; } elseif ($t6 === 9) { break 11; } elseif ($t6 === 10) { break 12; } elseif ($t6 === 11) { break 13; } elseif ($t6 === 12) { break 14; } elseif ($t6 === 13) { break 15; } elseif ($t6 === 14) { break 16; } elseif ($t6 === 15) { break 17; } elseif ($t6 === 16) { break 18; } elseif ($t6 === 17) { break 20; } elseif ($t6 === 18) { break 1; } elseif ($t6 === 19) { break 2; } elseif ($t6 === 20) { break 1; } elseif ($t6 === 21) { break 2; } elseif ($t6 === 22) { break 19; } else { break 20; }
} while (false);
$l11 = __fdiv($l10, (100.0));
break 20;
} while (false);
$l11 = __fdiv($l16, (100.0));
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
$l11 = $l3 * (0.5);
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
$l11 = __fdiv($l5, (100.0));
break 6;
} while (false);
$l11 = __fdiv($l6, (100.0));
break 5;
} while (false);
$t7 = F54::run($l5, $l6);
$l11 = __fdiv($t7, (100.0));
break 4;
} while (false);
$t8 = F55::run($l5, $l6);
$l11 = __fdiv($t8, (100.0));
break 3;
} while (false);
$t9 = F54::run($l10, $l16);
$l11 = __fdiv($t9, (100.0));
break 2;
} while (false);
$t10 = F55::run($l10, $l16);
$l11 = __fdiv($t10, (100.0));
} while (false);
$l11 = $l1 * $l11;
} while (false);
__storeI328($l0 + 24, $l13);
__storeF64($l0 + 16, $l15);
__storeF64($l0 + 8, $l11);
$l13 = 1;
} while (false);
__storeI328($l0, $l13);
$__bloodpdfEngineG0 = ($l12 + 32) & 0xFFFFFFFF;
}
}
