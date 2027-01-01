<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F109 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
do {
$t0 = __loadI328U($l1);
$t1 = ($t0 !== 8);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 8);
$l8 = $t2;
$t3 = $l8 & 1;
if ($t3) { break 2; }
$l4 = ((($l4 + (__mul32((($l5 & 0xFFFFFFFF)), 280))) & 0xFFFFFFFF) + 4294967256) & 0xFFFFFFFF;
$l9 = (int)(($l5 === 0));
$t4 = __loadF64($l1 + 16);
$l10 = $t4;
F110::run(($l7 + 40) & 0xFFFFFFFF, $l8, ($l0 + 1752) & 0xFFFFFFFF, ($l0 + 3080) & 0xFFFFFFFF);
$t5 = __loadI32($l7 + 128);
F111::run(($l7 + 8) & 0xFFFFFFFF, $t5, ($l0 + 2000) & 0xFFFFFFFF);
$t6 = __loadF64($l7 + 32);
$l11 = $t6;
do {
$t7 = __loadF64($l1 + 224);
$l12 = $t7;
$t8 = ($l12 > (0.0));
if ($t8) { break 1; }
$t9 = __loadF64($l1 + 216);
$l12 = $t9;
} while (false);
$l4 = ($l9) ? $l6 : $l4;
$l11 = $l2 + $l11;
do {
do {
do {
do {
$t10 = __loadI328U($l1 + 132);
$l6 = $t10;
$t11 = ($l6 + 4294967295) & 0xFFFFFFFF;
if ($t11 === 0) { break 1; } elseif ($t11 === 1) { break 3; } elseif ($t11 === 2) { break 3; } elseif ($t11 === 3) { break 2; } else { break 3; }
} while (false);
$t12 = __loadF64($l3);
$t13 = __loadF64($l7 + 8);
$l12 = $t12 + $t13;
break 3;
} while (false);
$t14 = __loadF64($l3);
$t15 = __loadF64($l3 + 8);
$t16 = __loadF64($l7 + 64);
$t17 = __loadF64($l7 + 24);
$l12 = (($t14 + $t15) - $t16) - $t17;
break 2;
} while (false);
$t18 = __loadF64($l7 + 8);
$t19 = __loadF64($l1 + 200);
$t20 = __loadF64($l1 + 208);
$t21 = __loadF64($l1 + 232);
$t22 = __loadF64($l1 + 240);
$t23 = __loadF64($l1 + 248);
$t24 = __loadF64($l1 + 256);
$t25 = F112::run($l6, ($l1 + 72) & 0xFFFFFFFF, $t19, $t20, $l12, $t21, $t22, $t23, $t24);
$t26 = __loadF64($l3 + 16);
$l12 = $t18 + ($t25 + ($t26 - $l10));
} while (false);
$t27 = __loadF64($l1 + 296);
$t28 = __loadF64($l7 + 40);
$t29 = __loadF64($l1 + 304);
$t30 = __loadF64($l7 + 48);
F113::run($l0, ($l7 + 40) & 0xFFFFFFFF, ($l11 + $t27) - $t28, ($l12 + $t29) - $t30);
F114::run($l4, ($l7 + 40) & 0xFFFFFFFF);
$t31 = __loadF64($l1 + 192);
$l2 = $l2 + $t31;
} while (false);
$__bloodpdfEngineG0 = ($l7 + 144) & 0xFFFFFFFF;
$s0 = $l2;
return $s0;
} while (false);
F48::run(1054274592, 4294967295);
throw new \RuntimeException('wasm trap: unreachable');
}
}
