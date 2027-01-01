<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F639 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l12 = 0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l12 = 0;
do {
$t0 = (($l3 & 6) === 2);
if ($t0) { break 1; }
$t1 = ($l2 === 4294967295);
if ($t1) { break 1; }
$t2 = __loadI64($l0 + 6312);
$t3 = !__ltu64($l2, $t2);
if ($t3) { break 1; }
$t4 = __loadI32($l0 + 6304);
$t5 = __loadI64((((($t4 + (__mul32($l2, 696))) & 0xFFFFFFFF) + 640) & 0xFFFFFFFF));
$l13 = $t5;
$t6 = (($l13 & 255) !== 1);
if ($t6) { break 1; }
$l3 = ((__shru64($l13, 32)) & 0xFFFFFFFF);
do {
$t7 = F417::run($l0);
$t8 = (((int)(($l1 > ($t7 + (0.02))))) === 0);
if ($t8) { break 1; }
$t9 = __loadI328U($l0 + 6894);
$t10 = $t9 & 1;
if ($t10) { break 1; }
$t11 = F406::run($l0);
$t12 = (((int)(($l1 <= ($t11 + (0.02))))) === 0);
if ($t12) { break 1; }
F420::run($l0);
} while (false);
$t13 = F411::run($l0);
$l14 = $t13;
$t14 = __loadF64($l0 + 6784);
$l15 = $t14;
$t15 = F406::run($l0);
$l16 = $t15;
$t16 = __loadI32($l0 + 6848);
$l12 = $t16;
$t17 = F74::run($l6, 40, 1587177639);
$l2 = $t17;
__storeI32($l2 + 36, $l12);
__storeI32($l2 + 32, $l3);
__storeF64($l2 + 24, $l16);
__storeF64($l2 + 16, $l5);
__storeF64($l2 + 8, $l14 + $l15);
__storeF64($l2, $l4);
__storeI328($l0 + 6894, 0);
__storeF64($l0 + 6784, $l1 + $l15);
F423::run($l0, $l7, $l8, $l9, $l10, $l11, $l12);
$l12 = 1;
} while (false);
return $l12;
}
}
