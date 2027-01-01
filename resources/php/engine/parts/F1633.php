<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1633 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l13 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
F508::run(($l13 + 16) & 0xFFFFFFFF, $l5, $l6);
$l14 = 1;
do {
do {
if (($addr = $l13 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = __loadI328U((($l4 + 3037) & 0xFFFFFFFF));
if (($addr = $l13 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t4 = F509::run($t2, \unpack('e', \pack('q', $t3))[1], $l7, $l8, $l9, $l10);
$l15 = \unpack('q', \pack('e', $t4))[1];
break 2;
} while (false);
$l14 = 0;
$l15 = 0;
do {
do {
if (($addr = $l5 + 16) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$t6 = $t5;
if ($t6 === 0) { break 3; } elseif ($t6 === 1) { break 3; } elseif ($t6 === 2) { break 3; } elseif ($t6 === 3) { break 3; } elseif ($t6 === 4) { break 3; } elseif ($t6 === 5) { break 2; } elseif ($t6 === 6) { break 2; } elseif ($t6 === 7) { break 2; } elseif ($t6 === 8) { break 2; } elseif ($t6 === 9) { break 3; } elseif ($t6 === 10) { break 1; } else { break 2; }
} while (false);
$l16 = 0.0;
do {
$t7 = __loadI328U((($l4 + 1680) & 0xFFFFFFFF));
$t8 = __loadI328U((($l4 + 1632) & 0xFFFFFFFF));
$l6 = (($l6 - (($t7) ? $l12 : (0.0))) - (($t8) ? $l11 : (0.0))) - ((($l8 + $l7) + $l10) + $l9);
$t9 = (((int)(($l6 >= (0.0)))) === 0);
if ($t9) { break 1; }
$l16 = $l6;
$t10 = ($l6 != (0.0));
if ($t10) { break 1; }
$l16 = 0.0;
} while (false);
$l15 = \unpack('q', \pack('e', $l16))[1];
$l14 = 1;
break 2;
} while (false);
F1634::run($l13, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12);
if (($addr = $l13 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t11;
if (($addr = $l13) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t12;
} while (false);
__storeI64($l0 + 8, $l15);
__storeI64($l0, $l14);
$__bloodpdfEngineG0 = ($l13 + 32) & 0xFFFFFFFF;
}
}
