<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1733 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l5 = 1;
do {
$t0 = __loadI32($l1 + 48);
$l6 = $t0;
$t1 = $l6;
if ($t1) { break 1; }
$t2 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$l7 = $t2;
$t3 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
$l5 = (int)((((($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $t3) !== 0));
} while (false);
$l8 = 1;
do {
$t4 = __loadI32($l1 + 56);
$l9 = $t4;
$t5 = $l9;
if ($t5) { break 1; }
$t6 = __loadI64((($l1 + 40) & 0xFFFFFFFF));
$l7 = $t6;
$t7 = __loadI64((($l1 + 32) & 0xFFFFFFFF));
$l8 = (int)((((($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $t7) !== 0));
} while (false);
do {
do {
$t8 = (($l5 & $l8) !== 1);
if ($t8) { break 1; }
do {
$t9 = F1654::run($l6, $l1, $l2, $l3, $l4);
$l7 = $t9;
$l10 = (($l7 > -256)) ? $l7 : -256;
$l7 = (($l10 < 256)) ? $l10 : 256;
$t10 = F1654::run($l9, ($l1 + 24) & 0xFFFFFFFF, $l2, $l3, $l4);
$l4 = $t10;
$l4 = (($l4 > -256)) ? $l4 : -256;
$l4 = (($l4 < 256)) ? $l4 : 256;
$t11 = ($l7 !== $l4);
if ($t11) { break 1; }
$l10 = 1;
break 3;
} while (false);
do {
$t12 = ($l10 >= $l4);
if ($t12) { break 1; }
$l4 = __sub64($l4, $l7);
$l10 = (__ltu64($l4, 256)) ? $l4 : 256;
break 3;
} while (false);
$l7 = __sub64($l7, $l4);
$l10 = (__ltu64($l7, 256)) ? $l7 : 256;
$l7 = $l4;
break 2;
} while (false);
$t13 = __loadI32($l1 + 52);
$l11 = $t13;
$l11 = (($l11 > 1)) ? $l11 : 1;
$l10 = ((($l11 < 256)) ? $l11 : 256);
do {
$t14 = ($l5 === 0);
if ($t14) { break 1; }
$t15 = F1654::run($l6, $l1, $l2, $l3, $l4);
$l7 = $t15;
$l7 = (($l7 > -256)) ? $l7 : -256;
$l7 = (($l7 < 256)) ? $l7 : 256;
break 2;
} while (false);
$l7 = 0;
$t16 = ($l8 === 0);
if ($t16) { break 1; }
$t17 = F1654::run($l9, ($l1 + 24) & 0xFFFFFFFF, $l2, $l3, $l4);
$l7 = $t17;
$l7 = (($l7 > -256)) ? $l7 : -256;
$l7 = __sub64(((($l7 < 256)) ? $l7 : 256), $l10);
$l7 = (($l7 > -256)) ? $l7 : -256;
} while (false);
__storeI64($l0 + 8, $l10);
__storeI64($l0, $l7);
}
}
