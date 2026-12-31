<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1707 {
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
F154::run(($l13 + 72) & 0xFFFFFFFF, $l1, $l2, $l3, 0, 1);
F148::run(($l13 + 40) & 0xFFFFFFFF, $l4, 0.0);
F150::run(($l13 + 8) & 0xFFFFFFFF, $l4, 0.0);
$t0 = __loadF64($l13 + 72);
$t1 = __loadF64($l13 + 64);
$t2 = __loadF64($l13 + 48);
$l14 = (($t1 + $t2) + $l10) + $l9;
$t3 = __loadF64($l13 + 32);
$l15 = $t3;
$t4 = __loadF64($l13 + 16);
$t5 = (($l15 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l15))[1]) & 9223372036854775807))) ? (0.0) : $l15) : (0.0);
$l15 = $t4;
$l16 = $t5 + ((($l15 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l15))[1]) & 9223372036854775807))) ? (0.0) : $l15) : (0.0));
$l15 = ($t0 - $l14) - $l16;
$l15 = (($l15 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l15))[1]) & 9223372036854775807))) ? (0.0) : $l15) : (0.0);
$t6 = __loadF64($l13 + 80);
$t7 = F55::run($l15, ($t6 - $l14) - $l16);
$l14 = $t7;
$l17 = 0;
$l18 = 0;
do {
do {
do {
do {
do {
do {
$t8 = __loadI328U($l5 + 16);
$t9 = ($t8 + 4294967291) & 0xFFFFFFFF;
if ($t9 === 0) { break 1; } elseif ($t9 === 1) { break 2; } elseif ($t9 === 2) { break 3; } elseif ($t9 === 3) { break 4; } else { break 6; }
} while (false);
$l18 = \unpack('q', \pack('e', $l15))[1];
break 4;
} while (false);
$l18 = \unpack('q', \pack('e', $l14))[1];
break 3;
} while (false);
$t10 = __loadI328U((($l4 + 1552) & 0xFFFFFFFF));
$t11 = __loadI328U((($l4 + 1504) & 0xFFFFFFFF));
$l10 = (($l6 - (($t10) ? $l12 : (0.0))) - (($t11) ? $l11 : (0.0))) - ($l9 + ($l10 + ($l8 + $l7)));
$t12 = F55::run($l15, (($l10 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l10))[1]) & 9223372036854775807))) ? (0.0) : $l10) : (0.0));
$t13 = F54::run($t12, $l14);
$l18 = \unpack('q', \pack('e', $t13))[1];
break 2;
} while (false);
$t14 = __loadI328U((($l4 + 2853) & 0xFFFFFFFF));
$t15 = __loadF64($l5);
$t16 = __loadF64($l5 + 8);
$t17 = F151::run($t14, $t15 + ($l6 * (__fdiv($t16, (100.0)))), $l7, $l8, $l9, $l10);
$t18 = F55::run($l15, $t17);
$t19 = F54::run($t18, $l14);
$l18 = \unpack('q', \pack('e', $t19))[1];
} while (false);
$l17 = 1;
} while (false);
__storeI64($l0 + 8, $l18);
__storeI64($l0, $l17);
$__bloodpdfEngineG0 = ($l13 + 112) & 0xFFFFFFFF;
}
}
