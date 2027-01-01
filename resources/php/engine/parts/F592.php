<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F592 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l16 = 0.0;
$l17 = 0;
$l18 = 0.0;
$t0 = __loadF64($l12);
$l16 = $t0;
$l17 = $l6;
do {
do {
$t1 = (($l4 & 1) === 0);
if ($t1) { break 1; }
$l5 = __add64($l5, -1);
$l17 = __sub64($l5, $l6);
$t2 = __ltu64($l5, $l17);
if ($t2) { break 2; }
} while (false);
$t3 = __loadF64($l1 + 24);
$l18 = $t3;
$t4 = __loadF64($l1);
$t5 = ($l3 + ($l7 + (($l8 + $l9) * (__u64tof($l17))))) - $t4;
$l9 = $l2 + $l16;
$t6 = __loadF64($l1 + 8);
F559::run($l1, $t5, $l9 - $t6, ($l0 + 4704) & 0xFFFFFFFF, ($l0 + 5424) & 0xFFFFFFFF);
F560::run($l0, $l1, $l11);
$l9 = $l9 + $l18;
__storeF64($l12, $l9);
$t7 = __loadF64($l13);
$t8 = F152::run($t7, $l9 - $l10);
__storeF64($l13, $t8);
$t9 = __loadI64($l14);
$l17 = $t9;
__storeI64($l14, (__ltu64($l17, $l6)) ? $l6 : $l17);
F409::run($l15, $l1);
return;
} while (false);
F45::run(698969625, 9);
throw new \RuntimeException('wasm trap: unreachable');
}
}
