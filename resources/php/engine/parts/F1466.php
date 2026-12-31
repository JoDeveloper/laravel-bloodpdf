<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1466 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l20 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l20;
do {
do {
do {
$t0 = __loadI64($l1 + 264);
$t1 = !__ltu64($l5, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 256);
$l21 = ($t2 + (__mul32($l5, 2936))) & 0xFFFFFFFF;
do {
$t3 = (($l11 & 255) === 0);
if ($t3) { break 1; }
$t4 = __loadI328U((($l21 + 2851) & 0xFFFFFFFF));
$t5 = F1228::run(($l1 + 1360) & 0xFFFFFFFF, $l4, $t4);
$t6 = (($t5 & 1) === 0);
if ($t6) { break 4; }
$t7 = F55::run($l12, $l10);
$l12 = $t7;
break 4;
} while (false);
F1467::run($l20, $l21, $l10, $l13, $l14);
$t8 = __loadI64($l20);
$t9 = ($t8 === 1);
if ($t9) { break 2; }
$t10 = __loadF64($l6);
$t11 = __loadF64($l6 + 16);
$t12 = __loadF64($l7);
$t13 = __loadF64($l7 + 16);
$t14 = F1103::run($l21, $l10, $l13, $t10, $t11, $t12, $t13);
$l12 = $t14;
break 3;
} while (false);
F41::run(1114906827, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t15 = __loadI328U((($l21 + 2853) & 0xFFFFFFFF));
$t16 = __loadI64($l20 + 8);
$t17 = __loadF64($l6);
$l12 = $t17;
$t18 = __loadF64($l6 + 16);
$l10 = $t18;
$t19 = __loadF64($l7);
$l22 = $t19;
$t20 = __loadF64($l7 + 16);
$l23 = $t20;
$t21 = F1056::run($t15, \unpack('e', \pack('q', $t16))[1], $l12, $l10, $l22, $l23);
$t22 = F1103::run($l21, $t21, $l13, $l12, $l10, $l22, $l23);
$l12 = $t22;
} while (false);
F1464::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l14 + $l12, $l15, $l16, $l17, $l18, $l19);
$__bloodpdfEngineG0 = ($l20 + 16) & 0xFFFFFFFF;
}
}
