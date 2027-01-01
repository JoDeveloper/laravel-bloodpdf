<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1278 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0;
$l16 = (float)__s32($l7);
$l17 = $l8 + $l16;
$l18 = 65535;
do {
$t0 = ($l8 == (0.0));
if ($t0) { break 1; }
$t1 = F1210::run($l17);
$l18 = __sat_s32($t1);
$l18 = (($l18 === $l7)) ? 4294967295 : ((((($l18 + 4294901762) & 0xFFFFFFFF) < 4294901763)) ? 4294967295 : $l18);
} while (false);
$l7 = $l18 & 65535;
$l8 = (($l7 === 65535)) ? $l16 : ((float)$l7);
$l17 = ($l11 & 1) ? $l17 : $l8;
$l8 = (($l5 & 1) ? $l14 : (0.0)) + ($l12 + ($l17 - $l8));
$t2 = F123::run($l0, $l3, $l4, $l18);
$l18 = $t2;
do {
do {
do {
$t3 = (($l6 & 1) === 0);
if ($t3) { break 1; }
$l19 = -(__f32($l13));
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l10 === 0);
if ($t4) { break 2; }
$t5 = __loadI32($l9);
$t6 = F123::run($l0, 65535, $t5, 65535);
F1114::run($l1, $t6);
$t7 = F74::run($l2, 4, 358178789);
__storeF32($t7, $l19);
do {
$t8 = ($l13 == (0.0));
if ($t8) { break 1; }
__storeI328($l15, 1);
} while (false);
$l10 = __add64($l10, -1);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F1114::run($l1, $l18);
$t9 = F74::run($l2, 4, 358178789);
__storeF32($t9, __f32($l8));
break 2;
} while (false);
F1114::run($l1, $l18);
$t10 = F74::run($l2, 4, 358178789);
$l19 = -(__f32($l13));
__storeF32($t10, (($l10 === 0)) ? (0.0) : $l19);
$l20 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t11 = ($l10 === $l20);
if ($t11) { break 2; }
$t12 = __loadI32($l9);
$t13 = F123::run($l0, 65535, $t12, 65535);
F1114::run($l1, $t13);
$t14 = F74::run($l2, 4, 358178789);
$l20 = __add64($l20, 1);
__storeF32($t14, (__ltu64($l20, $l10)) ? $l19 : (0.0));
do {
$t15 = ($l13 == (0.0));
if ($t15) { break 1; }
__storeI328($l15, 1);
} while (false);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t16 = ($l8 == (0.0));
if ($t16) { break 1; }
$t17 = __loadI64($l2 + 8);
$l10 = $t17;
$l20 = __add64($l10, -1);
$t18 = __ltu64($l10, $l20);
if ($t18) { break 2; }
$t19 = __loadI32($l2);
$l9 = ($t19 + (((($l20 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t20 = __loadF32($l9);
__storeF32($l9, __f32(($l8 + $t20)));
} while (false);
do {
$t21 = ($l8 == (0.0));
if ($t21) { break 1; }
__storeI328($l15, 1);
} while (false);
$s0 = $l17;
return $s0;
} while (false);
F45::run(179089394, 160);
throw new \RuntimeException('wasm trap: unreachable');
}
}
