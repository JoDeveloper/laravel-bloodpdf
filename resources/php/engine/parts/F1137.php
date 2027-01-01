<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1137 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l7 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$t0 = __loadI32($l3 + 88);
$l8 = ($l0 + 2000) & 0xFFFFFFFF;
F111::run(($l7 + 128) & 0xFFFFFFFF, $t0, $l8);
do {
do {
$t1 = __loadI64($l0 + 264);
$l9 = $t1;
$t2 = !__ltu64($l4, $l9);
if ($t2) { break 1; }
$t3 = __loadF64($l3 + 16);
$l10 = $t3;
$t4 = __loadF64($l7 + 136);
$l11 = $t4;
$t5 = __loadF64($l7 + 152);
$l12 = $t5;
$t6 = __loadF64($l3 + 24);
$t7 = __loadF64($l7 + 128);
$l13 = $t7;
$t8 = __loadF64($l7 + 144);
$l14 = ($t6 + $l13) + $t8;
$l15 = $l14;
do {
$t9 = __loadI32($l0 + 256);
$l16 = $t9;
$l4 = ($l16 + (__mul32($l4, 3128))) & 0xFFFFFFFF;
$t10 = __loadI328U($l4 + 3038);
$t11 = $t10;
if ($t11) { break 1; }
$l15 = $l14;
$t12 = __loadI328U($l4 + 3039);
$t13 = $t12;
if ($t13) { break 1; }
$l15 = $l14;
$t14 = __loadI328U($l4 + 3040);
$t15 = $t14;
if ($t15) { break 1; }
$t16 = __loadI64($l0 + 3088);
F1337::run(($l7 + 8) & 0xFFFFFFFF, $l3, $l8, ($l0 + 1752) & 0xFFFFFFFF, $t16, $l16, $l9, 0);
$l15 = $l14;
$t17 = __loadI64($l7 + 8);
$t18 = ($t17 !== 1);
if ($t18) { break 1; }
$t19 = __loadI64($l7 + 16);
$t20 = __loadF64($l3 + 8);
$t21 = F375::run($l13 + ((\unpack('e', \pack('q', $t19))[1]) - $t20), 0.0, $l14);
$l15 = $t21;
} while (false);
$t22 = __loadI32($l4 + 1952);
$t23 = __loadI64((($l4 + 1960) & 0xFFFFFFFF));
$t24 = __loadI3216U($l4 + 3012);
$t25 = __loadI328U($l4 + 3049);
$t26 = F1102::run($l1, $t22, $t23, $t24, $t25, 100.0);
$l0 = $t26;
$t27 = !__ltu64($l5, $l9);
if ($t27) { break 2; }
F1114::run(($l7 + 96) & 0xFFFFFFFF, $l1, ($l16 + (__mul32($l5, 3128))) & 0xFFFFFFFF);
F1135::run(($l7 + 24) & 0xFFFFFFFF, $l4);
$t28 = F1103::run($l1, $l0, $l4);
F1338::run($l2, $l3, $l15, ($l7 + 24) & 0xFFFFFFFF, $l0, ($l10 + $l12) + $l11, $l14, $t28, ($l7 + 96) & 0xFFFFFFFF, $l6);
$__bloodpdfEngineG0 = ($l7 + 160) & 0xFFFFFFFF;
return;
} while (false);
F48::run(497889575, 26);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(497889575, 92);
throw new \RuntimeException('wasm trap: unreachable');
}
}
