<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1592 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l13 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
F511::run(($l13 + 16) & 0xFFFFFFFF, $l5, $l6);
$l14 = 1;
do {
do {
$t0 = __loadI64($l13 + 16);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$t2 = __loadI328U((($l4 + 3037) & 0xFFFFFFFF));
$t3 = __loadI64($l13 + 24);
$t4 = F512::run($t2, \unpack('e', \pack('q', $t3))[1], $l7, $l8, $l9, $l10);
$l15 = \unpack('q', \pack('e', $t4))[1];
break 2;
} while (false);
$l14 = 0;
$l15 = 0;
do {
do {
$t5 = __loadI328U($l5 + 16);
$t6 = $t5;
if ($t6 === 0) { break 3; } elseif ($t6 === 1) { break 3; } elseif ($t6 === 2) { break 3; } elseif ($t6 === 3) { break 3; } elseif ($t6 === 4) { break 3; } elseif ($t6 === 5) { break 2; } elseif ($t6 === 6) { break 2; } elseif ($t6 === 7) { break 2; } elseif ($t6 === 8) { break 2; } elseif ($t6 === 9) { break 3; } elseif ($t6 === 10) { break 1; } else { break 2; }
} while (false);
$t7 = __loadI328U((($l4 + 1680) & 0xFFFFFFFF));
$t8 = __loadI328U((($l4 + 1632) & 0xFFFFFFFF));
$t9 = F152::run(0.0, (($l6 - (($t7) ? $l12 : (0.0))) - (($t8) ? $l11 : (0.0))) - ((($l8 + $l7) + $l10) + $l9));
$l15 = \unpack('q', \pack('e', $t9))[1];
$l14 = 1;
break 2;
} while (false);
F1593::run($l13, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12);
$t10 = __loadI64($l13 + 8);
$l15 = $t10;
$t11 = __loadI64($l13);
$l14 = $t11;
} while (false);
__storeI64($l0 + 8, $l15);
__storeI64($l0, $l14);
$__bloodpdfEngineG0 = ($l13 + 32) & 0xFFFFFFFF;
}
}
