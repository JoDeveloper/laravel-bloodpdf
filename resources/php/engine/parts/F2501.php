<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2501 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$t0 = F2499::run($l1, $l2);
$l9 = $t0;
$l2 = (($l9 === 1)) ? $l1 : $l2;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 72, $t1);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 64, $t2);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 56, $t3);
$t4 = F2499::run($l3, $l4);
$l10 = $t4;
$l1 = (($l10 === 1)) ? $l3 : $l4;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 48, $t5);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 40, $t6);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 32, $t7);
$t8 = F2499::run($l2, $l1);
$l1 = $t8;
$l4 = $l5 & 1;
$l2 = ($l4) ? (($l8 + 32) & 0xFFFFFFFF) : (($l8 + 56) & 0xFFFFFFFF);
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 24, $t9);
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 16, $t10);
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l8 + 8, $t11);
$l11 = 0.0;
do {
$t12 = $l7 & 1;
if ($t12) { break 1; }
$t13 = F2500::run(($l8 + 8) & 0xFFFFFFFF);
$t14 = (($t13 & 1) === 0);
if ($t14) { break 1; }
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t16 = F1557::run($t15);
$l11 = $t16;
} while (false);
do {
do {
do {
do {
$t17 = ($l4 === 0);
if ($t17) { break 1; }
$t18 = ($l1 !== 4294967295);
if ($t18) { break 2; }
break 3;
} while (false);
$t19 = ($l1 === 1);
if ($t19) { break 2; }
$l2 = (int)(($l10 !== (($l6 & 1) ? 4294967295 : 1)));
break 3;
} while (false);
$l2 = (int)(($l9 !== (($l6 & 1) ? 4294967295 : 1)));
break 2;
} while (false);
$l2 = 0;
} while (false);
__storeF64($l0 + 8, $l11);
__storeI328($l0, $l2);
$__bloodpdfEngineG0 = ($l8 + 80) & 0xFFFFFFFF;
}
}
