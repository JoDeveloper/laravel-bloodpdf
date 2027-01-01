<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1618 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0.0;
F142::run(($l4 + 80) & 0xFFFFFFFF, $l2, 0.0);
F143::run(($l4 + 48) & 0xFFFFFFFF, $l2);
F507::run(($l4 + 8) & 0xFFFFFFFF, $l2, 0.0);
if (($addr = $l4 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t0;
if (($addr = $l4 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t1;
if (($addr = $l4 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t2;
if (($addr = $l4 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t3;
$l10 = (($l6 + $l7) + $l8) + $l9;
$l11 = 0.0;
do {
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t4;
$t5 = (((int)(($l12 >= (0.0)))) === 0);
if ($t5) { break 1; }
$l11 = $l12;
$t6 = ($l12 != (0.0));
if ($t6) { break 1; }
$l11 = 0.0;
} while (false);
$l11 = $l10 + $l11;
do {
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t7;
$t8 = (((int)(($l10 >= (0.0)))) === 0);
if ($t8) { break 1; }
$l5 = $l10;
$t9 = ($l10 != (0.0));
if ($t9) { break 1; }
$l5 = 0.0;
} while (false);
$l5 = $l11 + $l5;
do {
do {
if (($addr = $l2 + 1464) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t10 = \ord($__bloodpdfEngineM[$addr]);
$t11 = ($t10 !== 1);
if ($t11) { break 1; }
$t12 = __loadI328U((($l2 + 3037) & 0xFFFFFFFF));
if (($addr = $l2 + 1448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t14 = F509::run($t12, $t13, $l7, $l6, $l9, $l8);
$l5 = $l5 + $t14;
$l11 = $l5;
break 2;
} while (false);
F1541::run(($l4 + 8) & 0xFFFFFFFF, $l1, $l3, $l2);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $l5 + $t15;
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $l5 + $t16;
} while (false);
__storeI64($l0 + 16, 0);
__storeF64($l0 + 8, $l11);
__storeF64($l0, $l5);
__storeI64($l0 + 24, 0);
__storeI328($l0 + 32, 0);
$__bloodpdfEngineG0 = ($l4 + 112) & 0xFFFFFFFF;
}
}
