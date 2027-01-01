<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F659 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l5 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F2575::run(($l5 + 32) & 0xFFFFFFFF, $l1);
if (($addr = $l5 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t0;
if (($addr = $l5 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = $t1;
do {
do {
do {
do {
$t2 = ($l2 !== 1);
if ($t2) { break 1; }
$l2 = 0;
$t3 = ($l1 === 0);
if ($t3) { break 3; }
do {
$l7 = ($l1 & 0xFFFFFFFF);
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $l6 << (16 & 63);
$l9 = $l8 | 1;
$t5 = ($t4 !== $l9);
if ($t5) { break 1; }
$t6 = __loadI64((($l7 + 56) & 0xFFFFFFFF));
$t7 = ($t6 !== 4777280506600573010);
if ($t7) { break 1; }
$t8 = __loadI64((($l7 + 8) & 0xFFFFFFFF));
$l10 = $t8;
$t9 = ($l10 === 0);
if ($t9) { break 4; }
$l11 = 0;
$t10 = __loadI64((($l7 + 16) & 0xFFFFFFFF));
$t11 = __loadI64((($l7 + 24) & 0xFFFFFFFF));
$t12 = __loadI64((($l7 + 32) & 0xFFFFFFFF));
$t13 = __loadI64((($l7 + 48) & 0xFFFFFFFF));
$t14 = (((((($t10 ^ 312) | ($l10 & 31)) | ($t11 ^ $l3)) | ($t12 ^ $l4)) | ($t13 ^ 8)) !== 0);
if ($t14) { break 5; }
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t15;
__storeI64($l7, (($l2 === $l9)) ? ($l8 | 3) : $l2);
$t16 = ($l2 !== $l9);
if ($t16) { break 1; }
$l2 = $l10;
$l11 = $l1;
$t17 = F2574::run($l10, $l6);
$t18 = $t17 & 1;
if ($t18) { break 5; }
__storeI64($l7, $l9);
$l2 = 0;
break 4;
} while (false);
F2579::run($l5, $l1, $l6, 1, $l3, $l4);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t19;
break 2;
} while (false);
$l2 = 0;
$l11 = 0;
$t20 = ($l1 === 0);
if ($t20) { break 3; }
F2579::run(($l5 + 16) & 0xFFFFFFFF, $l1, $l6, 2, $l3, $l4);
if (($addr = $l5 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t21;
} while (false);
$l11 = $l1;
break 2;
} while (false);
$l11 = 0;
} while (false);
__storeI64($l0, $l2);
__storeI64($l0 + 8, $l11);
$__bloodpdfEngineG0 = ($l5 + 48) & 0xFFFFFFFF;
}
}
