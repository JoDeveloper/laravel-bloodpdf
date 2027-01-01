<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1037 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = 0.001;
do {
$l8 = ((int)(($l5 < (0.001)))) | ((int)(($l5 != $l5)));
$t0 = $l8;
if ($t0) { break 1; }
$l7 = $l5;
$t1 = ($l5 != (0.001));
if ($t1) { break 1; }
$l7 = 0.001;
} while (false);
do {
do {
do {
if (($addr = $l1 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t2;
$t3 = $l9;
if ($t3 === 0) { break 3; } elseif ($t3 === 1) { break 1; } elseif ($t3 === 2) { break 1; } elseif ($t3 === 3) { break 2; } else { break 3; }
} while (false);
$l10 = 0.001;
$l7 = 0.001;
do {
$t4 = ($l4 < (0.001));
if ($t4) { break 1; }
$l7 = 0.001;
$t5 = ($l4 != $l4);
if ($t5) { break 1; }
$l7 = $l4;
$t6 = ($l4 != (0.001));
if ($t6) { break 1; }
$l7 = 0.001;
} while (false);
do {
$t7 = $l8;
if ($t7) { break 1; }
$l10 = $l5;
$t8 = ($l5 != (0.001));
if ($t8) { break 1; }
$l10 = 0.001;
} while (false);
$l7 = __fdiv($l2, $l7);
$l3 = __fdiv($l3, $l10);
do {
do {
do {
do {
$t9 = ($l9 !== 1);
if ($t9) { break 1; }
$t10 = ($l7 > $l3);
if ($t10) { break 4; }
$t11 = ($l3 != $l3);
if ($t11) { break 4; }
$t12 = ($l7 != $l3);
if ($t12) { break 2; }
$l7 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l7))[1]))))[1];
break 4;
} while (false);
$t13 = ($l7 < $l3);
if ($t13) { break 3; }
$t14 = ($l3 != $l3);
if ($t14) { break 3; }
$t15 = ($l7 == $l3);
if ($t15) { break 2; }
} while (false);
$l7 = $l3;
break 2;
} while (false);
$l7 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) | (\unpack('q', \pack('e', $l7))[1]))))[1];
} while (false);
$l5 = $l5 * $l7;
$l4 = $l4 * $l7;
break 2;
} while (false);
$l10 = __fdiv($l4, $l7);
F508::run(($l6 + 16) & 0xFFFFFFFF, $l1, $l2);
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t16;
F508::run($l6, ($l1 + 24) & 0xFFFFFFFF, $l3);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t17;
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t18;
do {
do {
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t20 = ($t19 !== 1);
if ($t20) { break 1; }
$t21 = (((int)(($l12 === 0))) === 0);
if ($t21) { break 2; }
$l5 = __fdiv($l7, ((($l10 > (0.001))) ? $l10 : (0.001)));
$l4 = $l7;
break 3;
} while (false);
$t22 = ($l12 !== 1);
if ($t22) { break 2; }
$l5 = \unpack('e', \pack('q', $l11))[1];
$l4 = $l10 * $l5;
break 2;
} while (false);
$l5 = \unpack('e', \pack('q', $l11))[1];
$l4 = $l7;
} while (false);
__storeF64($l0 + 8, $l5);
__storeF64($l0, $l4);
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
}
}
