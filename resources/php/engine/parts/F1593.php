<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1593 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0;
$l18 = 0;
$l13 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
F1585::run(($l13 + 72) & 0xFFFFFFFF, $l1, $l2, $l3, 0, 1);
F142::run(($l13 + 40) & 0xFFFFFFFF, $l4, 0.0);
F510::run(($l13 + 8) & 0xFFFFFFFF, $l4, 0.0);
$t0 = __loadF64($l13 + 72);
$t1 = __loadF64($l13 + 64);
$t2 = __loadF64($l13 + 48);
$l14 = (($t1 + $t2) + $l10) + $l9;
$t3 = __loadF64($l13 + 32);
$t4 = F152::run(0.0, $t3);
$t5 = __loadF64($l13 + 16);
$t6 = F152::run(0.0, $t5);
$l15 = $t4 + $t6;
$t7 = F152::run(0.0, ($t0 - $l14) - $l15);
$l16 = $t7;
$t8 = __loadF64($l13 + 80);
$t9 = F152::run($l16, ($t8 - $l14) - $l15);
$l14 = $t9;
$l17 = 0;
$l18 = 0;
do {
do {
do {
do {
do {
do {
$t10 = __loadI328U($l5 + 16);
$t11 = ($t10 + 4294967291) & 0xFFFFFFFF;
if ($t11 === 0) { break 1; } elseif ($t11 === 1) { break 2; } elseif ($t11 === 2) { break 3; } elseif ($t11 === 3) { break 4; } else { break 6; }
} while (false);
$l18 = \unpack('q', \pack('e', $l16))[1];
break 4;
} while (false);
$l18 = \unpack('q', \pack('e', $l14))[1];
break 3;
} while (false);
$t12 = __loadI328U((($l4 + 1680) & 0xFFFFFFFF));
$t13 = __loadI328U((($l4 + 1632) & 0xFFFFFFFF));
$t14 = F152::run(0.0, (($l6 - (($t12) ? $l12 : (0.0))) - (($t13) ? $l11 : (0.0))) - ($l9 + ($l10 + ($l8 + $l7))));
$t15 = F152::run($l16, $t14);
$t16 = F157::run($t15, $l14);
$l18 = \unpack('q', \pack('e', $t16))[1];
break 2;
} while (false);
$t17 = __loadI328U((($l4 + 3037) & 0xFFFFFFFF));
$t18 = __loadF64($l5);
$t19 = __loadF64($l5 + 8);
$t20 = F512::run($t17, $t18 + ($l6 * (__fdiv($t19, (100.0)))), $l7, $l8, $l9, $l10);
$t21 = F152::run($l16, $t20);
$t22 = F157::run($t21, $l14);
$l18 = \unpack('q', \pack('e', $t22))[1];
} while (false);
$l17 = 1;
} while (false);
__storeI64($l0 + 8, $l18);
__storeI64($l0, $l17);
$__bloodpdfEngineG0 = ($l13 + 112) & 0xFFFFFFFF;
}
}
