<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1734 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
do {
do {
$t0 = __loadI328U((($l1 + 1464) & 0xFFFFFFFF));
$l9 = $t0;
$t1 = ($l9 === 2);
if ($t1) { break 1; }
$l10 = $l2;
$t2 = ($l9 !== 3);
if ($t2) { break 2; }
$l10 = $l2;
$t3 = __loadF64((($l1 + 1456) & 0xFFFFFFFF));
$t4 = ($t3 == (0.0));
if ($t4) { break 2; }
} while (false);
$l10 = $l2;
$t5 = __loadI328U((($l1 + 3037) & 0xFFFFFFFF));
$t6 = F252::run(($l1 + 1448) & 0xFFFFFFFF, 0.0);
$t7 = F509::run($t5, $t6, $l3, $l4, $l5, $l6);
$l11 = $t7;
$t8 = ($l2 < $l11);
if ($t8) { break 1; }
$l10 = $l2;
$t9 = ($l11 != $l11);
if ($t9) { break 1; }
do {
$t10 = ($l2 == $l11);
if ($t10) { break 1; }
$l10 = $l11;
break 2;
} while (false);
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l11))[1]) | (\unpack('q', \pack('e', $l2))[1]))))[1];
} while (false);
do {
do {
$t11 = __loadI328U((($l1 + 1536) & 0xFFFFFFFF));
$l9 = $t11;
$t12 = ($l9 === 2);
if ($t12) { break 1; }
$t13 = ($l9 !== 3);
if ($t13) { break 2; }
$t14 = __loadF64((($l1 + 1528) & 0xFFFFFFFF));
$t15 = ($t14 == (0.0));
if ($t15) { break 2; }
} while (false);
$t16 = __loadI328U((($l1 + 3037) & 0xFFFFFFFF));
$t17 = F252::run(($l1 + 1520) & 0xFFFFFFFF, 0.0);
$t18 = F509::run($t16, $t17, $l3, $l4, $l5, $l6);
$l11 = $t18;
$t19 = ($l10 < $l11);
if ($t19) { break 1; }
$t20 = ($l11 != $l11);
if ($t20) { break 1; }
do {
$t21 = ($l10 == $l11);
if ($t21) { break 1; }
$l10 = $l11;
break 2;
} while (false);
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l11))[1]) | (\unpack('q', \pack('e', $l10))[1]))))[1];
} while (false);
F508::run($l8, ($l1 + 1496) & 0xFFFFFFFF, 0.0);
do {
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t23 = ($t22 !== 1);
if ($t23) { break 1; }
$t24 = __loadI328U((($l1 + 3037) & 0xFFFFFFFF));
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t26 = F509::run($t24, \unpack('e', \pack('q', $t25))[1], $l3, $l4, $l5, $l6);
$l6 = $t26;
$t27 = ($l10 > $l6);
if ($t27) { break 1; }
$t28 = ($l6 != $l6);
if ($t28) { break 1; }
do {
$t29 = ($l10 == $l6);
if ($t29) { break 1; }
$l10 = $l6;
break 2;
} while (false);
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l6))[1]) & (\unpack('q', \pack('e', $l10))[1]))))[1];
} while (false);
do {
do {
$t30 = ($l2 > $l10);
if ($t30) { break 1; }
$t31 = ($l10 != $l10);
if ($t31) { break 1; }
$l6 = $l10;
$t32 = ($l2 != $l10);
if ($t32) { break 2; }
$l6 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) & (\unpack('q', \pack('e', $l2))[1]))))[1];
break 2;
} while (false);
$l6 = $l2;
} while (false);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 24, 0);
__storeI328($l0 + 32, 0);
__storeF64($l0 + 8, $l7 + $l6);
__storeF64($l0, $l7 + $l10);
$__bloodpdfEngineG0 = ($l8 + 16) & 0xFFFFFFFF;
}
}
