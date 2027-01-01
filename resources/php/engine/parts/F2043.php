<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2043 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l6 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F65::run(($l6 + 24) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l6 + 40);
$l7 = $t0;
__storeI64($l6 + 64, $l7);
$t1 = __loadI64($l6 + 32);
__storeI64($l6 + 56, $t1);
$t2 = __loadI64($l6 + 24);
__storeI64($l6 + 48, $t2);
F829::run($l6, ($l6 + 48) & 0xFFFFFFFF);
$t3 = __loadI64($l6 + 16);
$l8 = $t3;
$t4 = __loadI64($l6 + 8);
$l9 = $t4;
$t5 = __loadI32($l6 + 4);
$l10 = $t5;
$t6 = __loadI32($l6);
$l11 = $t6;
do {
$t7 = ($l7 < 1);
if ($t7) { break 1; }
F64::run(($l6 + 48) & 0xFFFFFFFF);
} while (false);
__storeI32($l6 + 108, $l10);
__storeI32($l6 + 104, $l11);
__storeI64($l6 + 120, $l8);
__storeI64($l6 + 112, $l9);
$l10 = 0;
do {
do {
$l9 = __add64(((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $l9), -4);
$t8 = __ltu64(2, $l9);
if ($t8) { break 1; }
do {
do {
do {
$t9 = ($l9 & 0xFFFFFFFF);
if ($t9 === 0) { break 1; } elseif ($t9 === 1) { break 3; } elseif ($t9 === 2) { break 2; } else { break 1; }
} while (false);
$t10 = __loadI32(((($l8 < -6917529027641081856)) ? (($l6 + 104) & 0xFFFFFFFF) : $l11));
$t11 = ($t10 !== 1852401780);
if ($t11) { break 3; }
$l9 = 1;
$l7 = 4604930618986332160;
$t12 = ($l8 < 1);
if ($t12) { break 4; }
F64::run(($l6 + 104) & 0xFFFFFFFF);
break 4;
} while (false);
$t13 = F21::run((($l8 < -6917529027641081856)) ? (($l6 + 104) & 0xFFFFFFFF) : $l11, 1055058, 6);
$t14 = $t13;
if ($t14) { break 2; }
$l9 = 1;
$l7 = 4612248968380809216;
$t15 = ($l8 < 1);
if ($t15) { break 3; }
F64::run(($l6 + 104) & 0xFFFFFFFF);
break 3;
} while (false);
$t16 = F21::run((($l8 < -6917529027641081856)) ? (($l6 + 104) & 0xFFFFFFFF) : $l11, 1056000, 5);
$l10 = (int)(($t16 === 0));
} while (false);
$l9 = 1;
do {
$t17 = ($l8 < 1);
if ($t17) { break 1; }
F64::run(($l6 + 104) & 0xFFFFFFFF);
} while (false);
do {
$t18 = ($l10 === 0);
if ($t18) { break 1; }
$l7 = 4615626668101337088;
break 2;
} while (false);
F1031::run(($l6 + 72) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5);
do {
do {
$t19 = __loadI328U($l6 + 72);
$t20 = ($t19 !== 1);
if ($t20) { break 1; }
$t21 = __loadI328U($l6 + 96);
$t22 = ($t21 === 1);
if ($t22) { break 2; }
$l9 = 0;
$l7 = 0;
break 3;
} while (false);
$l7 = 0;
$l9 = 0;
break 2;
} while (false);
$t23 = __loadF64($l6 + 80);
$l5 = $t23;
$l7 = (($l5 < (0.0))) ? 0 : (\unpack('q', \pack('e', $l5))[1]);
} while (false);
__storeI64($l0 + 8, $l7);
__storeI64($l0, $l9);
$__bloodpdfEngineG0 = ($l6 + 128) & 0xFFFFFFFF;
}
}
