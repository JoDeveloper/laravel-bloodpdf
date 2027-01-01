<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F637 {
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
if (($addr = $l0 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t3 = !(($l2 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
if (($addr = $l0 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t5 = __loadI64((((($t4 + ((($l2 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 640) & 0xFFFFFFFF));
$l13 = $t5;
$t6 = (($l13 & 255) !== 1);
if ($t6) { break 1; }
$l3 = (((($l13 >> 32) & 4294967295)) & 0xFFFFFFFF);
do {
$t7 = F414::run($l0);
$t8 = (((int)(($l1 > ($t7 + (0.02))))) === 0);
if ($t8) { break 1; }
if (($addr = $l0 + 3254) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$t10 = $t9 & 1;
if ($t10) { break 1; }
$t11 = F403::run($l0);
$t12 = (((int)(($l1 <= ($t11 + (0.02))))) === 0);
if ($t12) { break 1; }
F417::run($l0);
} while (false);
$t13 = F408::run($l0);
$l14 = $t13;
if (($addr = $l0 + 3144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t14;
$t15 = F403::run($l0);
$l16 = $t15;
if (($addr = $l0 + 3208) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t16;
$t17 = F74::run($l6, 40, 1587177639);
$l2 = $t17;
__storeI32($l2 + 36, $l12);
__storeI32($l2 + 32, $l3);
__storeF64($l2 + 24, $l16);
__storeF64($l2 + 16, $l5);
__storeF64($l2 + 8, $l14 + $l15);
__storeF64($l2, $l4);
__storeI328($l0 + 3254, 0);
__storeF64($l0 + 3144, $l1 + $l15);
F420::run($l0, $l7, $l8, $l9, $l10, $l11, $l12);
$l12 = 1;
} while (false);
return $l12;
}
}
